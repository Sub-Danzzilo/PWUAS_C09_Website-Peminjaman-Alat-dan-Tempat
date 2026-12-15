<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Pemilik: Riski (Status & Pembayaran)
 */
final class Pembayaran extends Model
{
    protected static string $table = 'pembayaran';
    protected static string $primaryKey = 'id_pembayaran';

    /** @var string[] */
    protected static array $fillable = ['id_pinjam_ruangan', 'id_admin', 'jumlah_bayar', 'bukti_pembayaran', 'tgl_unggah', 'status_verifikasi', 'tgl_verifikasi', 'alasan_tidak_valid'];

    /** @return array<string, mixed>|null satu pembayaran per peminjaman ruangan */
    public function byPeminjaman(int $idPinjamRuangan): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM pembayaran WHERE id_pinjam_ruangan = ?',
            [$idPinjamRuangan]
        );
    }

    public function simpanBukti(array $data): int
    {
        // TODO: insert pembayaran baru ATAU timpa baris yang sama bila status_verifikasi = tidak_valid (unggah ulang).
        throw new \BadMethodCallException(__METHOD__ . ' belum diimplementasikan.');
    }

    public function verifikasi(int $idPembayaran, bool $valid, int $idAdmin, ?string $alasan = null): bool
    {
        // TODO: transaksi: set status_verifikasi + tgl_verifikasi + id_admin; jika valid, peminjaman_ruangan.status = lunas.
        throw new \BadMethodCallException(__METHOD__ . ' belum diimplementasikan.');
    }
}
