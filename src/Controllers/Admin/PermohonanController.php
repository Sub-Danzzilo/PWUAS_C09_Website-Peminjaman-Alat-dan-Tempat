<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Models\PeminjamanAlat;
use App\Models\PeminjamanRuangan;
use PDO;
use RuntimeException;

final class PermohonanController extends Controller
{
    /**
     * Menampilkan seluruh permohonan yang masih menunggu.
     */
    public function index(Request $request): void
    {
        $db = Database::connection();

        $queryAlat = $db->query(
            "SELECT
                p.*,
                u.nama AS nama_peminjam,
                u.nomor_induk
             FROM peminjaman_alat p
             JOIN pengguna u ON u.id_pengguna = p.id_pengguna
             WHERE p.status = 'menunggu'
             ORDER BY p.tgl_pengajuan DESC"
        );

        $alat = $queryAlat->fetchAll(PDO::FETCH_ASSOC);

        $queryRuangan = $db->query(
            "SELECT
                p.*,
                u.nama AS nama_peminjam,
                u.nomor_induk,
                r.nama_ruangan
             FROM peminjaman_ruangan p
             JOIN pengguna u ON u.id_pengguna = p.id_pengguna
             JOIN ruangan r ON r.id_ruangan = p.id_ruangan
             WHERE p.status = 'menunggu'
             ORDER BY p.tgl_pengajuan DESC"
        );

        $ruangan = $queryRuangan->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/permohonan/index', [
            'title' => 'Permohonan Peminjaman',
            'alat' => $alat,
            'ruangan' => $ruangan,
        ]);
    }

    /**
     * Menampilkan detail permohonan.
     */
    public function show(
        Request $request,
        string $jenis,
        string $id
    ): void {
        if (!in_array($jenis, ['alat', 'ruangan'], true)) {
            $this->abort(404);
        }

        if (!ctype_digit($id) || (int) $id < 1) {
            $this->abort(404);
        }

        $db = Database::connection();
        $idPermohonan = (int) $id;

        if ($jenis === 'alat') {
            $query = $db->prepare(
                'SELECT
                    p.*,
                    u.nama AS nama_peminjam,
                    u.nomor_induk,
                    u.email,
                    u.no_telepon
                 FROM peminjaman_alat p
                 JOIN pengguna u ON u.id_pengguna = p.id_pengguna
                 WHERE p.id_pinjam_alat = :id'
            );

            $query->execute(['id' => $idPermohonan]);
            $permohonan = $query->fetch(PDO::FETCH_ASSOC);

            if (!$permohonan) {
                $this->abort(404);
            }

            $queryDetail = $db->prepare(
                'SELECT
                    d.jumlah,
                    a.nama_alat
                 FROM detail_peminjaman_alat d
                 JOIN alat a ON a.id_alat = d.id_alat
                 WHERE d.id_pinjam_alat = :id'
            );

            $queryDetail->execute(['id' => $idPermohonan]);
            $detail = $queryDetail->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $query = $db->prepare(
                'SELECT
                    p.*,
                    u.nama AS nama_peminjam,
                    u.nomor_induk,
                    u.email,
                    u.no_telepon,
                    r.nama_ruangan,
                    r.kapasitas,
                    r.tarif_akhir_pekan
                 FROM peminjaman_ruangan p
                 JOIN pengguna u ON u.id_pengguna = p.id_pengguna
                 JOIN ruangan r ON r.id_ruangan = p.id_ruangan
                 WHERE p.id_pinjam_ruangan = :id'
            );

            $query->execute(['id' => $idPermohonan]);
            $permohonan = $query->fetch(PDO::FETCH_ASSOC);

            if (!$permohonan) {
                $this->abort(404);
            }

            $detail = [];
        }

        $this->view('admin/permohonan/show', [
            'title' => 'Detail Permohonan',
            'jenis' => $jenis,
            'permohonan' => $permohonan,
            'detail' => $detail,
        ]);
    }

    /**
     * Menyetujui permohonan.
     */
    public function setujui(
        Request $request,
        string $jenis,
        string $id
    ): void {
        if (!in_array($jenis, ['alat', 'ruangan'], true)) {
            $this->abort(404);
        }

        if (!ctype_digit($id) || (int) $id < 1) {
            $this->abort(404);
        }

        try {
            if ($jenis === 'alat') {
                (new PeminjamanAlat())->ubahStatus(
                    (int) $id,
                    'disetujui',
                    Auth::id()
                );
            } else {
                (new PeminjamanRuangan())->ubahStatus(
                    (int) $id,
                    'disetujui',
                    Auth::id()
                );
            }
        } catch (RuntimeException $e) {
            $this->gagal(
                'Permohonan tidak dapat disetujui. Periksa kembali status atau jadwal peminjaman.',
                '/admin/permohonan/' . $jenis . '/' . $id
            );
        }

        $this->sukses(
            'Permohonan berhasil disetujui.',
            '/admin/permohonan'
        );
    }

    /**
     * Menolak permohonan.
     */
    public function tolak(
        Request $request,
        string $jenis,
        string $id
    ): void {
        if (!in_array($jenis, ['alat', 'ruangan'], true)) {
            $this->abort(404);
        }

        if (!ctype_digit($id) || (int) $id < 1) {
            $this->abort(404);
        }

        $alasan = trim((string) $request->input('alasan_penolakan', ''));

        if ($alasan === '') {
            $this->gagal(
                'Alasan penolakan wajib diisi.',
                '/admin/permohonan/' . $jenis . '/' . $id
            );
        }

        try {
            if ($jenis === 'alat') {
                (new PeminjamanAlat())->ubahStatus(
                    (int) $id,
                    'ditolak',
                    Auth::id(),
                    $alasan
                );
            } else {
                (new PeminjamanRuangan())->ubahStatus(
                    (int) $id,
                    'ditolak',
                    Auth::id(),
                    $alasan
                );
            }
        } catch (RuntimeException $e) {
            $this->gagal(
                'Permohonan tidak dapat ditolak. Periksa kembali status permohonan.',
                '/admin/permohonan/' . $jenis . '/' . $id
            );
        }

        $this->sukses(
            'Permohonan berhasil ditolak.',
            '/admin/permohonan'
        );
    }
}
