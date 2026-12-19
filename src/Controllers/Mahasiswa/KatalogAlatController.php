<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Request;
use App\Models\Alat;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class KatalogAlatController extends Controller
{
    public function index(Request $request): void
    {
        $alat = (new Alat())->all();

        $this->view('mahasiswa/alat/index', [
            'title' => 'Katalog Alat',
            'daftarAlat' => $alat,
        ]);
    }
}
