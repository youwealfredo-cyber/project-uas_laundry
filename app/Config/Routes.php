<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------- Publik (dikecualikan dari filter auth di Filters.php) ----------
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

// ---------- Semua pengguna yang sudah login ----------
$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');

$routes->group('akun', function ($routes) {
    $routes->get('password', 'Auth::password');
    $routes->post('password', 'Auth::updatePassword');
});

$routes->group('pelanggan', function ($routes) {
    $routes->get('/', 'Pelanggan::index');
    $routes->get('create', 'Pelanggan::create');
    $routes->post('store', 'Pelanggan::store');
    $routes->get('edit/(:num)', 'Pelanggan::edit/$1');
    $routes->post('update/(:num)', 'Pelanggan::update/$1');
    $routes->post('delete/(:num)', 'Pelanggan::delete/$1');
});

$routes->group('transaksi', function ($routes) {
    $routes->get('/', 'Transaksi::index');
    $routes->get('create', 'Transaksi::create');
    $routes->post('store', 'Transaksi::store');
    $routes->get('detail/(:num)', 'Transaksi::detail/$1');
    $routes->get('nota/(:num)', 'Transaksi::nota/$1');
    $routes->post('status/(:num)', 'Transaksi::updateStatus/$1');
    $routes->post('bayar/(:num)', 'Transaksi::bayar/$1');
});

// ---------- Khusus admin ----------
$routes->group('layanan', ['filter' => 'role:admin'], function ($routes) {
    $routes->get('/', 'Layanan::index');
    $routes->get('create', 'Layanan::create');
    $routes->post('store', 'Layanan::store');
    $routes->get('edit/(:num)', 'Layanan::edit/$1');
    $routes->post('update/(:num)', 'Layanan::update/$1');
    $routes->post('delete/(:num)', 'Layanan::delete/$1');
});

$routes->group('laporan', ['filter' => 'role:admin'], function ($routes) {
    $routes->get('/', 'Laporan::index');
    $routes->get('export', 'Laporan::export');
});

$routes->group('pengguna', ['filter' => 'role:admin'], function ($routes) {
    $routes->get('/', 'Pengguna::index');
    $routes->get('create', 'Pengguna::create');
    $routes->post('store', 'Pengguna::store');
    $routes->get('edit/(:num)', 'Pengguna::edit/$1');
    $routes->post('update/(:num)', 'Pengguna::update/$1');
});
