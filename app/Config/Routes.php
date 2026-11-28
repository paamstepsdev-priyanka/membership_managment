<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Root URL directs to portal routing
$routes->get('/', 'AuthController::index');

// Public Authentication Routes
$routes->match(['GET', 'POST'], 'admin/login', 'AuthController::adminLogin');
$routes->match(['GET', 'POST'], 'org/login', 'AuthController::orgLogin');
$routes->post('forgot-password', 'AuthController::forgotPassword');
$routes->get('admin/logout', 'AuthController::logout');
$routes->get('org/logout', 'AuthController::logout');
$routes->get('logout', 'AuthController::logout');

// Super Admin Protected Routes
$routes->group('admin', ['filter' => 'superadmin'], static function ($routes) {
    $routes->get('dashboard', 'SuperAdmin\DashboardController::index');

    // Organizations
    $routes->get('organizations', 'SuperAdmin\OrganizationController::index');
    $routes->get('organizations/create', 'SuperAdmin\OrganizationController::create');
    $routes->post('organizations/store', 'SuperAdmin\OrganizationController::store');
    $routes->get('organizations/view/(:num)', 'SuperAdmin\OrganizationController::view/$1');
    $routes->get('organizations/edit/(:num)', 'SuperAdmin\OrganizationController::edit/$1');
    $routes->post('organizations/update/(:num)', 'SuperAdmin\OrganizationController::update/$1');
    $routes->match(['GET', 'POST'], 'organizations/toggle-status/(:num)', 'SuperAdmin\OrganizationController::toggleStatus/$1');
    $routes->post('organizations/reset-password/(:num)', 'SuperAdmin\OrganizationController::resetPassword/$1');
    $routes->get('organizations/generate-code', 'SuperAdmin\OrganizationController::generateCode');

    // Audit Logs
    $routes->get('audit-logs', 'SuperAdmin\AuditLogController::index');

    // Settings
    $routes->get('settings', 'SuperAdmin\SettingsController::index');
    $routes->post('settings/profile', 'SuperAdmin\SettingsController::updateProfile');
});

// Organization Protected Routes (Organization Isolated)
$routes->group('org', ['filter' => 'orgauth'], static function ($routes) {
    $routes->get('dashboard', 'Org\DashboardController::index');
    $routes->get('users', 'Org\Masters\UserController::index');
    $routes->get('users/create', 'Org\Masters\UserController::create');
    $routes->get('users/edit/(:num)', 'Org\Masters\UserController::edit/$1');

    // Members Management Module
    $routes->get('members', 'Org\MemberController::index');
    $routes->get('members/create', 'Org\MemberController::create');
    $routes->post('members/store', 'Org\MemberController::store');
    $routes->get('members/view/(:num)', 'Org\MemberController::view/$1');
    $routes->get('members/edit/(:num)', 'Org\MemberController::edit/$1');
    $routes->post('members/update/(:num)', 'Org\MemberController::update/$1');
    $routes->get('members/toggle-status/(:num)', 'Org\MemberController::toggleStatus/$1');
    $routes->get('members/delete/(:num)', 'Org\MemberController::delete/$1');
    $routes->post('members/approve/(:num)', 'Org\MemberController::approve/$1');
    $routes->post('members/reject/(:num)', 'Org\MemberController::reject/$1');
    $routes->match(['GET', 'POST'], 'members/export', 'Org\MemberController::export');
    $routes->get('members/card/(:num)', 'Org\MemberController::card/$1');
    $routes->get('members/card-pdf/(:num)', 'Org\MemberController::cardPdf/$1');
    $routes->match(['GET', 'POST'], 'members/cards-bulk-pdf', 'Org\MemberController::cardsBulkPdf');
    $routes->match(['GET', 'POST'], 'members/cards-bulk-zip', 'Org\MemberController::cardsBulkZip');
    $routes->post('members/add-family/(:num)', 'Org\MemberController::addFamily/$1');
    $routes->get('members/delete-family/(:num)/(:num)', 'Org\MemberController::deleteFamily/$1/$2');
    $routes->post('members/add-nominee/(:num)', 'Org\MemberController::addNominee/$1');
    $routes->get('members/delete-nominee/(:num)/(:num)', 'Org\MemberController::deleteNominee/$1/$2');
    $routes->post('members/upload-doc/(:num)', 'Org\MemberController::uploadDocument/$1');
    $routes->get('members/delete-doc/(:num)/(:num)', 'Org\MemberController::deleteDocument/$1/$2');
    $routes->post('members/renew/(:num)', 'Org\MemberController::renewMembership/$1');

    // Events Management Module
    $routes->get('events', 'Org\EventController::index');
    $routes->get('events/create', 'Org\EventController::create');
    $routes->post('events/store', 'Org\EventController::store');
    $routes->get('events/view/(:num)', 'Org\EventController::view/$1');
    $routes->get('events/edit/(:num)', 'Org\EventController::edit/$1');
    $routes->post('events/update/(:num)', 'Org\EventController::update/$1');
    $routes->get('events/delete/(:num)', 'Org\EventController::delete/$1');
    $routes->get('events/export', 'Org\EventController::export');

    // Organization Master Data Modules
    $routes->group('masters', static function ($routes) {
        // 1. Users Master
        $routes->get('users', 'Org\Masters\UserController::index');
        $routes->get('users/create', 'Org\Masters\UserController::create');
        $routes->post('users/store', 'Org\Masters\UserController::store');
        $routes->get('users/edit/(:num)', 'Org\Masters\UserController::edit/$1');
        $routes->post('users/update/(:num)', 'Org\Masters\UserController::update/$1');
        $routes->get('users/toggle-status/(:num)', 'Org\Masters\UserController::toggleStatus/$1');
        $routes->get('users/delete/(:num)', 'Org\Masters\UserController::delete/$1');

        // 2. User Roles Master
        $routes->get('roles', 'Org\Masters\RoleController::index');
        $routes->get('roles/create', 'Org\Masters\RoleController::create');
        $routes->post('roles/store', 'Org\Masters\RoleController::store');
        $routes->get('roles/edit/(:num)', 'Org\Masters\RoleController::edit/$1');
        $routes->post('roles/update/(:num)', 'Org\Masters\RoleController::update/$1');
        $routes->get('roles/toggle-status/(:num)', 'Org\Masters\RoleController::toggleStatus/$1');
        $routes->get('roles/delete/(:num)', 'Org\Masters\RoleController::delete/$1');

        // 3. Blood Groups Master
        $routes->get('blood-groups', 'Org\Masters\BloodGroupController::index');
        $routes->get('blood-groups/create', 'Org\Masters\BloodGroupController::create');
        $routes->post('blood-groups/store', 'Org\Masters\BloodGroupController::store');
        $routes->get('blood-groups/edit/(:num)', 'Org\Masters\BloodGroupController::edit/$1');
        $routes->post('blood-groups/update/(:num)', 'Org\Masters\BloodGroupController::update/$1');
        $routes->get('blood-groups/toggle-status/(:num)', 'Org\Masters\BloodGroupController::toggleStatus/$1');
        $routes->get('blood-groups/delete/(:num)', 'Org\Masters\BloodGroupController::delete/$1');

        // 4. Qualifications
        $routes->get('qualifications', 'Org\Masters\QualificationController::index');
        $routes->get('qualifications/create', 'Org\Masters\QualificationController::create');
        $routes->post('qualifications/store', 'Org\Masters\QualificationController::store');
        $routes->get('qualifications/edit/(:num)', 'Org\Masters\QualificationController::edit/$1');
        $routes->post('qualifications/update/(:num)', 'Org\Masters\QualificationController::update/$1');
        $routes->get('qualifications/toggle-status/(:num)', 'Org\Masters\QualificationController::toggleStatus/$1');
        $routes->get('qualifications/delete/(:num)', 'Org\Masters\QualificationController::delete/$1');

        // 5. Occupations
        $routes->get('occupations', 'Org\Masters\OccupationController::index');
        $routes->get('occupations/create', 'Org\Masters\OccupationController::create');
        $routes->post('occupations/store', 'Org\Masters\OccupationController::store');
        $routes->get('occupations/edit/(:num)', 'Org\Masters\OccupationController::edit/$1');
        $routes->post('occupations/update/(:num)', 'Org\Masters\OccupationController::update/$1');
        $routes->get('occupations/toggle-status/(:num)', 'Org\Masters\OccupationController::toggleStatus/$1');
        $routes->get('occupations/delete/(:num)', 'Org\Masters\OccupationController::delete/$1');

        // 6. Relationships
        $routes->get('relationships', 'Org\Masters\RelationshipController::index');
        $routes->get('relationships/create', 'Org\Masters\RelationshipController::create');
        $routes->post('relationships/store', 'Org\Masters\RelationshipController::store');
        $routes->get('relationships/edit/(:num)', 'Org\Masters\RelationshipController::edit/$1');
        $routes->post('relationships/update/(:num)', 'Org\Masters\RelationshipController::update/$1');
        $routes->get('relationships/toggle-status/(:num)', 'Org\Masters\RelationshipController::toggleStatus/$1');
        $routes->get('relationships/delete/(:num)', 'Org\Masters\RelationshipController::delete/$1');
    });
});
