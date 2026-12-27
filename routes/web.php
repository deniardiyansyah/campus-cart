<?php

/** @var Router $router */

$router->get('/', 'HomeController@index');

$router->group(['middleware' => ['guest']], function ($r) {
    $r->get('/login', 'AuthController@showLogin');
    $r->post('/login', 'AuthController@login', ['csrf']);
    $r->get('/register', 'AuthController@showRegister');
    $r->post('/register', 'AuthController@register', ['csrf']);
});

$router->post('/logout', 'AuthController@logout', ['csrf', 'auth']);
