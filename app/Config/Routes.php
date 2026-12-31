<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'ProductController::index');
$routes->get('homepage', 'ProductController::index');
//auth
$routes->get('login', 'AuthController::loginview');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerView');
$routes->post('register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');

$routes->get('cart', 'ProductController::viewCart');
$routes->post('cart/add', 'ProductController::addToCart');
$routes->post('cart/update', 'ProductController::updateCart');
$routes->post('cart/remove', 'ProductController::removeCart');
$routes->post('cart/order', 'ProductController::placeOrder');

$routes->get('wishlist', 'ProductController::viewWishlist');
$routes->post('wishlist/add', 'ProductController::addToWishlist');
$routes->post('wishlist/remove', 'ProductController::removeWishlist');
