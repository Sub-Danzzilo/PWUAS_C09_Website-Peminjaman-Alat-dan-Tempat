<?php

declare(strict_types=1);

namespace App\Models;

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
}
