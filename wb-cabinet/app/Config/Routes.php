<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index');

// Auth routes
$routes->group('auth', function($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::login');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::register');
    $routes->get('logout', 'Auth::logout');
});

// Dashboard routes
$routes->group('dashboard', function($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('products', 'Dashboard::products');
    $routes->get('sales', 'Dashboard::sales');
    $routes->get('settings', 'Dashboard::settings');
    $routes->post('settings', 'Dashboard::settings');
});

// API routes
$routes->group('api', function($routes) {
    $routes->post('sync-wb-data', 'Api::syncWbData');
    $routes->get('products', 'Api::getProducts');
    $routes->get('sales', 'Api::getSales');
});
