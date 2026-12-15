<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class PeminjamanRuangan extends Model
{
    protected static string $table = 'peminjaman_ruangan';
    protected static string $primaryKey = 'id_pinjam_ruangan';

    /** @var string[] */
    protected static array $fillable = ['id_pengguna', 'id_ruangan', 'id_admin', 'tgl_pengajuan', 'tgl_pinjam', 'jam_mulai', 'jam_selesai', 'keperluan', 'file_surat', 'jenis_hari', 'total_biaya', 'status', 'alasan_penolakan'];

    public function ajukan(array $data): int
    {
        // TODO: cek bentrok (JadwalService), tentukan jenis hari & biaya (BiayaService), simpan status menunggu.
        throw new \BadMethodCallException(__METHOD__ . ' belum diimplementasikan.');
    }

    public function ubahStatus(int $id, string $status, ?int $idAdmin, ?string $alasan = null): bool
    {
        // TODO: menunggu -> ditolak | disetujui (hari kerja) | menunggu_pembayaran (akhir pekan); lalu lunas/selesai. Cek ulang bentrok saat setujui.
        throw new \BadMethodCallException(__METHOD__ . ' belum diimplementasikan.');
    }
}
