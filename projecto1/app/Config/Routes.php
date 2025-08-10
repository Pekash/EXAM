<?php

use CodeIgniter\Router\RouteCollection;
use App\Filters\AuthFilter;

/**
 * @var RouteCollection $routes
 */

// Public Routes - No authentication required
$routes->get('/', 'Auth::index');
$routes->post('/auth/login', 'Auth::login');
$routes->get('/auth/login', 'Auth::index');
$routes->get('/insert', 'Home::indexInsert');
$routes->post('/Crear', 'Home::insertUsuario');

// API Routes - Public access
$routes->group('api', function ($routes) {
    // Rutas para libros
    $routes->resource('libros', ['controller' => 'Api\ProductoApiController', 'only' => ['index', 'show', 'create', 'update', 'delete']]);
    
    // Rutas para usuarios
    $routes->resource('usuarios', ['controller' => 'Api\UsuarioApiController', 'only' => ['index', 'show', 'create', 'delete']]);
});

// Protected Routes - Require Authentication
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Dashboard
    $routes->get('/dashboard', 'Home::dashboard');
    $routes->get('/select', 'Home::ControladorSelectFuncion');
    $routes->get('/Vista1', 'Home::index1');
    $routes->get('/Vista2', 'Home::index2');
    $routes->get('/Vista3', 'Home::index3');
    $routes->get('/Suma', 'Suma::index');
    $routes->get('/VistaCss', 'ControladorCss::index');
    $routes->get('/test', 'Home::MetodoTestear');
    $routes->get('/Eliminar/(:any)', 'Home::deleteUsuario/$1');
    $routes->get('/logout', 'Home::logout');

    // Product Routes
    $routes->get('productos/insertar', 'ProductoController::create');
    $routes->post('productos/store', 'ProductoController::store');

    // Purchase Routes
    $routes->get('productos', 'ProductoController::index'); // List products to buy
    $routes->get('compras/buy/(:num)', 'CompraController::buy/$1');
    $routes->get('compras/summary', 'CompraController::summary');
    $routes->get('compras/delete-all', 'CompraController::deleteAll');
    
    // User Management Routes
    $routes->get('usuarios/eliminar', 'Usuarios::eliminar');
    $routes->get('usuarios/buscar', 'Usuarios::eliminar');
    $routes->delete('usuarios/eliminar/(:num)', 'Usuarios::eliminarUsuario/$1');
});

// Ruta temporal para depuración (eliminar en producción)
$routes->get('/debug/table-structure', 'DebugController::checkTableStructure');

// Redirect root to dashboard if logged in, otherwise to login
$routes->get('/', 'Home::index');
