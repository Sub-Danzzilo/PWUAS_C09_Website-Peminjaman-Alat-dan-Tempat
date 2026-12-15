<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class PeminjamanAlat extends Model
{
    protected static string $table = 'peminjaman_alat';
    protected static string $primaryKey = 'id_pinjam_alat';

    /** @var string[] */
    protected static array $fillable = ['id_pengguna', 'id_admin', 'tgl_pengajuan', 'tgl_pinjam', 'tgl_kembali_rencana', 'tgl_kembali_aktual', 'keperluan', 'status', 'alasan_penolakan'];

    /** @param array<int, array{id_alat: int, jumlah: int}> $detail */
    public function ajukan(array $data, array $detail): int
    {
        // TODO: transaksi: insert peminjaman_alat + detail_peminjaman_alat, validasi stok. Kembalikan id.
        throw new \BadMethodCallException(__METHOD__ . ' belum diimplementasikan.');
    }

    public function ubahStatus(int $id, string $status, ?int $idAdmin, ?string $alasan = null): bool
    {
        // TODO: ubah status (menunggu -> disetujui/ditolak -> dipinjam -> dikembalikan), catat admin & alasan.
        throw new \BadMethodCallException(__METHOD__ . ' belum diimplementasikan.');
    }
}
