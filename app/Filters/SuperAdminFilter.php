<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SuperAdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $isLoggedIn = $session->get('is_logged_in');
        $user       = $session->get('user');

        if (!$isLoggedIn || empty($user)) {
            $session->set('redirect_url', current_url());
            return redirect()->to(site_url('admin/login'))->with('error', 'Please log in to access the Super Admin Portal.');
        }

        if ($user['role'] !== 'superadmin') {
            return redirect()->to(site_url('admin/login'))->with('error', 'Access denied. Only Super Administrators can access this area.');
        }

        if (($user['status'] ?? '') !== 'active') {
            $session->destroy();
            return redirect()->to(site_url('admin/login'))->with('error', 'Your Super Admin account has been deactivated.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed after request
    }
}

