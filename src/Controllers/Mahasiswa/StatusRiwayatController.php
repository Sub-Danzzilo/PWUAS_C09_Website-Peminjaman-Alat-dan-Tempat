<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Request;
use App\Services\RiwayatService;

/**
 * Pemilik: Riski (Status & Pembayaran)
 */
final class StatusRiwayatController extends Controller
{
    public function index(Request $request): void
    {
        $daftar = (new RiwayatService())->statusBerjalan((int) Auth::id());

        $this->view('mahasiswa/status/index', [
            'title' => 'Status & Riwayat',
            'daftar' => $daftar,
        ]);
    }

    public function riwayat(Request $request): void
    {
        $daftar = (new RiwayatService())->riwayatTertutup((int) Auth::id());

        $this->view('mahasiswa/status/riwayat', [
            'title' => 'Riwayat Transaksi',
            'daftar' => $daftar,
        ]);
    }
}
