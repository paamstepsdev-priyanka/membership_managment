<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Services\AuditService;

class SettingsController extends BaseController
{
    public function index()
    {
        $session = session();
        $adminUser = $session->get('user');

        $userModel = model(UserModel::class);
        $user = $userModel->find($adminUser['id']);

        return view('superadmin/settings/index', [
            'user'       => $user,
            'pageTitle'  => 'Platform Settings & Super Admin Profile',
            'activeMenu' => 'settings',
        ]);
    }

    public function updateProfile()
    {
        $session = session();
        $adminUser = $session->get('user');
        $userModel = model(UserModel::class);

        $rules = [
            'email'  => "required|valid_email|is_unique[rbac_users.email,id,{$adminUser['id']}]",
            'mobile' => 'permit_empty|min_length[10]|max_length[15]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'email'  => trim((string)$this->request->getPost('email')),
            'mobile' => trim((string)$this->request->getPost('mobile')),
        ];

        // Check if password change requested
        $newPassword = (string)$this->request->getPost('new_password');
        if (!empty($newPassword)) {
            if (strlen($newPassword) < 6) {
                return redirect()->back()->withInput()->with('errors', ['new_password' => 'New password must be at least 6 characters.']);
            }
            if ($newPassword !== (string)$this->request->getPost('confirm_password')) {
                return redirect()->back()->withInput()->with('errors', ['confirm_password' => 'New password and confirmation do not match.']);
            }
            $updateData['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $userModel->update($adminUser['id'], $updateData);

        // Update session user
        $sessionUser = $session->get('user');
        $sessionUser['email'] = $updateData['email'];
        $session->set('user', $sessionUser);

        AuditService::log(
            'UPDATE_SUPERADMIN_PROFILE',
            'rbac_users',
            $adminUser['id'],
            null,
            ['email' => $updateData['email']]
        );

        return redirect()->to(site_url('admin/settings'))->with('success', 'Profile settings updated successfully.');
    }
}

