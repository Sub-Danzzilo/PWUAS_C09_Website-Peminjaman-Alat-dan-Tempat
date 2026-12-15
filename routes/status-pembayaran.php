<?php

declare(strict_types=1);

use App\Controllers\Admin\RiwayatTransaksiController;
use App\Controllers\Admin\VerifikasiPembayaranController;
use App\Controllers\BerkasController;
use App\Controllers\Mahasiswa\PembayaranController;
use App\Controllers\Mahasiswa\StatusRiwayatController;
use App\Core\Router;

/** @var Router $router */

// Pemilik: Riski

// Mahasiswa: status & riwayat
$router->get('/status', [StatusRiwayatController::class, 'index'], Router::MAHASISWA);
$router->get('/status/riwayat', [StatusRiwayatController::class, 'riwayat'], Router::MAHASISWA);

// Mahasiswa: pembayaran ruangan akhir pekan ($id = id_pinjam_ruangan)
$router->get('/pembayaran/{id}', [PembayaranController::class, 'show'], Router::MAHASISWA);
$router->post('/pembayaran/{id}', [PembayaranController::class, 'store'], Router::MAHASISWA);

// Admin: verifikasi pembayaran ($id = id_pembayaran) & riwayat transaksi
$router->get('/admin/pembayaran', [VerifikasiPembayaranController::class, 'index'], Router::ADMIN);
$router->post('/admin/pembayaran/{id}/valid', [VerifikasiPembayaranController::class, 'valid'], Router::ADMIN);
$router->post('/admin/pembayaran/{id}/tidak-valid', [VerifikasiPembayaranController::class, 'tidakValid'], Router::ADMIN);
$router->get('/admin/riwayat', [RiwayatTransaksiController::class, 'index'], Router::ADMIN);

// Berkas upload (surat & bukti) hanya untuk admin / pemilik
$router->get('/berkas/{folder}/{nama}', [BerkasController::class, 'tampil'], ['auth']);
