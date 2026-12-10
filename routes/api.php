<?php
/** @var Router $router  (created in api/index.php). All endpoints are GET and need a logged-in session. */

$router->get('/dashboard',     'ApiController@dashboard');
$router->get('/vehicles',      'ApiController@vehicles');
$router->get('/vehicles/{id}', 'ApiController@vehicle');
$router->get('/services',      'ApiController@services');
$router->get('/reminders',     'ApiController@reminders');
$router->get('/expenses',      'ApiController@expenses');
