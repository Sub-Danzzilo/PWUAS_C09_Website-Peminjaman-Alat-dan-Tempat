<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Natasya (Akun & Data Master)
 */
final class DashboardController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: ringkasan permohonan masuk & pembayaran menunggu verifikasi
        $this->view('admin/dashboard', ['title' => 'Dashboard Admin']);
    }
}
