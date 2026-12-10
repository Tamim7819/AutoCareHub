<?php
/** @var Router $router  (created in public/index.php) */

// Public
$router->get('/',       'HomeController@index');       // landing page
$router->get('/status', 'HomeController@status');      // setup check, only works when APP_DEBUG = true

// Authentication
$router->get('/register',  'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/login',     'AuthController@showLogin');
$router->post('/login',    'AuthController@login');
$router->post('/logout',   'AuthController@logout');

// Protected (login required)
$router->get('/dashboard', 'DashboardController@index');

// Vehicles (CRUD)
$router->get('/vehicles',               'VehicleController@index');
$router->get('/vehicles/create',        'VehicleController@create');
$router->post('/vehicles',              'VehicleController@store');
$router->get('/vehicles/{id}',          'VehicleController@show');
$router->get('/vehicles/{id}/edit',     'VehicleController@edit');
$router->post('/vehicles/{id}/update',  'VehicleController@update');
$router->post('/vehicles/{id}/delete',  'VehicleController@delete');

// Service records (CRUD)
$router->get('/services',               'ServiceController@index');
$router->get('/services/create',        'ServiceController@create');
$router->post('/services',              'ServiceController@store');
$router->get('/services/{id}/edit',     'ServiceController@edit');
$router->post('/services/{id}/update',  'ServiceController@update');
$router->post('/services/{id}/delete',  'ServiceController@delete');

// Maintenance reminders (CRUD + complete/reopen)
$router->get('/reminders',                'ReminderController@index');
$router->get('/reminders/create',         'ReminderController@create');
$router->post('/reminders',               'ReminderController@store');
$router->get('/reminders/{id}/edit',      'ReminderController@edit');
$router->post('/reminders/{id}/update',   'ReminderController@update');
$router->post('/reminders/{id}/complete', 'ReminderController@complete');
$router->post('/reminders/{id}/reopen',   'ReminderController@reopen');
$router->post('/reminders/{id}/delete',   'ReminderController@delete');

// Expense reports and profile
$router->get('/reports',           'ReportController@index');
$router->get('/profile',           'ProfileController@show');
$router->post('/profile',          'ProfileController@update');
$router->post('/profile/password', 'ProfileController@password');
