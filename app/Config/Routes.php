<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('/test-log', 'Home::testLog');

/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN
|--------------------------------------------------------------------------
*/
$routes->get('/register', 'Auth::register');
$routes->post('/save', 'Auth::save'); // SOLO POST 

$routes->get('/login', 'Auth::login');
$routes->post('/auth', 'Auth::auth'); // SOLO POST 

$routes->get('/logout', 'Auth::logout');
$routes->get('auth', 'Auth::index');


/*
|--------------------------------------------------------------------------
| RECUPERACIÓN DE CONTRASEÑA
|--------------------------------------------------------------------------
*/
$routes->get('/forgot', 'Auth::forgot');
$routes->post('/send-reset', 'Auth::sendReset'); // SOLO POST 
$routes->get('/reset/(:any)', 'Auth::reset/$1');
$routes->post('/update-password', 'Auth::updatePassword'); // SOLO POST 


/*
|--------------------------------------------------------------------------
| ZONAS PROTEGIDAS
|--------------------------------------------------------------------------
*/
$routes->get('/dashboard', 'Auth::dashboard', ['filter' => 'auth']);

$routes->get('/inventory', 'Inventory::index', ['filter' => 'auth']);
$routes->get('/inventory/add', 'Inventory::create', ['filter' => 'auth:admin']);
$routes->post('/inventory/save', 'Inventory::store', ['filter' => 'auth:admin']);
$routes->get('/inventory/edit/(:num)', 'Inventory::edit/$1', ['filter' => 'auth:admin']);
$routes->post('/inventory/update/(:num)', 'Inventory::update/$1', ['filter' => 'auth:admin']);
$routes->get('/inventory/delete/(:num)', 'Inventory::delete/$1', ['filter' => 'auth:admin']);

$routes->get('/admin', 'Admin::index', [
    'filter' => 'auth:admin'
]);