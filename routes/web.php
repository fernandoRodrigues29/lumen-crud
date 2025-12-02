<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// Rotas do CRUD
$router->group(['prefix' => 'api/contacts'], function () use ($router) {
    $router->get('/', 'ContactController@index');
    $router->get('/{id}', 'ContactController@show');
    $router->post('/', 'ContactController@store');
    $router->put('/{id}', 'ContactController@update');
    $router->delete('/{id}', 'ContactController@destroy');
});