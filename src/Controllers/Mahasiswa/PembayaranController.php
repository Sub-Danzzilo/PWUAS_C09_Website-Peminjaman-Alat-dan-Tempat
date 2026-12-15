<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Riski (Status & Pembayaran)
 */
final class PembayaranController extends Controller
{
    public function show(Request $request, string $id): void
    {
        // TODO: rincian biaya + form unggah bukti (hanya milik sendiri, status menunggu_pembayaran / bukti tidak_valid)
        $this->view('mahasiswa/pembayaran/show', ['title' => 'Pembayaran Ruangan']);
    }

    public function store(Request $request, string $id): void
    {
        // TODO: validasi nominal = total_biaya, FileUpload (folder bukti: pdf/jpg/png), Pembayaran::simpanBukti
        $this->belumTersedia();
    }
}
