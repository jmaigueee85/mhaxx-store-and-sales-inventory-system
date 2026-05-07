<?php

namespace Config;

$routes = Services::routes();

$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attemptLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::attemptRegister');
$routes->get('/logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('/products', 'Products::index');
    $routes->get('/products/create', 'Products::create');
    $routes->post('/products', 'Products::store');
    $routes->get('/products/(:num)/edit', 'Products::edit/$1');
    $routes->put('/products/(:num)', 'Products::update/$1');
    $routes->delete('/products/(:num)', 'Products::delete/$1');

    $routes->get('/categories', 'Categories::index');
    $routes->get('/categories/create', 'Categories::create');
    $routes->post('/categories', 'Categories::store');
    $routes->get('/categories/(:num)/edit', 'Categories::edit/$1');
    $routes->put('/categories/(:num)', 'Categories::update/$1');
    $routes->delete('/categories/(:num)', 'Categories::delete/$1');

    $routes->get('/sales', 'Sales::index');
    $routes->get('/sales/create', 'Sales::create');
    $routes->post('/sales', 'Sales::store');
    $routes->get('/sales/(:num)', 'Sales::show/$1');

    $routes->get('/users', 'Users::index');
    $routes->get('/users/create', 'Users::create');
    $routes->post('/users', 'Users::store');
    $routes->get('/users/(:num)/edit', 'Users::edit/$1');
    $routes->put('/users/(:num)', 'Users::update/$1');
    $routes->delete('/users/(:num)', 'Users::delete/$1');
});
