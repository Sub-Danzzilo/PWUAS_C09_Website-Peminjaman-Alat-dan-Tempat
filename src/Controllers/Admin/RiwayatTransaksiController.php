<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Riski (Status & Pembayaran)
 */
final class RiwayatTransaksiController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: RiwayatService::semuaTransaksi
        $this->view('admin/riwayat/index', ['title' => 'Riwayat Transaksi']);
    }
}
