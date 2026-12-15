<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class PeminjamanRuanganController extends Controller
{
    public function store(Request $request): void
    {
        // TODO: validasi form + upload surat PDF (FileUpload, folder surat) + JadwalService + BiayaService -> PeminjamanRuangan::ajukan
        $this->belumTersedia();
    }
}
