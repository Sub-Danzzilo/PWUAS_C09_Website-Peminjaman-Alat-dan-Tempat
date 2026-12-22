<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Request;
use App\Core\Validator;
use App\Models\PeminjamanAlat;
use DateTimeImmutable;
use RuntimeException;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class PeminjamanAlatController extends Controller
{
    public function store(Request $request): void
    {
        $path = '/alat';

        $tglPinjamInput = $request->input('tgl_pinjam', '');
        $tglKembaliInput = $request->input('tgl_kembali_rencana', '');
        $keperluanInput = $request->input('keperluan', '');
        $tglPinjam = is_string($tglPinjamInput) ? trim($tglPinjamInput) : '';
        $tglKembali = is_string($tglKembaliInput) ? trim($tglKembaliInput) : '';
        $keperluan = is_string($keperluanInput) ? trim($keperluanInput) : '';
        $inputDetail = $request->input('detail', []);

        $old = [
            'tgl_pinjam' => $tglPinjam,
            'tgl_kembali_rencana' => $tglKembali,
            'keperluan' => $keperluan,
            'detail' => is_array($inputDetail) ? $inputDetail : [],
        ];

        $validator = Validator::make(
            [
                'tgl_pinjam' => $tglPinjam,
                'tgl_kembali_rencana' => $tglKembali,
                'keperluan' => $keperluan,
            ],
            [
                'tgl_pinjam' => 'required|date',
                'tgl_kembali_rencana' => 'required|date',
                'keperluan' => 'required|min:3|max:1000',
            ],
            [
                'tgl_pinjam' => 'Tanggal pinjam',
                'tgl_kembali_rencana' => 'Tanggal kembali',
                'keperluan' => 'Keperluan',
            ]
        );

        if ($validator->fails()) {
            $this->kembaliDenganError($validator->errors(), $old, $path);
        }

        $errors = [];

        $tanggalPinjam = DateTimeImmutable::createFromFormat('!Y-m-d', $tglPinjam);
        $tanggalKembali = DateTimeImmutable::createFromFormat('!Y-m-d', $tglKembali);
        $hariIni = new DateTimeImmutable('today');

        if ($tanggalPinjam === false || $tanggalKembali === false) {
            $this->kembaliDenganError(
                ['umum' => ['Format tanggal tidak valid.']],
                $old,
                $path
            );
        }

        if ($tanggalPinjam < $hariIni) {
            $errors['tgl_pinjam'][] = 'Tanggal pinjam tidak boleh sebelum hari ini.';
        }

        if ($tanggalKembali < $tanggalPinjam) {
            $errors['tgl_kembali_rencana'][] =
                'Tanggal kembali tidak boleh sebelum tanggal pinjam.';
        }

        $detail = [];

        if (!is_array($inputDetail)) {
            $errors['umum'][] = 'Data alat tidak valid.';
        } else {
            foreach ($inputDetail as $idAlat => $jumlah) {
                $idValid = filter_var($idAlat, FILTER_VALIDATE_INT);
                $jumlahValid = filter_var($jumlah, FILTER_VALIDATE_INT);

                if ($idValid === false || $idValid <= 0) {
                    $errors['umum'][] = 'ID alat tidak valid.';
                    break;
                }

                if ($jumlahValid === false || $jumlahValid < 0) {
                    $errors['umum'][] = 'Jumlah alat harus berupa angka nol atau lebih.';
                    break;
                }

                if ($jumlahValid > 0) {
                    $detail[] = [
                        'id_alat' => $idValid,
                        'jumlah' => $jumlahValid,
                    ];
                }
            }
        }

        if ($detail === []) {
            $errors['umum'][] = 'Pilih minimal satu alat dengan jumlah lebih dari nol.';
        }

        if ($errors !== []) {
            $this->kembaliDenganError($errors, $old, $path);
        }

        $idPengguna = Auth::id();

        if ($idPengguna === null) {
            $this->gagal('Sesi pengguna tidak ditemukan. Silakan login kembali.', '/login');
        }

        try {
            (new PeminjamanAlat())->ajukan(
                [
                    'id_pengguna' => $idPengguna,
                    'tgl_pinjam' => $tglPinjam,
                    'tgl_kembali_rencana' => $tglKembali,
                    'keperluan' => $keperluan,
                ],
                $detail
            );
        } catch (RuntimeException $exception) {
            $this->kembaliDenganError(
                ['umum' => [$exception->getMessage()]],
                $old,
                $path
            );
        }

        $this->sukses(
            'Pengajuan peminjaman alat berhasil dikirim dan sedang menunggu persetujuan.',
            '/status'
        );
    }
}
