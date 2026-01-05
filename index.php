<?php

require_once __DIR__ . '/Core/Router.php';

$router = new Router();

// Routes
$router->get('/', 'AuthController@ShowRegisterForm'); // Add home route
$router->get('/register', 'AuthController@ShowRegisterForm');
$router->get('/login', 'AuthController@ShowLoginForm');
$router->post('/login', 'AuthController@login');
$router->post('/register', 'AuthController@register');

$router->dispatch();