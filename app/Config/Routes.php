<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');
$routes->get('/', 'Tasks::index');
$routes->get('/create', 'Tasks::create');
$routes->post('/store', 'Tasks::store');
$routes->get('/delete/(:num)', 'Tasks::delete/$1');
