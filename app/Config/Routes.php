<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// app/Config/Routes.php
// ... (kode routing bawaan CI4) ...

/** * -------------------------------------------------------------------- 
 * API Routes 
 * -------------------------------------------------------------------- 
 */

// Rute untuk registrasi
$routes->post('registrasi', 'RegistrasiController::create');

// Rute untuk login
$routes->post('login', 'LoginController::login');

// Rute untuk logout
$routes->post('logout', 'LogoutController::logout');

// Grup routing untuk '/produk'
$routes->group('produk', function($routes) {
    // GET /produk -> ProdukController::list()
    $routes->get('/', 'ProdukController::list');

    // GET /produk/123 -> ProdukController::detail(123)
    // (:num) adalah placeholder CI4 untuk angka ID
    $routes->get('(:num)', 'ProdukController::detail/$1');

    // POST /produk -> ProdukController::create()
    $routes->post('/', 'ProdukController::create');

    // PUT /produk/123 -> ProdukController::update(123)
    $routes->put('(:num)', 'ProdukController::update/$1');

    // DELETE /produk/123 -> ProdukController::delete(123)
    $routes->delete('(:num)', 'ProdukController::delete/$1');
});