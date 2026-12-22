<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Request;
use App\Core\Validator;
use App\Models\Pembayaran;

/**
 * Pemilik: Riski (Status & Pembayaran)
 */
final class VerifikasiPembayaranController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('admin/pembayaran/index', [
            'title' => 'Verifikasi Pembayaran',
            'daftar' => (new Pembayaran())->daftarUntukAdmin(),
        ]);
    }

    public function valid(Request $request, string $id): void
    {
        $this->prosesVerifikasi((int) $id, true, null);
    }

    public function tidakValid(Request $request, string $id): void
    {
        $alasanInput = $request->input('alasan_tidak_valid', '');
        $alasan = is_string($alasanInput) ? trim($alasanInput) : '';

        $validator = Validator::make(
            ['alasan_tidak_valid' => $alasan],
            ['alasan_tidak_valid' => 'required|max:500'],
            ['alasan_tidak_valid' => 'Alasan tidak valid']
        );

        if ($validator->fails()) {
            $errors = $validator->errors();
            $this->gagal($errors['alasan_tidak_valid'][0] ?? 'Alasan tidak valid wajib diisi.', '/admin/pembayaran');
        }

        $this->prosesVerifikasi((int) $id, false, $alasan);
    }

    private function prosesVerifikasi(int $idPembayaran, bool $valid, ?string $alasan): never
    {
        $model = new Pembayaran();

        if ($model->find($idPembayaran) === null) {
            $this->abort(404);
        }

        try {
            $berhasil = $model->verifikasi($idPembayaran, $valid, (int) Auth::id(), $alasan);
        } catch (\RuntimeException | \InvalidArgumentException $e) {
            $this->gagal($e->getMessage(), '/admin/pembayaran');
        }

        if (!$berhasil) {
            $this->gagal('Pembayaran tidak ditemukan.', '/admin/pembayaran');
        }

        $pesan = $valid
            ? 'Pembayaran valid. Status peminjaman menjadi lunas.'
            : 'Pembayaran ditandai tidak valid. Mahasiswa dapat mengunggah ulang bukti.';

        $this->sukses($pesan, '/admin/pembayaran');
    }
}
