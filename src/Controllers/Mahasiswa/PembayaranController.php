<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\FileUpload;
use App\Core\Request;
use App\Core\Validator;
use App\Models\Pembayaran;

/**
 * Pemilik: Riski (Status & Pembayaran)
 */
final class PembayaranController extends Controller
{
    public function show(Request $request, string $id): void
    {
        $pinjam = $this->peminjamanUntukPengguna($id);

        $this->view('mahasiswa/pembayaran/show', [
            'title' => 'Pembayaran Ruangan',
            'pinjam' => $pinjam,
        ]);
    }

    public function store(Request $request, string $id): void
    {
        $pinjam = $this->peminjamanUntukPengguna($id);
        $path = '/pembayaran/' . $pinjam['id_pinjam_ruangan'];

        $nominalInput = $request->input('jumlah_bayar', '');
        $nominal = is_string($nominalInput) ? trim($nominalInput) : '';

        $validator = Validator::make(
            ['jumlah_bayar' => $nominal],
            ['jumlah_bayar' => 'required|numeric|positive'],
            ['jumlah_bayar' => 'Nominal']
        );

        if ($validator->fails()) {
            $this->kembaliDenganError($validator->errors(), ['jumlah_bayar' => $nominal], $path);
        }

        $total = (float) $pinjam['total_biaya'];
        if (abs((float) $nominal - $total) >= 0.01) {
            $this->kembaliDenganError(
                ['jumlah_bayar' => ['Nominal harus sama dengan total biaya (' . rupiah($total) . ').']],
                ['jumlah_bayar' => $nominal],
                $path
            );
        }

        try {
            $relatifBaru = FileUpload::simpan(
                $request->file('bukti_pembayaran'),
                'bukti',
                ['pdf', 'jpg', 'jpeg', 'png'],
                5
            );
        } catch (\RuntimeException $e) {
            $this->kembaliDenganError(
                ['bukti_pembayaran' => [$e->getMessage()]],
                ['jumlah_bayar' => $nominal],
                $path
            );
        }

        try {
            (new Pembayaran())->simpanBukti([
                'id_pinjam_ruangan' => (int) $pinjam['id_pinjam_ruangan'],
                'jumlah_bayar' => round((float) $nominal, 2),
                'bukti_pembayaran' => $relatifBaru,
            ]);
        } catch (\RuntimeException $e) {
            FileUpload::hapus($relatifBaru);
            $this->gagal($e->getMessage(), $path);
        }

        if (!empty($pinjam['bukti_pembayaran']) && $pinjam['bukti_pembayaran'] !== $relatifBaru) {
            FileUpload::hapus((string) $pinjam['bukti_pembayaran']);
        }

        $this->sukses('Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.', '/status');
    }

    /**
     * Ambil peminjaman ruangan milik pengguna yang login.
     * Berhenti dengan 404/403 bila bukan miliknya, atau redirect bila belum/sudah bisa dibayar.
     *
     * @return array<string, mixed>
     */
    private function peminjamanUntukPengguna(string $id): array
    {
        $pinjam = (new Pembayaran())->peminjamanLengkap((int) $id);

        if ($pinjam === null) {
            $this->abort(404);
        }
        if ((int) $pinjam['id_pengguna'] !== (int) Auth::id()) {
            $this->abort(403);
        }
        if ($pinjam['status'] !== 'menunggu_pembayaran') {
            $this->gagal('Pembayaran tidak tersedia untuk status peminjaman ini.', '/status');
        }

        $verifikasi = $pinjam['status_verifikasi'] ?? null;
        if ($verifikasi !== null && $verifikasi !== 'tidak_valid') {
            $this->gagal('Bukti pembayaran sudah diunggah dan sedang menunggu verifikasi.', '/status');
        }

        return $pinjam;
    }
}
