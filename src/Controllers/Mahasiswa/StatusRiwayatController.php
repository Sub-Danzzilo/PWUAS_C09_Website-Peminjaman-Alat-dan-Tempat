<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Riski (Status & Pembayaran)
 */
final class StatusRiwayatController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: tab Status Berjalan (RiwayatService::statusBerjalan)
        $this->view('mahasiswa/status/index', ['title' => 'Status & Riwayat']);
    }

    public function riwayat(Request $request): void
    {
        // TODO: tab Riwayat Transaksi (RiwayatService::riwayatTertutup)
        $this->view('mahasiswa/status/riwayat', ['title' => 'Riwayat Transaksi']);
    }
}
