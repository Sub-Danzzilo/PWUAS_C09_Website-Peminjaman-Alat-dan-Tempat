<?php

declare(strict_types=1);

use App\Controllers\HomeController;

/** @var \App\Core\Router $router */

$router->get('/', [HomeController::class, 'index']);

// Satu file rute per area kerja, supaya merge conflict minim.
require __DIR__ . '/akun-master.php';           // Natasya
require __DIR__ . '/peminjaman.php';            // Carissa
require __DIR__ . '/status-pembayaran.php';     // Riski
