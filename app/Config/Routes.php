<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/auth/authenticate', 'Auth::authenticate');
$routes->get('/auth/logout', 'Auth::logout');
$routes->get('/auth/profile', 'Auth::profile');
$routes->post('/auth/updateProfile', 'Auth::updateProfile');

// Protected routes
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/dashboard', 'Dashboard::index');
    
    // Money Management
    $routes->get('/money', 'Money::index', ['filter' => 'auth:money_view']);
    $routes->get('/money/create', 'Money::create', ['filter' => 'auth:money_create']);
    $routes->post('/money/store', 'Money::store', ['filter' => 'auth:money_create']);
    $routes->get('/money/edit/(:num)', 'Money::edit/$1', ['filter' => 'auth:money_edit']);
    $routes->post('/money/update/(:num)', 'Money::update/$1', ['filter' => 'auth:money_edit']);
    $routes->get('/money/delete/(:num)', 'Money::delete/$1', ['filter' => 'auth:money_delete']);
    $routes->get('/money/detail/(:num)', 'Money::detail/$1');
    $routes->get('/money/getData/(:num)', 'Money::getData/$1');
    $routes->get('/money/getAccounts', 'Money::getAccounts');
    
    // Transactions
    $routes->get('/transaction', 'Transaction::index', ['filter' => 'auth:transaction_view']);
    $routes->get('/transaction/create', 'Transaction::create', ['filter' => 'auth:transaction_create']);
    $routes->post('/transaction/store', 'Transaction::store', ['filter' => 'auth:transaction_create']);
    $routes->get('/transaction/edit/(:num)', 'Transaction::edit/$1', ['filter' => 'auth:transaction_edit']);
    $routes->post('/transaction/update/(:num)', 'Transaction::update/$1', ['filter' => 'auth:transaction_edit']);
    $routes->get('/transaction/delete/(:num)', 'Transaction::delete/$1', ['filter' => 'auth:transaction_delete']);
    $routes->get('/transaction/report', 'Transaction::report');
    $routes->get('/transaction/getData/(:num)', 'Transaction::getData/$1');
    
    // Storage Management
    $routes->get('/storage', 'Storage::index', ['filter' => 'auth:storage_view']);
    $routes->get('/storage/warehouses', 'Storage::warehouses');
    $routes->get('/storage/createWarehouse', 'Storage::createWarehouse', ['filter' => 'auth:storage_create']);
    $routes->post('/storage/storeWarehouse', 'Storage::storeWarehouse', ['filter' => 'auth:storage_create']);
    $routes->get('/storage/editWarehouse/(:num)', 'Storage::editWarehouse/$1', ['filter' => 'auth:storage_edit']);
    $routes->post('/storage/updateWarehouse/(:num)', 'Storage::updateWarehouse/$1', ['filter' => 'auth:storage_edit']);
    $routes->post('/storage/deleteWarehouse/(:num)', 'Storage::deleteWarehouse/$1', ['filter' => 'auth:storage_delete']);
    
    $routes->get('/storage/products', 'Storage::products');
    $routes->get('/storage/createProduct', 'Storage::createProduct', ['filter' => 'auth:storage_create']);
    $routes->post('/storage/storeProduct', 'Storage::storeProduct', ['filter' => 'auth:storage_create']);
    $routes->get('/storage/editProduct/(:num)', 'Storage::editProduct/$1', ['filter' => 'auth:storage_edit']);
    $routes->post('/storage/updateProduct/(:num)', 'Storage::updateProduct/$1', ['filter' => 'auth:storage_edit']);
    $routes->post('/storage/deleteProduct/(:num)', 'Storage::deleteProduct/$1', ['filter' => 'auth:storage_delete']);
    
    $routes->get('/storage/inventory', 'Storage::inventory');
    $routes->get('/storage/inventory/(:num)', 'Storage::inventory/$1');
    $routes->post('/storage/adjustStock', 'Storage::adjustStock', ['filter' => 'auth:storage_edit']);
    $routes->post('/storage/bulkAdjustStock', 'Storage::bulkAdjustStock', ['filter' => 'auth:storage_edit']);
    
    // User Management
    $routes->get('/users', 'Users::index');
    $routes->get('/users/create', 'Users::create');
    $routes->post('/users/store', 'Users::store');
    $routes->get('/users/edit/(:num)', 'Users::edit/$1');
    $routes->post('/users/update/(:num)', 'Users::update/$1');
    $routes->post('/users/delete/(:num)', 'Users::delete/$1');
    $routes->post('/users/toggleStatus/(:num)', 'Users::toggleStatus/$1');
    $routes->get('/users/getData/(:num)', 'Users::getData/$1');

    // Permissions Management
    $routes->get('/permissions', 'Permissions::index');
    $routes->get('/permissions/create', 'Permissions::create');
    $routes->post('/permissions/store', 'Permissions::store');
    $routes->get('/permissions/edit/(:num)', 'Permissions::edit/$1');
    $routes->post('/permissions/update/(:num)', 'Permissions::update/$1');
    $routes->post('/permissions/delete/(:num)', 'Permissions::delete/$1');
    $routes->post('/permissions/assignPermissions', 'Permissions::assignPermissions');
    $routes->get('/permissions/getUserPermissions/(:num)', 'Permissions::getUserPermissions/$1');

    // Human Resources
    $routes->get('/hr', 'HR::index', ['filter' => 'auth:hr_view']);
    $routes->get('/hr/create', 'HR::create', ['filter' => 'auth:hr_create']);
    $routes->post('/hr/store', 'HR::store', ['filter' => 'auth:hr_create']);
    $routes->get('/hr/edit/(:num)', 'HR::edit/$1', ['filter' => 'auth:hr_edit']);
    $routes->post('/hr/update/(:num)', 'HR::update/$1', ['filter' => 'auth:hr_edit']);
    $routes->get('/hr/delete/(:num)', 'HR::delete/$1', ['filter' => 'auth:hr_delete']);
    $routes->get('/hr/detail/(:num)', 'HR::detail/$1');
    $routes->get('/hr/departments', 'HR::departments');
    $routes->get('/hr/department/(:any)', 'HR::department/$1');
    $routes->get('/hr/payroll', 'HR::payroll');
    $routes->get('/hr/getData/(:num)', 'HR::getData/$1');
    
    // Promotions
    $routes->get('/promotion', 'Promotion::index', ['filter' => 'auth:promotion_view']);
    $routes->get('/promotion/create', 'Promotion::create', ['filter' => 'auth:promotion_create']);
    $routes->post('/promotion/store', 'Promotion::store', ['filter' => 'auth:promotion_create']);
    $routes->get('/promotion/edit/(:num)', 'Promotion::edit/$1', ['filter' => 'auth:promotion_edit']);
    $routes->post('/promotion/update/(:num)', 'Promotion::update/$1', ['filter' => 'auth:promotion_edit']);
    $routes->get('/promotion/delete/(:num)', 'Promotion::delete/$1', ['filter' => 'auth:promotion_delete']);
    $routes->get('/promotion/toggleStatus/(:num)', 'Promotion::toggleStatus/$1', ['filter' => 'auth:promotion_edit']);
    $routes->post('/promotion/validate', 'Promotion::validatePromotion');
    $routes->get('/promotion/report', 'Promotion::report');
    $routes->get('/promotion/getData/(:num)', 'Promotion::getData/$1');
    
    // Activity Logs
    $routes->get('/logs', 'Logs::index');
    $routes->get('/logs/search', 'Logs::search');
    $routes->post('/logs/clear', 'Logs::clear');
    
    // Settings
    $routes->get('/settings', 'Settings::index', ['filter' => 'auth:settings_view']);
    $routes->post('/settings/update', 'Settings::update', ['filter' => 'auth:settings_edit']);
    $routes->get('/settings/backup', 'Settings::backup', ['filter' => 'auth:settings_backup']);
});
