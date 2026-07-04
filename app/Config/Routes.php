<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Redirect root ke dashboard atau login
$routes->get('/', function () {
    return redirect()->to(session()->get('user_id') ? '/dashboard' : '/login');
});

// Auth
$routes->get('/login',    'AuthController::login');
$routes->post('/login',   'AuthController::authenticate');
$routes->get('/register', 'AuthController::register');
$routes->post('/register','AuthController::save');
$routes->get('/logout',   'AuthController::logout');

// Protected routes
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // Clients
    $routes->get('clients',             'ClientController::index');
    $routes->get('clients/create',      'ClientController::create');
    $routes->post('clients',            'ClientController::store');
    $routes->get('clients/(:num)',      'ClientController::show/$1');
    $routes->get('clients/(:num)/edit', 'ClientController::edit/$1');
    $routes->post('clients/(:num)',     'ClientController::update/$1');
    $routes->get('clients/(:num)/delete', 'ClientController::delete/$1');

    // Projects
    $routes->get('projects',             'ProjectController::index');
    $routes->get('projects/create',      'ProjectController::create');
    $routes->post('projects',            'ProjectController::store');
    $routes->get('projects/(:num)',      'ProjectController::show/$1');
    $routes->get('projects/(:num)/edit', 'ProjectController::edit/$1');
    $routes->post('projects/(:num)',     'ProjectController::update/$1');
    $routes->get('projects/(:num)/delete', 'ProjectController::delete/$1');

    // Tasks
    $routes->get('tasks',                   'TaskController::index');
    $routes->post('tasks',                  'TaskController::store');
    $routes->get('tasks/(:num)/toggle',     'TaskController::toggle/$1');
    $routes->get('tasks/(:num)/edit',       'TaskController::edit/$1');
    $routes->post('tasks/(:num)',           'TaskController::update/$1');
    $routes->get('tasks/(:num)/delete',     'TaskController::delete/$1');

    // Notes
    $routes->post('notes',              'NoteController::store');
    $routes->get('notes/(:num)/edit',   'NoteController::edit/$1');
    $routes->post('notes/(:num)',       'NoteController::update/$1');
    $routes->get('notes/(:num)/delete', 'NoteController::delete/$1');
});
