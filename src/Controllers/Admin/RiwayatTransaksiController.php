<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Services\RiwayatService;

/**
 * Pemilik: Riski (Status & Pembayaran)
 */
final class RiwayatTransaksiController extends Controller
{
    private const STATUS_VALID = [
        'menunggu',
        'disetujui',
        'ditolak',
        'dipinjam',
        'dikembalikan',
        'menunggu_pembayaran',
        'lunas',
        'selesai',
    ];

    public function index(Request $request): void
    {
        $jenis = (string) $request->input('jenis', '');
        $status = (string) $request->input('status', '');

        $jenis = in_array($jenis, ['alat', 'ruangan'], true) ? $jenis : null;
        $status = in_array($status, self::STATUS_VALID, true) ? $status : null;

        $this->view('admin/riwayat/index', [
            'title' => 'Riwayat Transaksi',
            'daftar' => (new RiwayatService())->semuaTransaksi($jenis, $status),
            'filterJenis' => $jenis,
            'filterStatus' => $status,
        ]);
    }
}
