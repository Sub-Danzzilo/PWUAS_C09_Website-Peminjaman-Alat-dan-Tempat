<?php

declare(strict_types=1);

use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\DataAlatController;
use App\Controllers\Admin\DataRuanganController;
use App\Controllers\AuthController;
use App\Controllers\Mahasiswa\BerandaController;
use App\Core\Router;

/** @var Router $router */

// Pemilik: Natasya

// Akun
$router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
$router->post('/login', [AuthController::class, 'login'], ['guest']);
$router->get('/register', [AuthController::class, 'showRegister'], ['guest']);
$router->post('/register', [AuthController::class, 'register'], ['guest']);
$router->post('/logout', [AuthController::class, 'logout'], ['auth']);

// Mahasiswa
$router->get('/beranda', [BerandaController::class, 'index'], Router::MAHASISWA);

// Admin: dashboard
$router->get('/admin', [DashboardController::class, 'index'], Router::ADMIN);

// Admin: data alat
$router->get('/admin/alat', [DataAlatController::class, 'index'], Router::ADMIN);
$router->get('/admin/alat/tambah', [DataAlatController::class, 'create'], Router::ADMIN);
$router->post('/admin/alat', [DataAlatController::class, 'store'], Router::ADMIN);
$router->get('/admin/alat/{id}/ubah', [DataAlatController::class, 'edit'], Router::ADMIN);
$router->post('/admin/alat/{id}/ubah', [DataAlatController::class, 'update'], Router::ADMIN);
$router->post('/admin/alat/{id}/hapus', [DataAlatController::class, 'hapus'], Router::ADMIN);

// Admin: data ruangan + fasilitas
$router->get('/admin/ruangan', [DataRuanganController::class, 'index'], Router::ADMIN);
$router->get('/admin/ruangan/tambah', [DataRuanganController::class, 'create'], Router::ADMIN);
$router->post('/admin/ruangan', [DataRuanganController::class, 'store'], Router::ADMIN);
$router->get('/admin/ruangan/{id}/ubah', [DataRuanganController::class, 'edit'], Router::ADMIN);
$router->post('/admin/ruangan/{id}/ubah', [DataRuanganController::class, 'update'], Router::ADMIN);
$router->post('/admin/ruangan/{id}/hapus', [DataRuanganController::class, 'hapus'], Router::ADMIN);
$router->post('/admin/ruangan/{id}/fasilitas', [DataRuanganController::class, 'tambahFasilitas'], Router::ADMIN);
$router->post('/admin/fasilitas/{id}/hapus', [DataRuanganController::class, 'hapusFasilitas'], Router::ADMIN);
