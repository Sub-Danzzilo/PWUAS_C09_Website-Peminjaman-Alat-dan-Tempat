<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Natasya (Akun & Data Master)
 */
final class BerandaController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: ringkasan: menunggu diproses, menunggu pembayaran, alat dipinjam + aktivitas terkini
        $this->view('mahasiswa/beranda', ['title' => 'Beranda']);
    }
}
