<?php

declare(strict_types=1);

namespace App\Models;
use App\Core\Database;

/**
 * Pemilik: Natasya (Akun & Data Master)
 * kurangiStok() dipakai saat penyerahan (dipinjam), tambahStok() saat pengembalian; disediakan agar Carissa tidak menunggu.
 */
final class Alat extends Model
{
    protected static string $table = 'alat';
    protected static string $primaryKey = 'id_alat';

    /** @var string[] */
    protected static array $fillable = ['nama_alat', 'deskripsi', 'jumlah_total', 'jumlah_tersedia', 'kondisi'];

    /** Kurangi stok secara atomik. false jika stok tidak cukup. */
    public function kurangiStok(int $idAlat, int $jumlah): bool
    {
        $st = $this->db()->prepare(
            'UPDATE alat SET jumlah_tersedia = jumlah_tersedia - ? WHERE id_alat = ? AND jumlah_tersedia >= ?'
        );
        $st->execute([$jumlah, $idAlat, $jumlah]);

        return $st->rowCount() > 0;
    }

    /** Kembalikan stok (tidak melebihi jumlah_total). */
    public function tambahStok(int $idAlat, int $jumlah): void
    {
        $this->execute(
            'UPDATE alat SET jumlah_tersedia = LEAST(jumlah_total, jumlah_tersedia + ?) WHERE id_alat = ?',
            [$jumlah, $idAlat]
        );
    }

    /** @param array{nama_alat: string, deskripsi: ?string, jumlah_total: int, kondisi: string} $data */
    public function ubahDenganStok(int $id, array $data): ?bool
    {
        return Database::transaction(function () use ($id, $data): ?bool {
            $alat = $this->fetchOne(
                'SELECT jumlah_total, jumlah_tersedia FROM alat WHERE id_alat = ? FOR UPDATE',
                [$id]
            );

            if ($alat === null) {
                return null;
            }

            $sedangDipinjam = (int) $alat['jumlah_total'] - (int) $alat['jumlah_tersedia'];

            if ($data['jumlah_total'] < $sedangDipinjam) {
                return false;
            }

            $data['jumlah_tersedia'] = $data['jumlah_total'] - $sedangDipinjam;

            return $this->update($id, $data);
        });
    }
}
