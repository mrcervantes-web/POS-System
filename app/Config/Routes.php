<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Authentication Routes (accessible without login)
$routes->get('login', 'Auth::login');
$routes->post('login/authenticate', 'Auth::authenticate');
$routes->get('logout', 'Auth::logout');

// Protected Management Routes
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    // Home / Dashboard
    $routes->get('/', 'Home::index');

    // Customer Management
    $routes->get('customers', 'Customers::index');
    $routes->get('customers/add', 'Customers::add');
    $routes->post('customers/create', 'Customers::create');
    $routes->get('customers/edit/(:num)', 'Customers::edit/$1');
    $routes->post('customers/update/(:num)', 'Customers::update/$1');
    $routes->post('customers/delete/(:num)', 'Customers::delete/$1');

    // Product Management
    $routes->get('products', 'Products::index');
    $routes->get('products/add', 'Products::add');
    $routes->post('products/create', 'Products::create');
    $routes->get('products/edit/(:num)', 'Products::edit/$1');
    $routes->post('products/update/(:num)', 'Products::update/$1');
    $routes->post('products/delete/(:num)', 'Products::delete/$1');

      // Sales Management
    $routes->get('sales', 'Sales::index');
    $routes->get('sales/create', 'Sales::create');
    $routes->post('sales/store', 'Sales::store');
    
    // User / Staff Management
    $routes->get('users', 'Users::index');
    $routes->get('users/add', 'Users::add');
    $routes->post('users/create', 'Users::create');
    $routes->get('users/edit/(:num)', 'Users::edit/$1');
    $routes->post('users/update/(:num)', 'Users::update/$1');
    $routes->post('users/delete/(:num)', 'Users::delete/$1');

});