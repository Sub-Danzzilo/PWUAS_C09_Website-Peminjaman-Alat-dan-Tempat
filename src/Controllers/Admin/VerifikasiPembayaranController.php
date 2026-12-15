<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Riski (Status & Pembayaran)
 */
final class VerifikasiPembayaranController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: daftar bukti menunggu verifikasi
        $this->view('admin/pembayaran/index', ['title' => 'Verifikasi Pembayaran']);
    }

    public function valid(Request $request, string $id): void
    {
        // TODO: Pembayaran::verifikasi(valid) -> peminjaman jadi lunas
        $this->belumTersedia();
    }

    public function tidakValid(Request $request, string $id): void
    {
        // TODO: Pembayaran::verifikasi(tidak valid) + alasan -> mahasiswa bisa unggah ulang
        $this->belumTersedia();
    }
}
