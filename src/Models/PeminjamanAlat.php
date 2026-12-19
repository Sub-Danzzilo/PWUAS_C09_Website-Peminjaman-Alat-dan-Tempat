<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;
use RuntimeException;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class PeminjamanAlat extends Model
{
    protected static string $table = 'peminjaman_alat';
    protected static string $primaryKey = 'id_pinjam_alat';

    /** @var string[] */
    protected static array $fillable = [
        'id_pengguna',
        'id_admin',
        'tgl_pengajuan',
        'tgl_pinjam',
        'tgl_kembali_rencana',
        'tgl_kembali_aktual',
        'keperluan',
        'status',
        'alasan_penolakan',
    ];

    /**
     * @param array<string, mixed> $data
     * @param array<int, array{id_alat: int, jumlah: int}> $detail
     */
    public function ajukan(array $data, array $detail): int
    {
        $idPengguna = (int) ($data['id_pengguna'] ?? 0);
        $tglPinjam = trim((string) ($data['tgl_pinjam'] ?? ''));
        $tglKembali = trim((string) ($data['tgl_kembali_rencana'] ?? ''));
        $keperluan = trim((string) ($data['keperluan'] ?? ''));

        if ($idPengguna <= 0 || $tglPinjam === '' || $tglKembali === '') {
            throw new RuntimeException('Data peminjaman tidak lengkap.');
        }

        if ($keperluan === '') {
            throw new RuntimeException('Keperluan peminjaman wajib diisi.');
        }

        if ($detail === []) {
            throw new RuntimeException('Pilih minimal satu alat.');
        }

        // Gabungkan detail jika alat yang sama dikirim lebih dari sekali.
        $daftarDetail = [];

        foreach ($detail as $item) {
            $idAlat = filter_var($item['id_alat'] ?? null, FILTER_VALIDATE_INT);
            $jumlah = filter_var($item['jumlah'] ?? null, FILTER_VALIDATE_INT);

            if ($idAlat === false || $idAlat <= 0 || $jumlah === false || $jumlah <= 0) {
                throw new RuntimeException('Data alat atau jumlah tidak valid.');
            }

            $daftarDetail[$idAlat] = ($daftarDetail[$idAlat] ?? 0) + $jumlah;
        }

        return Database::transaction(function (PDO $pdo) use (
            $idPengguna,
            $tglPinjam,
            $tglKembali,
            $keperluan,
            $daftarDetail
        ): int {
            // Periksa stok dan kondisi setiap alat tanpa mengurangi stok.
            $cekStok = $pdo->prepare(
                'SELECT jumlah_tersedia, kondisi
                 FROM alat
                 WHERE id_alat = ?
                 FOR UPDATE'
            );

            foreach ($daftarDetail as $idAlat => $jumlah) {
                $cekStok->execute([$idAlat]);
                $alat = $cekStok->fetch(PDO::FETCH_ASSOC);

                if ($alat === false) {
                    throw new RuntimeException('Alat tidak ditemukan.');
                }

                if ($alat['kondisi'] !== 'baik') {
                    throw new RuntimeException(
                        'Alat yang dipilih sedang tidak dalam kondisi baik.'
                    );
                }

                if ((int) $alat['jumlah_tersedia'] < $jumlah) {
                    throw new RuntimeException('Stok alat tidak mencukupi.');
                }
            }

            // Simpan pengajuan dengan status menunggu.
            $simpan = $pdo->prepare(
                'INSERT INTO peminjaman_alat
                    (id_pengguna, tgl_pinjam, tgl_kembali_rencana, keperluan, status)
                 VALUES (?, ?, ?, ?, ?)'
            );

            $simpan->execute([
                $idPengguna,
                $tglPinjam,
                $tglKembali,
                $keperluan,
                'menunggu',
            ]);

            $idPeminjaman = (int) $pdo->lastInsertId();

            // Simpan semua detail alat.
            $simpanDetail = $pdo->prepare(
                'INSERT INTO detail_peminjaman_alat
                    (id_pinjam_alat, id_alat, jumlah)
                 VALUES (?, ?, ?)'
            );

            foreach ($daftarDetail as $idAlat => $jumlah) {
                $simpanDetail->execute([
                    $idPeminjaman,
                    $idAlat,
                    $jumlah,
                ]);
            }

            return $idPeminjaman;
        });
    }

    public function ubahStatus(
        int $id,
        string $status,
        ?int $idAdmin,
        ?string $alasan = null
    ): bool {
        $alur = [
            'menunggu' => ['disetujui', 'ditolak'],
            'disetujui' => ['dipinjam'],
            'dipinjam' => ['dikembalikan'],
        ];

        $peminjaman = $this->find($id);

        if ($peminjaman === null) {
            throw new RuntimeException('Data peminjaman tidak ditemukan.');
        }

        $statusLama = (string) $peminjaman['status'];

        if (!in_array($status, $alur[$statusLama] ?? [], true)) {
            throw new RuntimeException('Perubahan status peminjaman tidak valid.');
        }

        $alasan = trim((string) $alasan);

        if ($status === 'ditolak' && $alasan === '') {
            throw new RuntimeException('Alasan penolakan wajib diisi.');
        }

        $pdo = Database::connection();

        $sql = 'UPDATE peminjaman_alat
                SET status = ?, id_admin = ?, alasan_penolakan = ?';

        if ($status === 'dikembalikan') {
            $sql .= ', tgl_kembali_aktual = CURRENT_DATE()';
        }

        $sql .= ' WHERE id_pinjam_alat = ? AND status = ?';

        $st = $pdo->prepare($sql);
        $st->execute([
            $status,
            $idAdmin,
            $status === 'ditolak' ? $alasan : null,
            $id,
            $statusLama,
        ]);

        return $st->rowCount() > 0;
    }
}
