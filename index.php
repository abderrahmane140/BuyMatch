<?php

require_once __DIR__ . '/Core/Router.php';

$router = new Router();

// Routes
$router->get('/', 'AuthController@ShowRegisterForm'); // Add home route
$router->get('/register', 'AuthController@ShowRegisterForm');
$router->get('/login', 'AuthController@ShowLoginForm');
$router->post('/login', 'AuthController@login');
$router->post('/register', 'AuthController@register');


$router->get('/organizer', 'OrganizerController@orgDashboard');
$router->get('/organizer/matches', 'OrganizerController@matches');
$router->post('/organizer/Create','OrganizerController@create');
$router->post('/organizer/update','OrganizerController@update');
$router->post('/organizer/delete','OrganizerController@delete');




$router->dispatch();