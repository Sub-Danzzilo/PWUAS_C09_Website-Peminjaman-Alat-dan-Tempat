<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\FileUpload;
use App\Core\Request;
use App\Core\Validator;
use App\Models\PeminjamanRuangan;
use App\Models\Ruangan;
use App\Services\BiayaService;
use App\Services\JadwalService;

final class PeminjamanRuanganController extends Controller
{
    public function store(Request $request): void
    {
        $idPengguna = Auth::id();

        if ($idPengguna === null) {
            $this->abort(403);
        }

        $data = [
            'id_ruangan' => $this->inputTeks($request, 'id_ruangan'),
            'tgl_pinjam' => $this->inputTeks($request, 'tgl_pinjam'),
            'jam_mulai' => $this->inputTeks($request, 'jam_mulai'),
            'jam_selesai' => $this->inputTeks($request, 'jam_selesai'),
            'keperluan' => $this->inputTeks($request, 'keperluan'),
        ];

        $old = $data;

        $validator = Validator::make(
            $data,
            [
                'id_ruangan' => 'required|integer|positive',
                'tgl_pinjam' => 'required|date',
                'jam_mulai' => 'required|time',
                'jam_selesai' => 'required|time',
                'keperluan' => 'required|min:5|max:2000',
            ],
            [
                'id_ruangan' => 'Ruangan',
                'tgl_pinjam' => 'Tanggal peminjaman',
                'jam_mulai' => 'Jam mulai',
                'jam_selesai' => 'Jam selesai',
                'keperluan' => 'Keperluan',
            ]
        );

        if ($validator->fails()) {
            $this->kembaliDenganError($validator->errors(), $old, '/ruangan');
        }

        if ($data['tgl_pinjam'] < date('Y-m-d')) {
            $this->kembaliDenganError(
                ['tgl_pinjam' => ['Tanggal peminjaman tidak boleh sudah lewat.']],
                $old,
                '/ruangan'
            );
        }

        if ($data['tgl_pinjam'] === date('Y-m-d') && $data['jam_mulai'] <= date('H:i')) {
            $this->kembaliDenganError(
                ['jam_mulai' => ['Jam mulai sudah lewat untuk tanggal hari ini.']],
                $old,
                '/ruangan'
            );
        }

        if ($data['jam_selesai'] <= $data['jam_mulai']) {
            $this->kembaliDenganError(
                ['jam_selesai' => ['Jam selesai harus setelah jam mulai.']],
                $old,
                '/ruangan'
            );
        }

        $idRuangan = (int) $data['id_ruangan'];
        $ruangan = (new Ruangan())->find($idRuangan);

        if ($ruangan === null || $ruangan['status'] !== 'tersedia') {
            $this->gagal('Ruangan tidak ditemukan atau sedang tidak tersedia.', '/ruangan');
        }

        if (
            JadwalService::adaBentrok(
                $idRuangan,
                (string) $data['tgl_pinjam'],
                (string) $data['jam_mulai'],
                (string) $data['jam_selesai']
            )
        ) {
            $this->kembaliDenganError(
                ['tgl_pinjam' => ['Jadwal ruangan tersebut sudah terisi pada jam yang dipilih.']],
                $old,
                '/ruangan'
            );
        }

        $fileSurat = null;

        try {
            $fileSurat = FileUpload::simpan(
                $request->file('file_surat'),
                'surat',
                ['pdf'],
                5
            );

            $jenisHari = BiayaService::jenisHari((string) $data['tgl_pinjam']);
            $biaya = BiayaService::hitungBiaya(
                $jenisHari,
                (float) $ruangan['tarif_akhir_pekan']
            );

            $idPengajuan = (new PeminjamanRuangan())->ajukan([
                'id_pengguna' => $idPengguna,
                'id_ruangan' => $idRuangan,
                'tgl_pinjam' => $data['tgl_pinjam'],
                'jam_mulai' => $data['jam_mulai'],
                'jam_selesai' => $data['jam_selesai'],
                'keperluan' => $data['keperluan'],
                'file_surat' => $fileSurat,
                'jenis_hari' => $jenisHari,
                'total_biaya' => $biaya,
            ]);

            $this->sukses(
                'Pengajuan peminjaman ruangan berhasil dikirim. Nomor pengajuan: ' . $idPengajuan,
                '/ruangan'
            );
        } catch (\RuntimeException $e) {
            FileUpload::hapus($fileSurat);

            $this->kembaliDenganError(
                ['pengajuan' => [$e->getMessage()]],
                $old,
                '/ruangan'
            );
        } catch (\Throwable $e) {
            FileUpload::hapus($fileSurat);

            $this->gagal(
                'Pengajuan gagal disimpan. Silakan coba kembali.',
                '/ruangan'
            );
        }
    }

    private function inputTeks(Request $request, string $kolom): string
    {
        $nilai = $request->input($kolom, '');

        return is_string($nilai) ? trim($nilai) : '';
    }
}
