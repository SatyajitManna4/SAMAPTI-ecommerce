<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Homepage (loads seeded products & DB cart count)
$routes->get('/', 'ProductController::index');
$routes->get('homepage', 'ProductController::index');

// Auth Routes
$routes->get('login', 'AuthController::loginview');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerView');
$routes->post('register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');

// Database Cart Routes (handled by ProductController)
$routes->get('cart', 'ProductController::viewCart');
$routes->post('cart/add', 'ProductController::addToCart');
$routes->post('cart/update', 'ProductController::updateCart');
$routes->post('cart/remove', 'ProductController::removeCart');
$routes->post('cart/order', 'ProductController::placeOrder');
