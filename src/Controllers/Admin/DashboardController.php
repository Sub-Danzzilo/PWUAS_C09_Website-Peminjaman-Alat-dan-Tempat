<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Services\RiwayatService;

final class DashboardController extends Controller
{
    public function index(Request $request): void
    {
        $riwayat = new RiwayatService();

        $permohonanMasuk = $riwayat->semuaTransaksi(null, 'menunggu');
        $jumlahPermohonan = array_count_values(array_column($permohonanMasuk, 'jenis'));

        $ruanganMenungguPembayaran = $riwayat->semuaTransaksi('ruangan', 'menunggu_pembayaran');
        $pembayaranMenunggu = array_filter(
            $ruanganMenungguPembayaran,
            static fn (array $transaksi): bool => $transaksi['status_verifikasi'] === 'menunggu'
        );

        $this->view('admin/dashboard', [
            'title' => 'Dashboard Admin',
            'permohonanAlat' => $jumlahPermohonan['alat'] ?? 0,
            'permohonanRuangan' => $jumlahPermohonan['ruangan'] ?? 0,
            'pembayaranMenunggu' => count($pembayaranMenunggu),
        ]);
    }
}