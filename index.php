<?php

require_once __DIR__ . '/Core/Router.php';

$router = new Router();

// Routes
$router->get('/', 'AuthController@ShowRegisterForm'); // Add home route
$router->get('/register', 'AuthController@ShowRegisterForm');
$router->get('/login', 'AuthController@ShowLoginForm');
$router->post('/login', 'AuthController@login');
$router->post('/register', 'AuthController@register');

//organizer
$router->get('/organizer', 'OrganizerController@orgDashboard');
$router->get('/organizer/matches', 'OrganizerController@matches');
$router->post('/organizer/Create','OrganizerController@create');
$router->post('/organizer/update','OrganizerController@update');
$router->post('/organizer/delete','OrganizerController@delete');


//admin

$router->get('/admin', 'AdminController@Dashboard');
$router->get('/admin/organizers', 'AdminController@organizers');
$router->post('/admin/organizers/update', 'AdminController@Activete');

$router->get('/admin/users', 'AdminController@users');
$router->post('/admin/users/update', 'AdminController@ActiveteUser');

//matches

$router->get('/admin/matches', 'AdminController@matches');
$router->post('/admin/matches/update', 'AdminController@matcheUpdate');












$router->dispatch();