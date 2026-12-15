<?php

declare(strict_types=1);

use App\Controllers\Admin\PengembalianController;
use App\Controllers\Admin\PermohonanController;
use App\Controllers\Mahasiswa\KatalogAlatController;
use App\Controllers\Mahasiswa\KatalogRuanganController;
use App\Controllers\Mahasiswa\PeminjamanAlatController;
use App\Controllers\Mahasiswa\PeminjamanRuanganController;
use App\Core\Router;

/** @var Router $router */

// Pemilik: Carissa

// Mahasiswa: alat
$router->get('/alat', [KatalogAlatController::class, 'index'], Router::MAHASISWA);
$router->post('/alat/pinjam', [PeminjamanAlatController::class, 'store'], Router::MAHASISWA);

// Mahasiswa: ruangan
$router->get('/ruangan', [KatalogRuanganController::class, 'index'], Router::MAHASISWA);
$router->post('/ruangan/ajukan', [PeminjamanRuanganController::class, 'store'], Router::MAHASISWA);

// Admin: permohonan ($jenis = alat | ruangan)
$router->get('/admin/permohonan', [PermohonanController::class, 'index'], Router::ADMIN);
$router->get('/admin/permohonan/{jenis}/{id}', [PermohonanController::class, 'show'], Router::ADMIN);
$router->post('/admin/permohonan/{jenis}/{id}/setujui', [PermohonanController::class, 'setujui'], Router::ADMIN);
$router->post('/admin/permohonan/{jenis}/{id}/tolak', [PermohonanController::class, 'tolak'], Router::ADMIN);

// Admin: penyerahan & pengembalian alat, penyelesaian ruangan
$router->get('/admin/pengembalian', [PengembalianController::class, 'index'], Router::ADMIN);
$router->post('/admin/pengembalian/{id}/serahkan', [PengembalianController::class, 'serahkan'], Router::ADMIN);
$router->post('/admin/pengembalian/{id}/kembalikan', [PengembalianController::class, 'kembalikan'], Router::ADMIN);
$router->post('/admin/ruangan-selesai/{id}', [PengembalianController::class, 'selesaikanRuangan'], Router::ADMIN);
