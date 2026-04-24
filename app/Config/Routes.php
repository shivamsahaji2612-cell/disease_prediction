<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public routes
$routes->get('/', 'Home::index');
$routes->get('about', 'About::index');

// Auth routes (guest only)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::loginSubmit');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::registerSubmit');
$routes->get('logout', 'Auth::logout');

// Protected routes (login required)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('predict', 'Predict::index');
    $routes->post('result', 'Predict::result');
    $routes->get('history', 'History::index');
    $routes->get('history/delete/(:num)', 'History::delete/$1');
    $routes->get('cancer-check', 'CancerCheck::index');
    $routes->post('cancer-result', 'CancerCheck::result');
});
