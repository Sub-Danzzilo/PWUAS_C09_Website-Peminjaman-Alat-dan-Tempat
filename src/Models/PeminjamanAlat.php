<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;
use RuntimeException;

final class PeminjamanAlat extends Model
{
    protected static string $table = 'peminjaman_alat';

    protected static string $primaryKey = 'id_pinjam_alat';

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
     * Mengajukan peminjaman alat beserta detail alat.
     */
    public function ajukan(array $data, array $detail): int
    {
        if ($detail === []) {
            throw new RuntimeException('Pilih minimal satu alat.');
        }

        return Database::transaction(function (PDO $db) use (
            $data,
            $detail
        ): int {
            $queryAlat = $db->prepare(
                'SELECT id_alat, jumlah_tersedia, kondisi
                 FROM alat
                 WHERE id_alat = :id
                 FOR UPDATE'
            );

            foreach ($detail as $item) {
                $idAlat = (int) ($item['id_alat'] ?? 0);
                $jumlah = (int) ($item['jumlah'] ?? 0);

                if ($idAlat <= 0 || $jumlah <= 0) {
                    throw new RuntimeException(
                        'Data alat atau jumlah tidak valid.'
                    );
                }

                $queryAlat->execute(['id' => $idAlat]);
                $alat = $queryAlat->fetch(PDO::FETCH_ASSOC);

                if (!$alat) {
                    throw new RuntimeException(
                        'Alat yang dipilih tidak ditemukan.'
                    );
                }

                if ($alat['kondisi'] !== 'baik') {
                    throw new RuntimeException(
                        'Alat tidak dapat dipinjam karena kondisinya bukan baik.'
                    );
                }

                if ((int) $alat['jumlah_tersedia'] < $jumlah) {
                    throw new RuntimeException(
                        'Stok alat tidak mencukupi untuk jumlah yang diminta.'
                    );
                }
            }

            $insertPeminjaman = $db->prepare(
                "INSERT INTO peminjaman_alat (
                    id_pengguna,
                    tgl_pengajuan,
                    tgl_pinjam,
                    tgl_kembali_rencana,
                    keperluan,
                    status
                ) VALUES (
                    :id_pengguna,
                    CURRENT_DATE(),
                    :tgl_pinjam,
                    :tgl_kembali_rencana,
                    :keperluan,
                    'menunggu'
                )"
            );

            $insertPeminjaman->execute([
                'id_pengguna' => (int) $data['id_pengguna'],
                'tgl_pinjam' => $data['tgl_pinjam'],
                'tgl_kembali_rencana' => $data['tgl_kembali_rencana'],
                'keperluan' => trim((string) $data['keperluan']),
            ]);

            $idPeminjaman = (int) $db->lastInsertId();

            $insertDetail = $db->prepare(
                'INSERT INTO detail_peminjaman_alat (
                    id_pinjam_alat,
                    id_alat,
                    jumlah
                ) VALUES (
                    :id_pinjam_alat,
                    :id_alat,
                    :jumlah
                )'
            );

            foreach ($detail as $item) {
                $insertDetail->execute([
                    'id_pinjam_alat' => $idPeminjaman,
                    'id_alat' => (int) $item['id_alat'],
                    'jumlah' => (int) $item['jumlah'],
                ]);
            }

            return $idPeminjaman;
        });
    }

    /**
     * Mengubah status permohonan peminjaman alat.
     */
    public function ubahStatus(
        int $id,
        string $status,
        ?int $idAdmin,
        ?string $alasan = null
    ): bool {
        if (!in_array($status, ['disetujui', 'ditolak'], true)) {
            throw new RuntimeException('Status permohonan tidak valid.');
        }

        if ($status === 'ditolak' && trim((string) $alasan) === '') {
            throw new RuntimeException('Alasan penolakan wajib diisi.');
        }

        return Database::transaction(function (PDO $db) use (
            $id,
            $status,
            $idAdmin,
            $alasan
        ): bool {
            $query = $db->prepare(
                'SELECT status
                 FROM peminjaman_alat
                 WHERE id_pinjam_alat = :id
                 FOR UPDATE'
            );

            $query->execute(['id' => $id]);
            $permohonan = $query->fetch(PDO::FETCH_ASSOC);

            if (!$permohonan) {
                throw new RuntimeException(
                    'Permohonan tidak ditemukan.'
                );
            }

            if ($permohonan['status'] !== 'menunggu') {
                throw new RuntimeException(
                    'Permohonan ini sudah diproses sebelumnya.'
                );
            }

            $update = $db->prepare(
                'UPDATE peminjaman_alat
                 SET status = :status,
                     id_admin = :id_admin,
                     alasan_penolakan = :alasan
                 WHERE id_pinjam_alat = :id'
            );

            return $update->execute([
                'status' => $status,
                'id_admin' => $idAdmin,
                'alasan' => $status === 'ditolak'
                    ? trim((string) $alasan)
                    : null,
                'id' => $id,
            ]);
        });
    }
}
