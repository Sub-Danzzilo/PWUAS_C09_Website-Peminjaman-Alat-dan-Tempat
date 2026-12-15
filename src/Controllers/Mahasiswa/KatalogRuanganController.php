<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class KatalogRuanganController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: katalog ruangan + fasilitas + tarif + tombol Ajukan
        $this->view('mahasiswa/ruangan/index', ['title' => 'Ruangan']);
    }
}
