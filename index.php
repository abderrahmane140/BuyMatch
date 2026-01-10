<?php

require_once __DIR__ . '/Core/Router.php';

$router = new Router();

// Routes
$router->get('/', 'HomeController@home');
$router->get('/register', 'AuthController@ShowRegisterForm');
$router->get('/login', 'AuthController@ShowLoginForm');
$router->post('/login', 'AuthController@login');
$router->post('/register', 'AuthController@register');
$router->post('/logout', 'AuthController@logout');


//organizer
$router->get('/organizer', 'OrganizerController@orgDashboard');
$router->get('/organizer/matches', 'OrganizerController@matches');
$router->post('/organizer/create','OrganizerController@create');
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
$router->post('/admin/matches/update', 'AdminController@matcheUpdate');

//client 
$router->get('/', 'HomeController@home');
$router->get('/matches', 'HomeController@matches');
$router->get('/matches/{id}', 'HomeController@show');

// Show buy ticket page
$router->get('/tickets/buy/{id}', 'TicketController@create');

// Process ticket purchase
$router->post('/tickets/store', 'TicketController@store');  
















$router->dispatch();