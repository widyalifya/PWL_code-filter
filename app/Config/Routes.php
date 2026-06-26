<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Main
$routes->get('/', 'Main::index', ['filter' => 'auth']);
$routes->get('/main', 'Main::index');
$routes->get('/main/(:any)', 'Main::index/$1');

// Keranjang
$routes->get('/keranjang', 'TransaksiController::index', ['filter' => 'auth']);

// Produk dari Home
$routes->get('/produks', 'Home::produk');

// Login Logout
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

// Group Produk
$routes->group('produk', ['filter' => 'auth'], function ($routes) {

    // tampil halaman produk
    $routes->get('', 'ProdukController::index');

    // tambah produk
    $routes->post('', 'ProdukController::create');

    // edit produk
    $routes->post('edit/(:any)', 'ProdukController::edit/$1');

    // hapus produk
    $routes->get('delete/(:any)', 'ProdukController::delete/$1');

    $routes->get('download', 'ProdukController::download');
});