<?php

namespace Config;

$routes = Services::routes();

if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// Public Routes
$routes->get('/', 'Auth::index');
$routes->get('/login', 'Auth::index');
$routes->post('/auth/authenticate', 'Auth::authenticate');
$routes->get('/logout', 'Auth::logout');

// Products Routes
$routes->get('/products', 'Products::index');
$routes->post('/products/store', 'Products::store');
$routes->post('/products/update/(:num)', 'Products::update/$1');
$routes->delete('/products/delete/(:num)', 'Products::delete/$1');

// Categories Routes
$routes->get('/categories', 'Categories::index');
$routes->post('/categories/store', 'Categories::store');
$routes->post('/categories/update/(:num)', 'Categories::update/$1');
$routes->delete('/categories/delete/(:num)', 'Categories::delete/$1');

// Sales Routes
$routes->get('/sales', 'Sales::index');
$routes->get('/sales/pos', 'Sales::pos');
$routes->post('/sales/store', 'Sales::store');
$routes->get('/sales/invoice/(:any)', 'Sales::invoice/$1');

// Reports Routes
$routes->get('/reports', 'Reports::index');
$routes->get('/reports/inventory', 'Reports::inventory');
$routes->get('/reports/sales', 'Reports::sales');

// Profile Routes
$routes->get('/profile', 'Profile::index');
$routes->post('/profile/update', 'Profile::update');

// Dashboard
$routes->get('/dashboard', 'Dashboard::index');

$routes->get('/test', 'Test::index');
$routes->get('/test/check', 'Test::check');
$routes->get('/test/products', 'Test::products');
$routes->get('/test/categories', 'Test::categories');
$routes->get('/logs', 'Logs::index');