<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;

/**
 * Pemilik: Natasya (Akun & Data Master)
 */
final class DataAlatController extends Controller
{
    public function index(Request $request): void
    {
        // TODO: daftar alat
        $this->view('admin/alat/index', ['title' => 'Data Alat']);
    }

    public function create(Request $request): void
    {
        // TODO: form tambah alat
        $this->view('admin/alat/form', ['title' => 'Tambah Alat']);
    }

    public function store(Request $request): void
    {
        // TODO: validasi + Alat::create
        $this->belumTersedia();
    }

    public function edit(Request $request, string $id): void
    {
        // TODO: form ubah alat
        $this->view('admin/alat/form', ['title' => 'Ubah Alat']);
    }

    public function update(Request $request, string $id): void
    {
        // TODO: validasi + Alat::update
        $this->belumTersedia();
    }

    public function hapus(Request $request, string $id): void
    {
        // TODO: Alat::delete (cek tidak sedang dipinjam)
        $this->belumTersedia();
    }
}
