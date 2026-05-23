<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'FormController::index');
$routes->post('/submit', 'FormController::submit');