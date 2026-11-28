<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\OrganizationModel;
use App\Services\AuditService;

class AuthController extends BaseController
{
    /**
     * Default index: redirect to appropriate login
     */
    public function index()
    {
        $session = session();
        if ($session->get('is_logged_in')) {
            $user = $session->get('user');
            if ($user['role'] === 'superadmin') {
                return redirect()->to(site_url('admin/dashboard'));
            }
            return redirect()->to(site_url('org/dashboard'));
        }
        return redirect()->to(site_url('admin/login'));
    }

    /**
     * Super Admin Login View & Submission
     */
    public function adminLogin()
    {
        $session = session();

        // Already logged in as superadmin
        if ($session->get('is_logged_in') && ($session->get('user')['role'] ?? '') === 'superadmin') {
            return redirect()->to(site_url('admin/dashboard'));
        }

        if ($this->request->is('post') || strtolower($this->request->getMethod()) === 'post') {
            $rules = [
                'login'    => 'required|min_length[3]',
                'password' => 'required',
            ];

            if (!$this->validate($rules)) {
                return view('auth/admin_login', [
                    'validation' => $this->validator,
                    'oldInput'   => $this->request->getPost(),
                ]);
            }

            $login    = trim((string)$this->request->getPost('login'));
            $password = (string)$this->request->getPost('password');
            $remember = (bool)$this->request->getPost('remember');

            $userModel = model(UserModel::class);
            $auth = $userModel->authenticateSuperAdmin($login, $password);

            if (!$auth['status']) {
                AuditService::log(
                    'FAILED_SUPERADMIN_LOGIN',
                    'rbac_users',
                    null,
                    null,
                    ['attempted_login' => $login, 'reason' => $auth['message']]
                );
                return redirect()->back()->withInput()->with('error', $auth['message']);
            }

            $user = $auth['user'];

            // Update last login
            $userModel->update($user['id'], [
                'last_login_at' => date('Y-m-d H:i:s')
            ]);

            // Set Session
            $session->set([
                'is_logged_in' => true,
                'user'         => [
                    'id'              => $user['id'],
                    'username'        => $user['username'],
                    'email'           => $user['email'],
                    'role'            => $user['role'],
                    'status'          => $user['status'],
                    'organization_id' => null,
                ],
                'logged_role'  => 'superadmin',
            ]);

            AuditService::log(
                'SUPERADMIN_LOGIN',
                'rbac_users',
                $user['id'],
                null,
                ['username' => $user['username'], 'remember' => $remember],
                $user['id']
            );

            $redirectUrl = $session->get('redirect_url');
            if ($redirectUrl) {
                $session->remove('redirect_url');
                return redirect()->to($redirectUrl);
            }

            return redirect()->to(site_url('admin/dashboard'))->with('success', 'Welcome back, ' . esc($user['username']) . '!');
        }

        return view('auth/admin_login');
    }

    /**
     * Organization Login View & Submission
     */
    public function orgLogin()
    {
        $session = session();

        if ($session->get('is_logged_in') && in_array($session->get('user')['role'] ?? '', ['org_admin', 'org_staff', 'org_member'])) {
            return redirect()->to(site_url('org/dashboard'));
        }

        $targetOrg = null;
        $orgCodeParam = trim((string)($this->request->getGet('org') ?: $this->request->getGet('code')));
        if (!empty($orgCodeParam)) {
            $orgModel = model(\App\Models\OrganizationModel::class);
            $targetOrg = $orgModel->where('organization_code', $orgCodeParam)
                                  ->orWhere('id', is_numeric($orgCodeParam) ? (int)$orgCodeParam : 0)
                                  ->first();
        }

        if ($this->request->is('post') || strtolower($this->request->getMethod()) === 'post') {
            $rules = [
                'login'    => 'required|min_length[3]',
                'password' => 'required',
            ];

            if (!$this->validate($rules)) {
                return view('auth/org_login', [
                    'validation' => $this->validator,
                    'oldInput'   => $this->request->getPost(),
                    'targetOrg'  => $targetOrg,
                ]);
            }

            $login    = trim((string)$this->request->getPost('login'));
            $password = (string)$this->request->getPost('password');

            $userModel = model(UserModel::class);
            $auth = $userModel->authenticateOrgUser($login, $password);

            if (!$auth['status']) {
                AuditService::log(
                    'FAILED_ORG_LOGIN',
                    'rbac_users',
                    null,
                    null,
                    ['attempted_login' => $login, 'reason' => $auth['message']]
                );
                return redirect()->back()->withInput()->with('error', $auth['message']);
            }

            $user = $auth['user'];
            $org  = $auth['organization'];

            // Update last login
            $userModel->update($user['id'], [
                'last_login_at' => date('Y-m-d H:i:s')
            ]);

            // Set Session
            $session->set([
                'is_logged_in'        => true,
                'user'                => [
                    'id'              => $user['id'],
                    'username'        => $user['username'],
                    'email'           => $user['email'],
                    'role'            => $user['role'],
                    'status'          => $user['status'],
                    'organization_id' => $user['organization_id'],
                ],
                'organization'        => $org,
                'logged_role'         => 'organization',
            ]);

            AuditService::log(
                'ORG_LOGIN',
                'org_organizations',
                $org['id'],
                null,
                [
                    'username'          => $user['username'],
                    'organization_code' => $org['organization_code'],
                    'organization_name' => $org['organization_name'],
                ],
                $user['id']
            );

            return redirect()->to(site_url('org/dashboard'))->with('success', 'Welcome to ' . esc($org['organization_name']) . ' Portal!');
        }

        return view('auth/org_login', [
            'targetOrg' => $targetOrg,
        ]);
    }

    /**
     * Forgot Password Handler
     */
    public function forgotPassword()
    {
        if ($this->request->is('post') || strtolower($this->request->getMethod()) === 'post') {
            $email = trim((string)$this->request->getPost('email'));
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return redirect()->back()->with('error', 'Please provide a valid registered email address.');
            }

            $userModel = model(UserModel::class);
            $user = $userModel->where('email', $email)->first();

            if ($user) {
                AuditService::log(
                    'PASSWORD_RESET_REQUESTED',
                    'rbac_users',
                    $user['id'],
                    null,
                    ['email' => $email]
                );
            }

            return redirect()->back()->with('info', 'If your email is registered in the system, password reset instructions have been forwarded to your system administrator.');
        }

        return redirect()->to(site_url('admin/login'));
    }

    /**
     * Secure Logout
     */
    public function logout()
    {
        $session = session();
        $user = $session->get('user');

        if ($user) {
            AuditService::log(
                'LOGOUT',
                'rbac_users',
                $user['id'],
                null,
                ['username' => $user['username']]
            );
        }

        $isSuperAdmin = ($user['role'] ?? '') === 'superadmin';
        $session->destroy();

        if ($isSuperAdmin) {
            return redirect()->to(site_url('admin/login'))->with('success', 'You have been successfully logged out.');
        }
        return redirect()->to(site_url('org/login'))->with('success', 'You have been successfully logged out.');
    }
}
