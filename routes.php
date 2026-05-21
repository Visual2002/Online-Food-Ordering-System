<?php

$router->get('/', 'HomeController@index'); //Home page route
$router->get('/listings', 'ListingController@index'); //View all listings route
$router->get('/listings/create', 'ListingController@create', ['auth']); //Create a listing route
$router->get('/listings/edit/{id}', 'ListingController@edit', ['auth']); //Edit a listing route
$router->get('/listings/search', 'ListingController@search'); //Search for a listing route
$router->get('/cart/items', 'CartController@cart'); //View cart route
$router->get('/listings/{id}', 'ListingController@show'); //View a single listing route 
$router->post('/cart/addToCart', 'CartController@addToCart'); // Route for adding to cart
$router->post('/cart/update-cart', 'CartController@updateCart'); // Route for updating cart
$router->post('/cart/remove-cart', 'CartController@removeFromCart'); // Route for removing from cart
$router->get('/cart/checkout', 'CartController@checkOut'); // Route for checkout
$router->get('/users/profile_page', 'UserController@profilePage'); // Route for profile page
$router->post('/payment/charge', 'PaymentController@charge'); // Route for payment

$router->post('/listings', 'ListingController@store', ['auth']); //Store a listing route
$router->put('/listings/{id}', 'ListingController@update', ['auth']);  //Update a listing route
$router->delete('/listings/{id}', 'ListingController@destroy', ['auth']);  //Delete a listing route
$router->post('/users/profile', 'UserController@profileUpdate'); // Route for updating profile

$router->get('/auth/register', 'UserController@create', ['guest']); //Register route
$router->get('/auth/login', 'UserController@login', ['guest']); //Login route

$router->post('/auth/register', 'UserController@store' , ['guest']); //Store user route
$router->post('/auth/logout', 'UserController@logout', ['auth']); //Logout route
$router->post('/auth/login', 'UserController@authenticate', ['guest']); //Authenticate user route
$router->get('/payment/complete', 'PaymentController@complete'); // Route for payment completion
$router->get('/cart/all', 'CartController@all');
$router->post('/cart/update_order_status', 'CartController@updateOrderStatus'); // Route for updating order status