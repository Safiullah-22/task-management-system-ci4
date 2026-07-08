<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Home page redirects to tasks if logged in, else login
$routes->get('/', function() {
    return redirect()->to('/tasks');
});

// Authentication Routes
$routes->get('/login', 'AuthController::login');
$routes->post('/login/attempt', 'AuthController::loginAttempt');
$routes->get('/register', 'AuthController::register');
$routes->post('/register/attempt', 'AuthController::registerAttempt');
$routes->get('/logout', 'AuthController::logout');

// Task Routes (Protected by AuthFilter)
$routes->group('tasks', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'TaskController::index');
    $routes->get('create', 'TaskController::create');
    $routes->post('store', 'TaskController::store');
    $routes->get('edit/(:num)', 'TaskController::edit/$1');
    $routes->post('update/(:num)', 'TaskController::update/$1');
    $routes->get('delete/(:num)', 'TaskController::delete/$1');
});
