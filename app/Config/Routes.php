<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home route - choose ONE of these:
$routes->get('/', 'Auth::login');  // Homepage goes to login

// Auth routes
$routes->match(['get', 'post'], 'register', 'Auth::register');
$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->get('dashboard', 'Auth::dashboard');
$routes->get('logout', 'Auth::logout');