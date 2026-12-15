<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class KatalogAlatController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: katalog alat + stok + tombol Pinjam (modal form)
        $this->view('mahasiswa/alat/index', ['title' => 'Alat']);
    }
}
