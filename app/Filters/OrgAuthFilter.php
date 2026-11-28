<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\OrganizationModel;

class OrgAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session    = session();
        $isLoggedIn = $session->get('is_logged_in');
        $user       = $session->get('user');

        if (!$isLoggedIn || empty($user)) {
            $session->set('redirect_url', current_url());
            return redirect()->to(site_url('org/login'))->with('error', 'Please log in to access your Organization Portal.');
        }

        if ($user['role'] === 'superadmin') {
            return redirect()->to(site_url('admin/dashboard'));
        }

        if (($user['status'] ?? '') !== 'active') {
            $session->destroy();
            return redirect()->to(site_url('org/login'))->with('error', 'Your user account is inactive. Please contact support.');
        }

        // Verify organization is still active
        if (!empty($user['organization_id'])) {
            $orgModel = model(OrganizationModel::class);
            $org = $orgModel->find($user['organization_id']);

            if (!$org || $org['status'] !== 'active') {
                $session->destroy();
                return redirect()->to(site_url('org/login'))->with('error', 'Your organization account is currently inactive. Please contact the Super Administrator.');
            }

            // Check Organization Subscription Expiry
            if (!empty($org['subscription_expires_at'])) {
                $expiresTimestamp = strtotime($org['subscription_expires_at']);
                if ($expiresTimestamp && $expiresTimestamp < time()) {
                    $session->destroy();
                    return redirect()->to(site_url('org/login'))->with('error', 'Your organization subscription has expired. Please contact the administrator to renew.');
                }
            }
        } else {
            $session->destroy();
            return redirect()->to(site_url('org/login'))->with('error', 'No organization associated with this account.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed after request
    }
}

