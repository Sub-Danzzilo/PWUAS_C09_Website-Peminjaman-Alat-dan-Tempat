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
        $jenisInput = $request->input('jenis', '');
        $statusInput = $request->input('status', '');
        $jenis = is_string($jenisInput) ? $jenisInput : '';
        $status = is_string($statusInput) ? $statusInput : '';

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
