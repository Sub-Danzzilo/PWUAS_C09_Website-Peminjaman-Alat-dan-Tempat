<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class PengembalianController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: daftar alat disetujui/dipinjam + ruangan yang perlu diselesaikan
        $this->view('admin/pengembalian/index', ['title' => 'Pengembalian']);
    }

    public function serahkan(Request $request, string $id): void
    {
        // TODO: alat: disetujui -> dipinjam. Transaksi: Alat::kurangiStok per detail; jika ada yang gagal (stok kurang), rollback + pesan, status tetap disetujui
        $this->belumTersedia();
    }

    public function kembalikan(Request $request, string $id): void
    {
        // TODO: alat: dipinjam -> dikembalikan, isi tgl_kembali_aktual, Alat::tambahStok
        $this->belumTersedia();
    }

    public function selesaikanRuangan(Request $request, string $id): void
    {
        // TODO: ruangan: disetujui/lunas -> selesai
        $this->belumTersedia();
    }
}
