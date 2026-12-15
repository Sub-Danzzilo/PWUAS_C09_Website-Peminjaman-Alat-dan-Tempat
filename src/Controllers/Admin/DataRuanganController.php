<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Natasya (Akun & Data Master)
 */
final class DataRuanganController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: daftar ruangan + fasilitas
        $this->view('admin/ruangan/index', ['title' => 'Data Ruangan']);
    }

    public function create(Request $request): void
    {
        // TODO: form tambah ruangan
        $this->view('admin/ruangan/form', ['title' => 'Tambah Ruangan']);
    }

    public function store(Request $request): void
    {
        // TODO: validasi + Ruangan::create
        $this->belumTersedia();
    }

    public function edit(Request $request, string $id): void
    {
        // TODO: form ubah ruangan (kapasitas, tarif akhir pekan, status)
        $this->view('admin/ruangan/form', ['title' => 'Ubah Ruangan']);
    }

    public function update(Request $request, string $id): void
    {
        // TODO: validasi + Ruangan::update
        $this->belumTersedia();
    }

    public function hapus(Request $request, string $id): void
    {
        // TODO: Ruangan::delete
        $this->belumTersedia();
    }

    public function tambahFasilitas(Request $request, string $id): void
    {
        // TODO: FasilitasRuangan::create untuk ruangan $id
        $this->belumTersedia();
    }

    public function hapusFasilitas(Request $request, string $id): void
    {
        // TODO: FasilitasRuangan::delete
        $this->belumTersedia();
    }
}
