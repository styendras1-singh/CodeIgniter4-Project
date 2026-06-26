<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// $routes->get('/', 'Home::index');

// User Profile Route
$routes->get('profile', 'ProfileController::index', ['filter' => 'session']);
$routes->post('profile/update', 'ProfileController::update', ['filter' => 'session']);

// Dashboard
$routes->get('/', 'DashboardController::index', ['filter' => 'session']);
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'session']);

// Employees
$routes->group('', ['filter' => 'session'], function ($routes) {

    $routes->get('employees', 'EmployeeController::index');
    $routes->get('employees/create', 'EmployeeController::create');
    $routes->post('employees/store', 'EmployeeController::store');
    $routes->get('employees/edit/(:num)', 'EmployeeController::edit/$1');
    $routes->post('employees/update/(:num)', 'EmployeeController::update/$1');
    $routes->get('employees/delete/(:num)', 'EmployeeController::delete/$1');

    // Users Management
    $routes->get('users', 'UserController::index');
    $routes->get('users/edit/(:num)', 'UserController::edit/$1');
    $routes->post('users/update/(:num)', 'UserController::update/$1');
    $routes->get('users/delete/(:num)', 'UserController::delete/$1');
    $routes->post('users/update-status/(:num)', 'UserController::updateStatus/$1');

    // Roles Management
    $routes->get('roles', 'RoleController::index');
    $routes->get('roles/create', 'RoleController::create');
    $routes->post('roles/store', 'RoleController::store');
    $routes->get('roles/edit/(:num)', 'RoleController::edit/$1');
    $routes->post('roles/update/(:num)', 'RoleController::update/$1');
    $routes->get('roles/delete/(:num)', 'RoleController::delete/$1');

    // Permissions Management
    $routes->get('permissions', 'PermissionController::index');
    $routes->get('permissions/create', 'PermissionController::create');
    $routes->post('permissions/store', 'PermissionController::store');
    $routes->get('permissions/edit/(:num)', 'PermissionController::edit/$1');
    $routes->post('permissions/update/(:num)', 'PermissionController::update/$1');
    $routes->get('permissions/delete/(:num)', 'PermissionController::delete/$1');

    // User Activation
    $routes->get('user-activation', 'UserController::activationList');
    $routes->get('user-activation/toggle/(:num)', 'UserController::toggleActivation/$1');

    // Password Reset
    $routes->get('password-reset', 'UserController::passwordResetList');
    $routes->post('password-reset/update/(:num)', 'UserController::resetPassword/$1');

    // Change Password
    $routes->get('change-password', 'ProfileController::changePassword');
    $routes->post('change-password/update', 'ProfileController::updatePassword');
});

// Shield Routes
service('auth')->routes($routes);