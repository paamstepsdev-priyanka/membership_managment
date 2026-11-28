<?php

namespace App\Controllers\Org;

use App\Controllers\BaseController;
use App\Models\OrganizationModel;
use App\Models\MemberModel;
use App\Models\MemberFamilyModel;
use App\Models\MemberDocumentModel;
use App\Models\MemberNomineeModel;
use App\Models\MemberAddressModel;
use App\Models\BloodGroupModel;
use App\Models\QualificationModel;
use App\Models\OccupationModel;
use App\Models\RelationshipModel;
use App\Models\MembershipTypeModel;
use App\Models\MembershipCategoryModel;
use App\Services\AuditService;
use App\Services\BrandThemeService;
use App\Services\MembershipCardService;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MemberController extends BaseController
{
    /**
     * Retrieve current authenticated user and organization
     */
    protected function getOrgContext(): array
    {
        $session = session();
        $user = $session->get('user');
        $orgModel = model(OrganizationModel::class);
        $org = $orgModel->find($user['organization_id'] ?? 0);

        return [$user, $org];
    }

    /**
     * 1. Members Directory (List, Filter, Stats, Paginate)
     */
    public function index()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $filters = [
            'search'             => trim((string)$this->request->getGet('search')),
            'membership_type_id' => $this->request->getGet('membership_type_id') ? (int)$this->request->getGet('membership_type_id') : null,
            'membership_status'  => trim((string)$this->request->getGet('membership_status')),
            'joining_from'       => trim((string)$this->request->getGet('joining_from')),
            'joining_to'         => trim((string)$this->request->getGet('joining_to')),
        ];

        $page = max(1, (int)($this->request->getGet('page') ?? 1));
        $perPage = 15;

        $memberModel = model(MemberModel::class);
        $stats = $memberModel->getOrganizationStats($orgId);
        $result = $memberModel->getFilteredMembers($orgId, $filters, $perPage, $page);

        $typeModel = model(MembershipTypeModel::class);
        $membershipTypes = $typeModel->getActiveForOrg($orgId);

        return view('org/members/index', [
            'org'             => $org,
            'user'            => $user,
            'stats'           => $stats,
            'members'         => $result['items'],
            'total'           => $result['total'],
            'perPage'         => $result['perPage'],
            'currentPage'     => $result['currentPage'],
            'totalPages'      => $result['totalPages'],
            'membershipTypes' => $membershipTypes,
            'filters'         => $filters,
            'pageTitle'       => 'Members Directory',
            'activeMenu'      => 'members',
        ]);
    }

    /**
     * 2. Add Member Form (Single Card Layout)
     */
    public function create()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $bgModel = model(BloodGroupModel::class);
        $qualModel = model(QualificationModel::class);
        $occModel = model(OccupationModel::class);
        $relModel = model(RelationshipModel::class);
        $typeModel = model(MembershipTypeModel::class);
        $memberModel = model(MemberModel::class);

        $previewCode = $memberModel->generateMemberCode($orgId, $org['org_type'] ?? 'Society');

        return view('org/members/create', [
            'org'             => $org,
            'user'            => $user,
            'previewCode'     => $previewCode,
            'bloodGroups'     => $bgModel->getActiveForOrg($orgId),
            'qualifications'  => $qualModel->getActiveForOrg($orgId),
            'occupations'     => $occModel->getActiveForOrg($orgId),
            'relationships'   => $relModel->getActiveForOrg($orgId),
            'membershipTypes' => $typeModel->getActiveForOrg($orgId),
            'pageTitle'       => 'Add Member',
            'activeMenu'      => 'members',
        ]);
    }

    /**
     * 3. Store Member Record (With Family & Collision-Safe Member Code)
     */
    public function store()
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $rules = [
            'first_name' => [
                'label' => 'First Name',
                'rules' => 'required|min_length[2]|max_length[100]',
            ],
            'last_name' => [
                'label' => 'Last Name / Surname',
                'rules' => 'required|min_length[1]|max_length[100]',
            ],
            'gender' => [
                'label' => 'Gender',
                'rules' => 'required|in_list[Male,Female,Other]',
            ],
            'date_of_birth' => [
                'label' => 'Date of Birth',
                'rules' => 'required|valid_date',
            ],
            'mobile' => [
                'label' => 'Primary Mobile Number',
                'rules' => 'required|min_length[10]|max_length[20]',
            ],
            'email' => [
                'label' => 'Email Address',
                'rules' => 'permit_empty|valid_email|max_length[150]',
            ],
            'membership_type_id' => [
                'label' => 'Membership Type',
                'rules' => 'required|is_natural_no_zero',
            ],
            'membership_status' => [
                'label' => 'Membership Status',
                'rules' => 'required|in_list[active,inactive,expired,suspended,pending]',
            ],
            'permanent_address' => [
                'label' => 'Permanent Address',
                'rules' => 'required|min_length[3]',
            ],
            'permanent_city' => [
                'label' => 'City / Town',
                'rules' => 'required|min_length[2]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Profile Photo Upload Handling
        $photoFile = $this->request->getFile('profile_photo');
        $photoName = null;
        if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
            if (in_array($photoFile->getMimeType(), $allowedTypes, true)) {
                $photoName = $photoFile->getRandomName();
                $photoFile->move(FCPATH . 'uploads/members/photos', $photoName);
            }
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $memberModel = model(MemberModel::class);
        $memberCode = $memberModel->generateMemberCode($orgId, $org['org_type'] ?? 'Society');

        $firstName  = trim((string)$this->request->getPost('first_name'));
        $middleName = trim((string)$this->request->getPost('middle_name'));
        $lastName   = trim((string)$this->request->getPost('last_name'));
        $fullName   = trim($firstName . ' ' . ($middleName ? $middleName . ' ' : '') . $lastName);

        $sameAddress = $this->request->getPost('same_as_permanent_address') ? 1 : 0;
        $currentAddress  = $sameAddress ? $this->request->getPost('permanent_address') : $this->request->getPost('current_address');
        $currentCountry  = $sameAddress ? $this->request->getPost('permanent_country') : $this->request->getPost('current_country');
        $currentState    = $sameAddress ? $this->request->getPost('permanent_state') : $this->request->getPost('current_state');
        $currentDistrict = $sameAddress ? $this->request->getPost('permanent_district') : $this->request->getPost('current_district');
        $currentTaluka   = $sameAddress ? $this->request->getPost('permanent_taluka') : $this->request->getPost('current_taluka');
        $currentCity     = $sameAddress ? $this->request->getPost('permanent_city') : $this->request->getPost('current_city');
        $currentVillage  = $sameAddress ? $this->request->getPost('permanent_village') : $this->request->getPost('current_village');
        $currentPincode  = $sameAddress ? $this->request->getPost('permanent_pincode') : $this->request->getPost('current_pincode');

        $approvalStatus = (string)($this->request->getPost('approval_status') ?: 'approved');

        $memberData = [
            'organization_id'           => $orgId,
            'member_code'               => $memberCode,
            'first_name'                => $firstName,
            'middle_name'               => $middleName ?: null,
            'last_name'                 => $lastName,
            'full_name'                 => $fullName,
            'gender'                    => $this->request->getPost('gender'),
            'date_of_birth'             => $this->request->getPost('date_of_birth'),
            'marital_status'            => $this->request->getPost('marital_status') ?: null,
            'blood_group_id'            => $this->request->getPost('blood_group_id') ? (int)$this->request->getPost('blood_group_id') : null,
            'profile_photo'             => $photoName,
            'nationality'               => $this->request->getPost('nationality') ?: 'Indian',
            'religion'                  => $this->request->getPost('religion') ?: null,
            'caste_category'            => $this->request->getPost('caste_category') ?: null,
            'mobile'                    => trim((string)$this->request->getPost('mobile')),
            'alternate_mobile'          => trim((string)$this->request->getPost('alternate_mobile')) ?: null,
            'whatsapp_number'           => trim((string)$this->request->getPost('whatsapp_number')) ?: null,
            'email'                     => trim((string)$this->request->getPost('email')) ?: null,
            'permanent_address'         => trim((string)$this->request->getPost('permanent_address')),
            'permanent_country'         => trim((string)$this->request->getPost('permanent_country')) ?: 'India',
            'permanent_state'           => trim((string)$this->request->getPost('permanent_state')) ?: null,
            'permanent_district'        => trim((string)$this->request->getPost('permanent_district')) ?: null,
            'permanent_taluka'          => trim((string)$this->request->getPost('permanent_taluka')) ?: null,
            'permanent_city'            => trim((string)$this->request->getPost('permanent_city')),
            'permanent_village'         => trim((string)$this->request->getPost('permanent_village')) ?: null,
            'permanent_pincode'         => trim((string)$this->request->getPost('permanent_pincode')) ?: null,
            'current_address'           => trim((string)$currentAddress) ?: null,
            'current_country'           => trim((string)$currentCountry) ?: 'India',
            'current_state'             => trim((string)$currentState) ?: null,
            'current_district'          => trim((string)$currentDistrict) ?: null,
            'current_taluka'            => trim((string)$currentTaluka) ?: null,
            'current_city'              => trim((string)$currentCity) ?: null,
            'current_village'           => trim((string)$currentVillage) ?: null,
            'current_pincode'           => trim((string)$currentPincode) ?: null,
            'same_as_permanent_address' => $sameAddress,
            'membership_type_id'        => (int)$this->request->getPost('membership_type_id'),
            'joining_date'              => $this->request->getPost('joining_date') ?: date('Y-m-d'),
            'membership_date'           => $this->request->getPost('membership_date') ?: date('Y-m-d'),
            'expiry_date'               => $this->request->getPost('expiry_date') ?: null,
            'membership_status'         => $this->request->getPost('membership_status') ?: 'active',
            'membership_fee'            => (float)($this->request->getPost('membership_fee') ?? 0),
            'payment_status'            => $this->request->getPost('payment_status') ?: 'unpaid',
            'designation'               => trim((string)$this->request->getPost('designation')) ?: null,
            'department'                => trim((string)$this->request->getPost('department')) ?: null,
            'committee_name'            => trim((string)$this->request->getPost('committee_name')) ?: null,
            'qualification_id'          => $this->request->getPost('qualification_id') ? (int)$this->request->getPost('qualification_id') : null,
            'occupation_id'             => $this->request->getPost('occupation_id') ? (int)$this->request->getPost('occupation_id') : null,
            'company_name'              => trim((string)$this->request->getPost('company_name')) ?: null,
            'business_address'          => trim((string)$this->request->getPost('business_address')) ?: null,
            'annual_income'             => trim((string)$this->request->getPost('annual_income')) ?: null,
            'approval_status'           => $approvalStatus,
            'approved_by'               => ($approvalStatus === 'approved') ? $currentUser['id'] : null,
            'approval_date'             => ($approvalStatus === 'approved') ? date('Y-m-d H:i:s') : null,
            'created_by'                => $currentUser['id'] ?? null,
        ];

        $newMemberId = $memberModel->insert($memberData);

        // Process Initial Family Members if submitted inline
        $familyInputs = $this->request->getPost('family');
        $familyCount = 0;
        if (is_array($familyInputs)) {
            $familyModel = model(MemberFamilyModel::class);
            foreach ($familyInputs as $f) {
                if (!empty($f['first_name']) && !empty($f['relationship_id'])) {
                    $familyModel->insert([
                        'organization_id' => $orgId,
                        'member_id'       => $newMemberId,
                        'first_name'      => trim($f['first_name']),
                        'middle_name'     => trim($f['middle_name'] ?? '') ?: null,
                        'last_name'       => trim($f['last_name'] ?? '') ?: null,
                        'relationship_id' => (int)$f['relationship_id'],
                        'date_of_birth'   => !empty($f['date_of_birth']) ? $f['date_of_birth'] : null,
                        'gender'          => !empty($f['gender']) ? $f['gender'] : null,
                        'mobile'          => !empty($f['mobile']) ? trim($f['mobile']) : null,
                        'blood_group_id'  => !empty($f['blood_group_id']) ? (int)$f['blood_group_id'] : null,
                        'occupation_id'   => !empty($f['occupation_id']) ? (int)$f['occupation_id'] : null,
                        'is_dependent'    => !empty($f['is_dependent']) ? 1 : 0,
                    ]);
                    $familyCount++;
                }
            }
            if ($familyCount > 0) {
                $memberModel->update($newMemberId, ['family_member_count' => $familyCount]);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Failed to register member. Please check input data.');
        }

        AuditService::log(
            'CREATE_MEMBER',
            'org_members',
            $newMemberId,
            null,
            ['member_code' => $memberCode, 'full_name' => $fullName]
        );

        return redirect()->to(site_url('org/members'))->with('success', "Member {$fullName} ({$memberCode}) enrolled successfully!");
    }

    /**
     * 4. Member Profile & Full Details View
     */
    public function view(int $id)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->getMemberWithDetails($id, $orgId);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member record not found.');
        }

        $familyModel   = model(MemberFamilyModel::class);
        $docModel      = model(MemberDocumentModel::class);
        $nomineeModel  = model(MemberNomineeModel::class);
        $addrModel     = model(MemberAddressModel::class);
        $relModel      = model(RelationshipModel::class);
        $bgModel       = model(BloodGroupModel::class);
        $occModel      = model(OccupationModel::class);

        return view('org/members/view', [
            'org'           => $org,
            'user'          => $user,
            'member'        => $member,
            'familyMembers' => $familyModel->getFamilyForMember($id, $orgId),
            'documents'     => $docModel->getDocumentsForMember($id, $orgId),
            'nominees'      => $nomineeModel->getNomineesForMember($id, $orgId),
            'addresses'     => $addrModel->getAddressesForMember($id, $orgId),
            'relationships' => $relModel->getActiveForOrg($orgId),
            'bloodGroups'   => $bgModel->getActiveForOrg($orgId),
            'occupations'   => $occModel->getActiveForOrg($orgId),
            'pageTitle'     => 'Member Profile: ' . $member['full_name'],
            'activeMenu'    => 'members',
        ]);
    }

    /**
     * 5. Edit Member Form
     */
    public function edit(int $id)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->where('organization_id', $orgId)->find($id);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member not found.');
        }

        $bgModel   = model(BloodGroupModel::class);
        $qualModel = model(QualificationModel::class);
        $occModel  = model(OccupationModel::class);
        $relModel  = model(RelationshipModel::class);
        $typeModel = model(MembershipTypeModel::class);

        return view('org/members/edit', [
            'org'             => $org,
            'user'            => $user,
            'member'          => $member,
            'bloodGroups'     => $bgModel->getActiveForOrg($orgId),
            'qualifications'  => $qualModel->getActiveForOrg($orgId),
            'occupations'     => $occModel->getActiveForOrg($orgId),
            'relationships'   => $relModel->getActiveForOrg($orgId),
            'membershipTypes' => $typeModel->getActiveForOrg($orgId),
            'pageTitle'       => 'Edit Member: ' . $member['full_name'],
            'activeMenu'      => 'members',
        ]);
    }

    /**
     * 6. Update Member Record
     */
    public function update(int $id)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->where('organization_id', $orgId)->find($id);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member not found.');
        }

        $rules = [
            'first_name' => [
                'label' => 'First Name',
                'rules' => 'required|min_length[2]|max_length[100]',
            ],
            'last_name' => [
                'label' => 'Last Name / Surname',
                'rules' => 'required|min_length[1]|max_length[100]',
            ],
            'gender' => [
                'label' => 'Gender',
                'rules' => 'required|in_list[Male,Female,Other]',
            ],
            'date_of_birth' => [
                'label' => 'Date of Birth',
                'rules' => 'required|valid_date',
            ],
            'mobile' => [
                'label' => 'Primary Mobile Number',
                'rules' => 'required|min_length[10]|max_length[20]',
            ],
            'email' => [
                'label' => 'Email Address',
                'rules' => 'permit_empty|valid_email|max_length[150]',
            ],
            'membership_type_id' => [
                'label' => 'Membership Type',
                'rules' => 'required|is_natural_no_zero',
            ],
            'membership_status' => [
                'label' => 'Membership Status',
                'rules' => 'required|in_list[active,inactive,expired,suspended,pending]',
            ],
            'permanent_address' => [
                'label' => 'Permanent Address',
                'rules' => 'required|min_length[3]',
            ],
            'permanent_city' => [
                'label' => 'City / Town',
                'rules' => 'required|min_length[2]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Photo Upload Handling
        $photoName = $member['profile_photo'];
        $photoFile = $this->request->getFile('profile_photo');
        if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
            if (in_array($photoFile->getMimeType(), $allowedTypes, true)) {
                $newPhotoName = $photoFile->getRandomName();
                $photoFile->move(FCPATH . 'uploads/members/photos', $newPhotoName);
                $photoName = $newPhotoName;
            }
        }

        $firstName  = trim((string)$this->request->getPost('first_name'));
        $middleName = trim((string)$this->request->getPost('middle_name'));
        $lastName   = trim((string)$this->request->getPost('last_name'));
        $fullName   = trim($firstName . ' ' . ($middleName ? $middleName . ' ' : '') . $lastName);

        $sameAddress = $this->request->getPost('same_as_permanent_address') ? 1 : 0;
        $currentAddress  = $sameAddress ? $this->request->getPost('permanent_address') : $this->request->getPost('current_address');
        $currentCountry  = $sameAddress ? $this->request->getPost('permanent_country') : $this->request->getPost('current_country');
        $currentState    = $sameAddress ? $this->request->getPost('permanent_state') : $this->request->getPost('current_state');
        $currentDistrict = $sameAddress ? $this->request->getPost('permanent_district') : $this->request->getPost('current_district');
        $currentTaluka   = $sameAddress ? $this->request->getPost('permanent_taluka') : $this->request->getPost('current_taluka');
        $currentCity     = $sameAddress ? $this->request->getPost('permanent_city') : $this->request->getPost('current_city');
        $currentVillage  = $sameAddress ? $this->request->getPost('permanent_village') : $this->request->getPost('current_village');
        $currentPincode  = $sameAddress ? $this->request->getPost('permanent_pincode') : $this->request->getPost('current_pincode');

        $approvalStatus = (string)($this->request->getPost('approval_status') ?: 'approved');
        $approvedBy = $member['approved_by'];
        $approvalDate = $member['approval_date'];

        if ($approvalStatus === 'approved' && $member['approval_status'] !== 'approved') {
            $approvedBy = $currentUser['id'];
            $approvalDate = date('Y-m-d H:i:s');
        }

        $updateData = [
            'first_name'                => $firstName,
            'middle_name'               => $middleName ?: null,
            'last_name'                 => $lastName,
            'full_name'                 => $fullName,
            'gender'                    => $this->request->getPost('gender'),
            'date_of_birth'             => $this->request->getPost('date_of_birth'),
            'marital_status'            => $this->request->getPost('marital_status') ?: null,
            'blood_group_id'            => $this->request->getPost('blood_group_id') ? (int)$this->request->getPost('blood_group_id') : null,
            'profile_photo'             => $photoName,
            'nationality'               => $this->request->getPost('nationality') ?: 'Indian',
            'religion'                  => $this->request->getPost('religion') ?: null,
            'caste_category'            => $this->request->getPost('caste_category') ?: null,
            'mobile'                    => trim((string)$this->request->getPost('mobile')),
            'alternate_mobile'          => trim((string)$this->request->getPost('alternate_mobile')) ?: null,
            'whatsapp_number'           => trim((string)$this->request->getPost('whatsapp_number')) ?: null,
            'email'                     => trim((string)$this->request->getPost('email')) ?: null,
            'permanent_address'         => trim((string)$this->request->getPost('permanent_address')),
            'permanent_country'         => trim((string)$this->request->getPost('permanent_country')) ?: 'India',
            'permanent_state'           => trim((string)$this->request->getPost('permanent_state')) ?: null,
            'permanent_district'        => trim((string)$this->request->getPost('permanent_district')) ?: null,
            'permanent_taluka'          => trim((string)$this->request->getPost('permanent_taluka')) ?: null,
            'permanent_city'            => trim((string)$this->request->getPost('permanent_city')),
            'permanent_village'         => trim((string)$this->request->getPost('permanent_village')) ?: null,
            'permanent_pincode'         => trim((string)$this->request->getPost('permanent_pincode')) ?: null,
            'current_address'           => trim((string)$currentAddress) ?: null,
            'current_country'           => trim((string)$currentCountry) ?: 'India',
            'current_state'             => trim((string)$currentState) ?: null,
            'current_district'          => trim((string)$currentDistrict) ?: null,
            'current_taluka'            => trim((string)$currentTaluka) ?: null,
            'current_city'              => trim((string)$currentCity) ?: null,
            'current_village'           => trim((string)$currentVillage) ?: null,
            'current_pincode'           => trim((string)$currentPincode) ?: null,
            'same_as_permanent_address' => $sameAddress,
            'membership_type_id'        => (int)$this->request->getPost('membership_type_id'),
            'joining_date'              => $this->request->getPost('joining_date') ?: date('Y-m-d'),
            'membership_date'           => $this->request->getPost('membership_date') ?: date('Y-m-d'),
            'expiry_date'               => $this->request->getPost('expiry_date') ?: null,
            'membership_status'         => $this->request->getPost('membership_status') ?: 'active',
            'membership_fee'            => (float)($this->request->getPost('membership_fee') ?? 0),
            'payment_status'            => $this->request->getPost('payment_status') ?: 'unpaid',
            'designation'               => trim((string)$this->request->getPost('designation')) ?: null,
            'department'                => trim((string)$this->request->getPost('department')) ?: null,
            'committee_name'            => trim((string)$this->request->getPost('committee_name')) ?: null,
            'qualification_id'          => $this->request->getPost('qualification_id') ? (int)$this->request->getPost('qualification_id') : null,
            'occupation_id'             => $this->request->getPost('occupation_id') ? (int)$this->request->getPost('occupation_id') : null,
            'company_name'              => trim((string)$this->request->getPost('company_name')) ?: null,
            'business_address'          => trim((string)$this->request->getPost('business_address')) ?: null,
            'annual_income'             => trim((string)$this->request->getPost('annual_income')) ?: null,
            'approval_status'           => $approvalStatus,
            'approved_by'               => $approvedBy,
            'approval_date'             => $approvalDate,
            'updated_by'                => $currentUser['id'] ?? null,
        ];

        $memberModel->update($id, $updateData);

        AuditService::log(
            'UPDATE_MEMBER',
            'org_members',
            $id,
            $member,
            $updateData
        );

        return redirect()->to(site_url('org/members/view/' . $id))->with('success', "Member {$fullName} updated successfully!");
    }

    /**
     * 7. Toggle Member Status (Active / Inactive)
     */
    public function toggleStatus(int $id)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->where('organization_id', $orgId)->find($id);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member not found.');
        }

        $newStatus = ($member['membership_status'] === 'active') ? 'inactive' : 'active';
        $memberModel->update($id, [
            'membership_status' => $newStatus,
            'updated_by'        => $currentUser['id'] ?? null,
        ]);

        AuditService::log(
            'TOGGLE_MEMBER_STATUS',
            'org_members',
            $id,
            ['membership_status' => $member['membership_status']],
            ['membership_status' => $newStatus]
        );

        return redirect()->back()->with('success', "Member status switched to {$newStatus}.");
    }

    /**
     * 8. Soft Delete Member
     */
    public function delete(int $id)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->where('organization_id', $orgId)->find($id);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member not found.');
        }

        $memberModel->update($id, ['updated_by' => $currentUser['id'] ?? null]);
        $memberModel->delete($id);

        AuditService::log(
            'DELETE_MEMBER',
            'org_members',
            $id,
            $member,
            null
        );

        return redirect()->to(site_url('org/members'))->with('success', "Member {$member['full_name']} removed successfully.");
    }

    /**
     * 9. Approve Member
     */
    public function approve(int $id)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->where('organization_id', $orgId)->find($id);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member not found.');
        }

        $memberModel->update($id, [
            'approval_status'   => 'approved',
            'membership_status' => 'active',
            'approved_by'       => $currentUser['id'] ?? null,
            'approval_date'     => date('Y-m-d H:i:s'),
            'updated_by'        => $currentUser['id'] ?? null,
        ]);

        AuditService::log('APPROVE_MEMBER', 'org_members', $id, ['approval_status' => $member['approval_status']], ['approval_status' => 'approved']);

        return redirect()->back()->with('success', "Member {$member['full_name']} has been approved.");
    }

    /**
     * 10. Reject Member
     */
    public function reject(int $id)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->where('organization_id', $orgId)->find($id);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member not found.');
        }

        $reason = trim((string)$this->request->getPost('rejection_reason'));

        $memberModel->update($id, [
            'approval_status'  => 'rejected',
            'rejection_reason' => $reason ?: null,
            'updated_by'       => $currentUser['id'] ?? null,
        ]);

        AuditService::log('REJECT_MEMBER', 'org_members', $id, ['approval_status' => $member['approval_status']], ['approval_status' => 'rejected', 'reason' => $reason]);

        return redirect()->back()->with('success', "Member application marked as rejected.");
    }

    /**
     * 11. Add Family Member Record
     */
    public function addFamily(int $memberId)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->where('organization_id', $orgId)->find($memberId);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member not found.');
        }

        $rules = [
            'first_name'      => 'required|min_length[2]|max_length[100]',
            'relationship_id' => 'required|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(site_url('org/members/view/' . $memberId . '#family'))->withInput()->with('errors', $this->validator->getErrors());
        }

        $familyModel = model(MemberFamilyModel::class);
        $familyModel->insert([
            'organization_id' => $orgId,
            'member_id'       => $memberId,
            'first_name'      => trim((string)$this->request->getPost('first_name')),
            'middle_name'     => trim((string)$this->request->getPost('middle_name')) ?: null,
            'last_name'       => trim((string)$this->request->getPost('last_name')) ?: null,
            'relationship_id' => (int)$this->request->getPost('relationship_id'),
            'date_of_birth'   => $this->request->getPost('date_of_birth') ?: null,
            'gender'          => $this->request->getPost('gender') ?: null,
            'mobile'          => trim((string)$this->request->getPost('mobile')) ?: null,
            'blood_group_id'  => $this->request->getPost('blood_group_id') ? (int)$this->request->getPost('blood_group_id') : null,
            'occupation_id'   => $this->request->getPost('occupation_id') ? (int)$this->request->getPost('occupation_id') : null,
            'is_dependent'    => $this->request->getPost('is_dependent') ? 1 : 0,
        ]);

        // Update family count on member
        $count = $familyModel->where('member_id', $memberId)->where('organization_id', $orgId)->countAllResults();
        $memberModel->update($memberId, ['family_member_count' => $count]);

        return redirect()->to(site_url('org/members/view/' . $memberId . '#family'))->with('success', 'Family member added successfully.');
    }

    /**
     * 12. Delete Family Member Record
     */
    public function deleteFamily(int $memberId, int $familyId)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $familyModel = model(MemberFamilyModel::class);
        $row = $familyModel->where('organization_id', $orgId)->where('member_id', $memberId)->find($familyId);

        if ($row) {
            $familyModel->delete($familyId);
            $count = $familyModel->where('member_id', $memberId)->where('organization_id', $orgId)->countAllResults();
            model(MemberModel::class)->update($memberId, ['family_member_count' => $count]);
        }

        return redirect()->to(site_url('org/members/view/' . $memberId . '#family'))->with('success', 'Family member removed.');
    }

    /**
     * 13. Add Nominee Record
     */
    public function addNominee(int $memberId)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->where('organization_id', $orgId)->find($memberId);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member not found.');
        }

        $rules = [
            'nominee_name'     => 'required|min_length[2]|max_length[150]',
            'relationship_id'  => 'required|is_natural_no_zero',
            'share_percentage' => 'required|numeric|greater_than_equal_to[1]|less_than_equal_to[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(site_url('org/members/view/' . $memberId . '#nominees'))->withInput()->with('errors', $this->validator->getErrors());
        }

        $nomineeModel = model(MemberNomineeModel::class);
        $nomineeModel->insert([
            'organization_id'  => $orgId,
            'member_id'        => $memberId,
            'nominee_name'     => trim((string)$this->request->getPost('nominee_name')),
            'relationship_id'  => (int)$this->request->getPost('relationship_id'),
            'mobile'           => trim((string)$this->request->getPost('mobile')) ?: null,
            'date_of_birth'    => $this->request->getPost('date_of_birth') ?: null,
            'address'          => trim((string)$this->request->getPost('address')) ?: null,
            'share_percentage' => (float)$this->request->getPost('share_percentage'),
        ]);

        return redirect()->to(site_url('org/members/view/' . $memberId . '#nominees'))->with('success', 'Nominee added successfully.');
    }

    /**
     * 14. Delete Nominee Record
     */
    public function deleteNominee(int $memberId, int $nomineeId)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $nomineeModel = model(MemberNomineeModel::class);
        $row = $nomineeModel->where('organization_id', $orgId)->where('member_id', $memberId)->find($nomineeId);

        if ($row) {
            $nomineeModel->delete($nomineeId);
        }

        return redirect()->to(site_url('org/members/view/' . $memberId . '#nominees'))->with('success', 'Nominee removed.');
    }

    /**
     * 15. Upload Member Document
     */
    public function uploadDocument(int $memberId)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->where('organization_id', $orgId)->find($memberId);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member not found.');
        }

        $rules = [
            'document_type' => 'required|min_length[2]|max_length[100]',
            'document_file' => 'uploaded[document_file]|max_size[document_file,5120]|ext_in[document_file,pdf,jpg,jpeg,png]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(site_url('org/members/view/' . $memberId . '#documents'))->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('document_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $fileSize = round($file->getSizeByUnit('kb'));
            $fileExt  = $file->getExtension();
            $file->move(FCPATH . 'uploads/members/documents', $fileName);

            $docModel = model(MemberDocumentModel::class);
            $docModel->insert([
                'organization_id' => $orgId,
                'member_id'       => $memberId,
                'document_type'   => trim((string)$this->request->getPost('document_type')),
                'document_number' => trim((string)$this->request->getPost('document_number')) ?: null,
                'document_file'   => $fileName,
                'file_size_kb'    => $fileSize,
                'file_ext'        => $fileExt,
                'status'          => 'verified',
                'uploaded_by'     => $currentUser['id'] ?? null,
                'uploaded_at'     => date('Y-m-d H:i:s'),
            ]);

            return redirect()->to(site_url('org/members/view/' . $memberId . '#documents'))->with('success', 'Document uploaded successfully.');
        }

        return redirect()->to(site_url('org/members/view/' . $memberId . '#documents'))->with('error', 'Unable to upload file.');
    }

    /**
     * 16. Delete Member Document
     */
    public function deleteDocument(int $memberId, int $docId)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $docModel = model(MemberDocumentModel::class);
        $row = $docModel->where('organization_id', $orgId)->where('member_id', $memberId)->find($docId);

        if ($row) {
            $filePath = FCPATH . 'uploads/members/documents/' . $row['document_file'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
            $docModel->delete($docId);
        }

        return redirect()->to(site_url('org/members/view/' . $memberId . '#documents'))->with('success', 'Document deleted.');
    }

    /**
     * 17. Renew Membership
     */
    public function renewMembership(int $memberId)
    {
        [$currentUser, $org] = $this->getOrgContext();
        $orgId = (int)($currentUser['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->where('organization_id', $orgId)->find($memberId);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member not found.');
        }

        $newExpiry = $this->request->getPost('expiry_date');
        $feePaid   = (float)$this->request->getPost('membership_fee');

        $memberModel->update($memberId, [
            'expiry_date'       => $newExpiry ?: date('Y-m-d', strtotime('+1 year')),
            'membership_fee'    => $feePaid > 0 ? $feePaid : $member['membership_fee'],
            'payment_status'    => 'paid',
            'membership_status' => 'active',
            'updated_by'        => $currentUser['id'] ?? null,
        ]);

        AuditService::log('RENEW_MEMBERSHIP', 'org_members', $memberId, null, ['new_expiry' => $newExpiry]);

        return redirect()->to(site_url('org/members/view/' . $memberId . '#renewal'))->with('success', 'Membership renewed successfully.');
    }

    /**
     * 18. Export Members to Excel (.xlsx)
     */
    public function export()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $scope = (string)($this->request->getGetPost('scope') ?: 'filtered');
        $rawIds = $this->request->getGetPost('member_ids');
        $memberIds = [];
        if (is_array($rawIds)) {
            $memberIds = $rawIds;
        } elseif (is_string($rawIds) && trim($rawIds) !== '') {
            $memberIds = explode(',', $rawIds);
        }

        $filters = [];
        if ($scope !== 'all' && empty($memberIds)) {
            $filters = [
                'search'             => trim((string)$this->request->getGetPost('search')),
                'membership_type_id' => $this->request->getGetPost('membership_type_id') ? (int)$this->request->getGetPost('membership_type_id') : null,
                'membership_status'  => trim((string)$this->request->getGetPost('membership_status')),
                'joining_from'       => trim((string)$this->request->getGetPost('joining_from')),
                'joining_to'         => trim((string)$this->request->getGetPost('joining_to')),
            ];
        }

        $memberModel = model(MemberModel::class);
        $members = $memberModel->getMembersForExport($orgId, $filters, $memberIds);

        $palette = BrandThemeService::getThemePaletteForOrganization($org);
        $headerHex = ltrim($palette['primary'] ?? '#059669', '#');
        if (!preg_match('/^[0-9a-fA-F]{6}$/', $headerHex)) {
            $headerHex = '059669';
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Members');

        $orgName = $org['organization_name'] ?? 'Community Organization';
        $scopeLabel = !empty($memberIds) ? 'Selected Members' : ($scope === 'all' ? 'All Members' : 'Filtered Members');

        // Title & Metadata rows
        $headers = [
            'Member ID',
            'Membership Number',
            'Full Name',
            'First Name',
            'Middle Name',
            'Last Name',
            'Gender',
            'Date of Birth',
            'Age',
            'Blood Group',
            'Marital Status',
            'Mobile Number',
            'Alternate Mobile',
            'WhatsApp Number',
            'Email Address',
            'Complete Permanent Address',
            'Complete Current Address',
            'Membership Type',
            'Joining Date',
            'Expiry Date',
            'Membership Status',
            'Approval Status',
            'Membership Fee',
            'Payment Status',
            'Designation',
            'Committee',
            'Qualification',
            'Occupation',
            'Company Name',
            'Family Members',
        ];
        $lastColLetter = Coordinate::stringFromColumnIndex(count($headers));

        $sheet->setCellValue('A1', $orgName . ' - Members Directory');
        $sheet->mergeCells("A1:{$lastColLetter}1");
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '0F172A']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        $sheet->setCellValue('A2', "Exported on: " . date('d M Y, h:i A') . "  |  Scope: {$scopeLabel}  |  Total Records: " . count($members));
        $sheet->mergeCells("A2:{$lastColLetter}2");
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '64748B']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(18);

        // Header Row (Row 4)
        $headerRow = 4;
        foreach ($headers as $colIdx => $heading) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue("{$colLetter}{$headerRow}", $heading);
        }

        $sheet->getStyle("A{$headerRow}:{$lastColLetter}{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => strtoupper($headerHex)]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(24);
        $sheet->freezePane('A5');

        // Data Rows
        $rowNum = 5;
        $stringCols = [2, 12, 13, 14]; // Membership Number, Mobile, Alt Mobile, WhatsApp
        foreach ($members as $index => $m) {
            $permAddr = implode(', ', array_filter([
                trim((string)($m['permanent_address'] ?? '')),
                trim((string)($m['permanent_city'] ?? '')),
                trim((string)($m['permanent_taluka'] ?? '')),
                trim((string)($m['permanent_district'] ?? '')),
                trim((string)($m['permanent_state'] ?? '')),
                trim((string)($m['permanent_pincode'] ?? '')),
                trim((string)($m['permanent_country'] ?? '')),
            ]));

            $currAddr = implode(', ', array_filter([
                trim((string)($m['current_address'] ?? '')),
                trim((string)($m['current_city'] ?? '')),
                trim((string)($m['current_taluka'] ?? '')),
                trim((string)($m['current_district'] ?? '')),
                trim((string)($m['current_state'] ?? '')),
                trim((string)($m['current_pincode'] ?? '')),
                trim((string)($m['current_country'] ?? '')),
            ]));

            $rowValues = [
                (int)$m['id'],
                (string)($m['member_code'] ?? ''),
                (string)($m['full_name'] ?? ''),
                (string)($m['first_name'] ?? ''),
                (string)($m['middle_name'] ?? ''),
                (string)($m['last_name'] ?? ''),
                ucfirst((string)($m['gender'] ?? '')),
                !empty($m['date_of_birth']) ? date('d-m-Y', strtotime($m['date_of_birth'])) : '',
                $m['age'] !== null ? (int)$m['age'] : '',
                (string)($m['blood_group_name'] ?? ''),
                ucfirst((string)($m['marital_status'] ?? '')),
                (string)($m['mobile'] ?? ''),
                (string)($m['alternate_mobile'] ?? ''),
                (string)($m['whatsapp_number'] ?? ''),
                (string)($m['email'] ?? ''),
                $permAddr,
                $currAddr,
                (string)($m['membership_type_name'] ?? ''),
                !empty($m['joining_date']) ? date('d-m-Y', strtotime($m['joining_date'])) : '',
                !empty($m['expiry_date']) ? date('d-m-Y', strtotime($m['expiry_date'])) : 'Lifetime',
                ucfirst((string)($m['membership_status'] ?? '')),
                ucfirst((string)($m['approval_status'] ?? '')),
                (float)($m['membership_fee'] ?? 0),
                ucfirst((string)($m['payment_status'] ?? '')),
                (string)($m['designation'] ?? ''),
                (string)($m['committee_name'] ?? ''),
                (string)($m['qualification_name'] ?? ''),
                (string)($m['occupation_name'] ?? ''),
                (string)($m['company_name'] ?? ''),
                (int)($m['family_member_count'] ?? 0),
            ];

            foreach ($rowValues as $colIdx => $val) {
                $colNum = $colIdx + 1;
                $colLetter = Coordinate::stringFromColumnIndex($colNum);
                $cellCoord = "{$colLetter}{$rowNum}";

                if (in_array($colNum, $stringCols, true)) {
                    $sheet->setCellValueExplicit($cellCoord, (string)$val, DataType::TYPE_STRING);
                } else {
                    $sheet->setCellValue($cellCoord, $val);
                }
            }

            // Zebra striping
            $rowStyle = [
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ];
            if ($index % 2 === 1) {
                $rowStyle['fill'] = ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']];
            }
            $sheet->getStyle("A{$rowNum}:{$lastColLetter}{$rowNum}")->applyFromArray($rowStyle);
            $sheet->getStyle("W{$rowNum}")->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getRowDimension($rowNum)->setRowHeight(20);

            $rowNum++;
        }

        if ($rowNum > 5) {
            $lastDataRow = $rowNum - 1;
            $sheet->setAutoFilter("A{$headerRow}:{$lastColLetter}{$lastDataRow}");
        }

        // Auto-size columns with sensible max width for long text columns
        for ($c = 1; $c <= count($headers); $c++) {
            $colLetter = Coordinate::stringFromColumnIndex($c);
            if ($c === 16 || $c === 17) {
                $sheet->getColumnDimension($colLetter)->setWidth(40);
                $sheet->getStyle("{$colLetter}5:{$colLetter}" . max(5, $rowNum - 1))->getAlignment()->setWrapText(true);
            } else {
                $sheet->getColumnDimension($colLetter)->setAutoSize(true);
            }
        }

        $filename = 'members_export_' . date('Ymd_His') . '.xlsx';

        if (ob_get_length()) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * 19. Membership Card Preview Page
     */
    public function card(int $id)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->getMemberWithDetails($id, $orgId);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member record not found.');
        }

        $palette = BrandThemeService::getThemePaletteForOrganization($org);
        $cardData = MembershipCardService::prepareCardData($member, $org ?? [], $palette);

        return view('org/members/card', [
            'org'        => $org,
            'user'       => $user,
            'member'     => $member,
            'card'       => $cardData,
            'pageTitle'  => 'Membership Card: ' . $member['full_name'],
            'activeMenu' => 'members',
        ]);
    }

    /**
     * 20. Download Individual Membership Card as PDF
     */
    public function cardPdf(int $id)
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $memberModel = model(MemberModel::class);
        $member = $memberModel->getMemberWithDetails($id, $orgId);

        if (!$member) {
            return redirect()->to(site_url('org/members'))->with('error', 'Member record not found.');
        }

        $palette = BrandThemeService::getThemePaletteForOrganization($org);
        $cardData = MembershipCardService::prepareCardData($member, $org ?? [], $palette);

        $html = view('org/members/card_pdf', ['card' => $cardData]);
        $pdfBytes = MembershipCardService::renderPdf($html, 'A4', 'portrait');

        $safeCode = preg_replace('/[^A-Za-z0-9_-]/', '_', $cardData['member_code'] ?: (string)$id);
        $filename = 'membership_card_' . $safeCode . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdfBytes);
    }

    /**
     * Resolve members for bulk card generation
     */
    protected function resolveBulkMembers(int $orgId): array
    {
        $scope = (string)($this->request->getGetPost('scope') ?: 'selected');
        $rawIds = $this->request->getGetPost('member_ids');
        $memberIds = [];
        if (is_array($rawIds)) {
            $memberIds = $rawIds;
        } elseif (is_string($rawIds) && trim($rawIds) !== '') {
            $memberIds = explode(',', $rawIds);
        }

        $filters = [];
        if ($scope !== 'all' && empty($memberIds)) {
            $filters = [
                'search'             => trim((string)$this->request->getGetPost('search')),
                'membership_type_id' => $this->request->getGetPost('membership_type_id') ? (int)$this->request->getGetPost('membership_type_id') : null,
                'membership_status'  => trim((string)$this->request->getGetPost('membership_status')),
                'joining_from'       => trim((string)$this->request->getGetPost('joining_from')),
                'joining_to'         => trim((string)$this->request->getGetPost('joining_to')),
            ];
        }

        $memberModel = model(MemberModel::class);
        return $memberModel->getMembersForExport($orgId, $filters, $memberIds);
    }

    /**
     * 21. Bulk Download Membership Cards as Combined PDF
     */
    public function cardsBulkPdf()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $members = $this->resolveBulkMembers($orgId);
        if (empty($members)) {
            return redirect()->back()->with('error', 'No members found to generate membership cards.');
        }

        @set_time_limit(120);
        $palette = BrandThemeService::getThemePaletteForOrganization($org);
        $cards = [];
        foreach ($members as $m) {
            $cards[] = MembershipCardService::prepareCardData($m, $org ?? [], $palette);
        }

        $html = view('org/members/card_pdf_bulk', ['cards' => $cards]);
        $pdfBytes = MembershipCardService::renderPdf($html, 'A4', 'portrait');

        $filename = 'membership_cards_' . date('Ymd_His') . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdfBytes);
    }

    /**
     * 22. Bulk Download Membership Cards as ZIP (Individual PDF per member)
     */
    public function cardsBulkZip()
    {
        [$user, $org] = $this->getOrgContext();
        $orgId = (int)($user['organization_id'] ?? 0);

        $members = $this->resolveBulkMembers($orgId);
        if (empty($members)) {
            return redirect()->back()->with('error', 'No members found to generate membership cards.');
        }

        if (!class_exists(\ZipArchive::class)) {
            return redirect()->back()->with('error', 'ZIP extension is not enabled on this server.');
        }

        @set_time_limit(180);
        $palette = BrandThemeService::getThemePaletteForOrganization($org);

        $tmpZip = tempnam(sys_get_temp_dir(), 'mcards_') . '.zip';
        $zip = new \ZipArchive();
        if ($zip->open($tmpZip, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Unable to create ZIP archive.');
        }

        foreach ($members as $m) {
            $cardData = MembershipCardService::prepareCardData($m, $org ?? [], $palette);
            $html = view('org/members/card_pdf', ['card' => $cardData]);
            $pdfBytes = MembershipCardService::renderPdf($html, 'A4', 'portrait');

            $safeCode = preg_replace('/[^A-Za-z0-9_-]/', '_', $cardData['member_code'] ?: (string)$cardData['member_id']);
            $safeName = preg_replace('/[^A-Za-z0-9_-]/', '_', $cardData['full_name'] ?: 'member');
            $zip->addFromString("{$safeCode}_{$safeName}.pdf", $pdfBytes);
        }

        $zip->close();

        $zipData = file_get_contents($tmpZip);
        @unlink($tmpZip);

        $filename = 'membership_cards_' . date('Ymd_His') . '.zip';

        return $this->response
            ->setHeader('Content-Type', 'application/zip')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($zipData);
    }
}

