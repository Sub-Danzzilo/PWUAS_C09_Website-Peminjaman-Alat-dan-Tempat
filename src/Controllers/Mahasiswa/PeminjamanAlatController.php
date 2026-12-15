<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class PeminjamanAlatController extends Controller
{
    public function store(Request $request): void
    {
        // TODO: validasi (alat, jumlah <= stok, tgl pinjam, tgl kembali, keperluan) -> PeminjamanAlat::ajukan, status menunggu
        $this->belumTersedia();
    }
}
