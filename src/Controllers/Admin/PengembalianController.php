<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Models\Alat;
use App\Models\PeminjamanRuangan;
use PDO;
use RuntimeException;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class PengembalianController extends Controller
{
    /**
     * Menampilkan daftar alat dan ruangan yang perlu ditangani admin.
     */
    public function index(Request $request): void
    {
        $db = Database::connection();

        $queryAlat = $db->query(
            "SELECT
                p.id_pinjam_alat,
                p.tgl_pinjam,
                p.tgl_kembali_rencana,
                p.tgl_kembali_aktual,
                p.status,
                u.nama AS nama_peminjam,
                u.nomor_induk,
                GROUP_CONCAT(
                    CONCAT(a.nama_alat, ' (', d.jumlah, ')')
                    ORDER BY a.nama_alat
                    SEPARATOR ', '
                ) AS daftar_alat
             FROM peminjaman_alat p
             JOIN pengguna u ON u.id_pengguna = p.id_pengguna
             JOIN detail_peminjaman_alat d
                ON d.id_pinjam_alat = p.id_pinjam_alat
             JOIN alat a ON a.id_alat = d.id_alat
             WHERE p.status IN ('disetujui', 'dipinjam')
             GROUP BY
                p.id_pinjam_alat,
                p.tgl_pinjam,
                p.tgl_kembali_rencana,
                p.tgl_kembali_aktual,
                p.status,
                u.nama,
                u.nomor_induk
             ORDER BY p.tgl_pinjam ASC"
        );

        $alat = $queryAlat->fetchAll(PDO::FETCH_ASSOC);

        $queryRuangan = $db->query(
            "SELECT
                p.id_pinjam_ruangan,
                p.tgl_pinjam,
                p.jam_mulai,
                p.jam_selesai,
                p.total_biaya,
                p.status,
                u.nama AS nama_peminjam,
                u.nomor_induk,
                r.nama_ruangan
             FROM peminjaman_ruangan p
             JOIN pengguna u ON u.id_pengguna = p.id_pengguna
             JOIN ruangan r ON r.id_ruangan = p.id_ruangan
             WHERE p.status IN ('disetujui', 'lunas')
             ORDER BY p.tgl_pinjam ASC, p.jam_mulai ASC"
        );

        $ruangan = $queryRuangan->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/pengembalian/index', [
            'title' => 'Penyerahan dan Pengembalian',
            'alat' => $alat,
            'ruangan' => $ruangan,
        ]);
    }

    /**
     * Menyerahkan alat kepada mahasiswa.
     * Status disetujui menjadi dipinjam dan stok dikurangi.
     */
    public function serahkan(Request $request, string $id): void
    {
        if (!ctype_digit($id) || (int) $id < 1) {
            $this->abort(404);
        }

        try {
            Database::transaction(function (PDO $db) use ($id): void {
                $query = $db->prepare(
                    'SELECT status
                     FROM peminjaman_alat
                     WHERE id_pinjam_alat = ?
                     FOR UPDATE'
                );

                $query->execute([(int) $id]);
                $peminjaman = $query->fetch(PDO::FETCH_ASSOC);

                if (!$peminjaman) {
                    throw new RuntimeException(
                        'Peminjaman alat tidak ditemukan.'
                    );
                }

                if ($peminjaman['status'] !== 'disetujui') {
                    throw new RuntimeException(
                        'Hanya peminjaman yang disetujui yang dapat diserahkan.'
                    );
                }

                $queryDetail = $db->prepare(
                    'SELECT id_alat, jumlah
                     FROM detail_peminjaman_alat
                     WHERE id_pinjam_alat = ?'
                );

                $queryDetail->execute([(int) $id]);
                $detail = $queryDetail->fetchAll(PDO::FETCH_ASSOC);

                if ($detail === []) {
                    throw new RuntimeException(
                        'Detail alat pada peminjaman tidak ditemukan.'
                    );
                }

                $modelAlat = new Alat();

                foreach ($detail as $item) {
                    $berhasil = $modelAlat->kurangiStok(
                        (int) $item['id_alat'],
                        (int) $item['jumlah']
                    );

                    if (!$berhasil) {
                        throw new RuntimeException(
                            'Stok salah satu alat tidak mencukupi. Penyerahan dibatalkan.'
                        );
                    }
                }

                $update = $db->prepare(
                    "UPDATE peminjaman_alat
                     SET status = 'dipinjam',
                         id_admin = ?
                     WHERE id_pinjam_alat = ?
                       AND status = 'disetujui'"
                );

                $update->execute([Auth::id(), (int) $id]);

                if ($update->rowCount() !== 1) {
                    throw new RuntimeException(
                        'Status peminjaman gagal diperbarui.'
                    );
                }
            });
        } catch (RuntimeException $exception) {
            $this->gagal(
                $exception->getMessage(),
                '/admin/pengembalian'
            );
        }

        $this->sukses(
            'Alat berhasil diserahkan kepada mahasiswa. Stok telah diperbarui.',
            '/admin/pengembalian'
        );
    }

    /**
     * Menerima pengembalian alat dari mahasiswa.
     * Status dipinjam menjadi dikembalikan dan stok ditambahkan.
     */
    public function kembalikan(Request $request, string $id): void
    {
        if (!ctype_digit($id) || (int) $id < 1) {
            $this->abort(404);
        }

        try {
            Database::transaction(function (PDO $db) use ($id): void {
                $query = $db->prepare(
                    'SELECT status
                     FROM peminjaman_alat
                     WHERE id_pinjam_alat = ?
                     FOR UPDATE'
                );

                $query->execute([(int) $id]);
                $peminjaman = $query->fetch(PDO::FETCH_ASSOC);

                if (!$peminjaman) {
                    throw new RuntimeException(
                        'Peminjaman alat tidak ditemukan.'
                    );
                }

                if ($peminjaman['status'] !== 'dipinjam') {
                    throw new RuntimeException(
                        'Hanya alat yang sedang dipinjam yang dapat dikembalikan.'
                    );
                }

                $queryDetail = $db->prepare(
                    'SELECT id_alat, jumlah
                     FROM detail_peminjaman_alat
                     WHERE id_pinjam_alat = ?'
                );

                $queryDetail->execute([(int) $id]);
                $detail = $queryDetail->fetchAll(PDO::FETCH_ASSOC);

                if ($detail === []) {
                    throw new RuntimeException(
                        'Detail alat pada peminjaman tidak ditemukan.'
                    );
                }

                $modelAlat = new Alat();

                foreach ($detail as $item) {
                    $modelAlat->tambahStok(
                        (int) $item['id_alat'],
                        (int) $item['jumlah']
                    );
                }

                $update = $db->prepare(
                    "UPDATE peminjaman_alat
                     SET status = 'dikembalikan',
                         tgl_kembali_aktual = CURRENT_DATE(),
                         id_admin = ?
                     WHERE id_pinjam_alat = ?
                       AND status = 'dipinjam'"
                );

                $update->execute([Auth::id(), (int) $id]);

                if ($update->rowCount() !== 1) {
                    throw new RuntimeException(
                        'Status pengembalian gagal diperbarui.'
                    );
                }
            });
        } catch (RuntimeException $exception) {
            $this->gagal(
                $exception->getMessage(),
                '/admin/pengembalian'
            );
        }

        $this->sukses(
            'Alat berhasil dikembalikan. Stok dan tanggal pengembalian telah diperbarui.',
            '/admin/pengembalian'
        );
    }

    /**
     * Menyelesaikan peminjaman ruangan.
     */
    public function selesaikanRuangan(
        Request $request,
        string $id
    ): void {
        if (!ctype_digit($id) || (int) $id < 1) {
            $this->abort(404);
        }

        try {
            (new PeminjamanRuangan())->ubahStatus(
                (int) $id,
                'selesai',
                Auth::id()
            );
        } catch (RuntimeException $exception) {
            $this->gagal(
                $exception->getMessage(),
                '/admin/pengembalian'
            );
        }

        $this->sukses(
            'Peminjaman ruangan berhasil diselesaikan.',
            '/admin/pengembalian'
        );
    }
}
