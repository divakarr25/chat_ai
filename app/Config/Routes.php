<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/', 'Chat::index');         // For homepage
$routes->get('chat', 'Chat::index');      // To access via /chat
$routes->post('chat', 'Chat::handleMessage');
