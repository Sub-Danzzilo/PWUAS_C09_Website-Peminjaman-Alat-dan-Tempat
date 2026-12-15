<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class PermohonanController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: daftar permohonan menunggu (alat & ruangan)
        $this->view('admin/permohonan/index', ['title' => 'Permohonan']);
    }

    public function show(Request $request, string $jenis, string $id): void
    {
        // TODO: detail + tautan surat peminjaman
        $this->view('admin/permohonan/show', ['title' => 'Detail Permohonan']);
    }

    public function setujui(Request $request, string $jenis, string $id): void
    {
        // TODO: alat -> disetujui (stok tidak berubah); ruangan: cek ulang JadwalService::adaBentrok lalu hari kerja -> disetujui, akhir pekan -> menunggu_pembayaran
        $this->belumTersedia();
    }

    public function tolak(Request $request, string $jenis, string $id): void
    {
        // TODO: wajib isi alasan penolakan
        $this->belumTersedia();
    }
}
