<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Services\BiayaService;
use App\Services\JadwalService;
use PDO;
use RuntimeException;

final class PeminjamanRuangan extends Model
{
    protected static string $table = 'peminjaman_ruangan';
    protected static string $primaryKey = 'id_pinjam_ruangan';

    /** @var string[] */
    protected static array $fillable = [
        'id_pengguna',
        'id_ruangan',
        'id_admin',
        'tgl_pengajuan',
        'tgl_pinjam',
        'jam_mulai',
        'jam_selesai',
        'keperluan',
        'file_surat',
        'jenis_hari',
        'total_biaya',
        'status',
        'alasan_penolakan',
    ];

    /**
     * @param array<string, mixed> $data
     */
    public function ajukan(array $data): int
    {
        return Database::transaction(function (PDO $pdo) use ($data): int {
            $idRuangan = (int) ($data['id_ruangan'] ?? 0);

            if ($idRuangan <= 0) {
                throw new RuntimeException('Ruangan tidak valid.');
            }

            // Kunci baris ruangan agar pengajuan bersamaan diperiksa bergantian.
            $stmt = $pdo->prepare(
                'SELECT id_ruangan, tarif_akhir_pekan, status
                 FROM ruangan
                 WHERE id_ruangan = ?
                 FOR UPDATE'
            );
            $stmt->execute([$idRuangan]);
            $ruangan = $stmt->fetch();

            if ($ruangan === false || $ruangan['status'] !== 'tersedia') {
                throw new RuntimeException('Ruangan tidak tersedia.');
            }

            $tanggal = (string) ($data['tgl_pinjam'] ?? '');
            $jamMulai = (string) ($data['jam_mulai'] ?? '');
            $jamSelesai = (string) ($data['jam_selesai'] ?? '');

            if ($jamSelesai <= $jamMulai) {
                throw new RuntimeException('Jam selesai harus setelah jam mulai.');
            }

            if (
                JadwalService::adaBentrok(
                    $idRuangan,
                    $tanggal,
                    $jamMulai,
                    $jamSelesai
                )
            ) {
                throw new RuntimeException(
                    'Jadwal ruangan sudah terisi pada tanggal dan jam tersebut.'
                );
            }

            // Jenis hari dan biaya dihitung ulang dari data server.
            $jenisHari = BiayaService::jenisHari($tanggal);
            $biaya = BiayaService::hitungBiaya(
                $jenisHari,
                (float) $ruangan['tarif_akhir_pekan']
            );

            if ($jenisHari === 'akhir_pekan' && $biaya <= 0) {
                throw new RuntimeException(
                    'Tarif akhir pekan ruangan belum diatur. Hubungi admin.'
                );
            }

            $stmt = $pdo->prepare(
                'INSERT INTO peminjaman_ruangan (
                    id_pengguna,
                    id_ruangan,
                    tgl_pinjam,
                    jam_mulai,
                    jam_selesai,
                    keperluan,
                    file_surat,
                    jenis_hari,
                    total_biaya,
                    status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );

            $stmt->execute([
                (int) $data['id_pengguna'],
                $idRuangan,
                $tanggal,
                $jamMulai,
                $jamSelesai,
                trim((string) $data['keperluan']),
                (string) $data['file_surat'],
                $jenisHari,
                $biaya,
                'menunggu',
            ]);

            return (int) $pdo->lastInsertId();
        });
    }

    public function ubahStatus(
        int $id,
        string $status,
        ?int $idAdmin,
        ?string $alasan = null
    ): bool {
        return Database::transaction(function (PDO $pdo) use (
            $id,
            $status,
            $idAdmin,
            $alasan
        ): bool {
            $stmt = $pdo->prepare(
                'SELECT * FROM peminjaman_ruangan
                 WHERE id_pinjam_ruangan = ?
                 FOR UPDATE'
            );
            $stmt->execute([$id]);
            $pengajuan = $stmt->fetch();

            if ($pengajuan === false) {
                throw new RuntimeException('Pengajuan tidak ditemukan.');
            }

            $statusLama = (string) $pengajuan['status'];
            $statusBaru = $status;

            if ($status === 'ditolak') {
                if ($statusLama !== 'menunggu') {
                    throw new RuntimeException(
                        'Hanya pengajuan yang menunggu yang dapat ditolak.'
                    );
                }

                if (trim((string) $alasan) === '') {
                    throw new RuntimeException('Alasan penolakan wajib diisi.');
                }
            } elseif ($status === 'disetujui') {
                if ($statusLama !== 'menunggu') {
                    throw new RuntimeException(
                        'Pengajuan ini sudah diproses sebelumnya.'
                    );
                }

                $stmt = $pdo->prepare(
                    'SELECT status FROM ruangan
                     WHERE id_ruangan = ?
                     FOR UPDATE'
                );
                $stmt->execute([(int) $pengajuan['id_ruangan']]);
                $ruangan = $stmt->fetch();

                if ($ruangan === false) {
                    throw new RuntimeException('Ruangan tidak ditemukan.');
                }

                if ((string) $ruangan['status'] !== 'tersedia') {
                    throw new RuntimeException('Ruangan sedang tidak tersedia.');
                }

                // Periksa ulang jadwal saat admin memberikan persetujuan.
                if (
                    JadwalService::adaBentrok(
                        (int) $pengajuan['id_ruangan'],
                        (string) $pengajuan['tgl_pinjam'],
                        (string) $pengajuan['jam_mulai'],
                        (string) $pengajuan['jam_selesai'],
                        $id
                    )
                ) {
                    throw new RuntimeException(
                        'Jadwal sudah bentrok dengan pengajuan lain.'
                    );
                }

                // Akhir pekan harus membayar sebelum penggunaan ruangan.
                if ($pengajuan['jenis_hari'] === 'akhir_pekan') {
                    if ((float) $pengajuan['total_biaya'] <= 0) {
                        throw new RuntimeException(
                            'Tarif akhir pekan belum diatur sehingga pengajuan belum dapat disetujui.'
                        );
                    }

                    $statusBaru = 'menunggu_pembayaran';
                }
            } elseif ($status === 'lunas') {
                if ($statusLama !== 'menunggu_pembayaran') {
                    throw new RuntimeException(
                        'Hanya pengajuan yang menunggu pembayaran yang dapat dilunasi.'
                    );
                }
            } elseif ($status === 'selesai') {
                if (!in_array($statusLama, ['disetujui', 'lunas'], true)) {
                    throw new RuntimeException(
                        'Pengajuan belum dapat diselesaikan.'
                    );
                }
            } else {
                throw new RuntimeException('Perubahan status tidak valid.');
            }

            $stmt = $pdo->prepare(
                'UPDATE peminjaman_ruangan
                 SET status = ?,
                     id_admin = COALESCE(?, id_admin),
                     alasan_penolakan = ?
                 WHERE id_pinjam_ruangan = ?'
            );

            return $stmt->execute([
                $statusBaru,
                $idAdmin,
                $statusBaru === 'ditolak' ? trim((string) $alasan) : null,
                $id,
            ]);
        });
    }
}
