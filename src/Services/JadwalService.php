<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class JadwalService
{
    /**
     * Status yang "mengunci" jadwal (keputusan tim): 'menunggu' TIDAK mengunci, jadwal terkunci setelah admin
     * menyetujui. Akhir pekan sudah terkunci sejak 'menunggu_pembayaran'. Panggil lagi saat admin menyetujui.
     */
    private const STATUS_MENGUNCI = ['disetujui', 'menunggu_pembayaran', 'lunas', 'selesai'];

    public static function adaBentrok(
        int $idRuangan,
        string $tanggal,
        string $jamMulai,
        string $jamSelesai,
        ?int $kecualiId = null
    ): bool {
        $penampung = implode(', ', array_fill(0, count(self::STATUS_MENGUNCI), '?'));
        $sql = 'SELECT COUNT(*) FROM peminjaman_ruangan'
            . ' WHERE id_ruangan = ? AND tgl_pinjam = ? AND status IN (' . $penampung . ')'
            . ' AND jam_mulai < ? AND jam_selesai > ?';
        $params = [$idRuangan, $tanggal, ...self::STATUS_MENGUNCI, $jamSelesai, $jamMulai];

        if ($kecualiId !== null) {
            $sql .= ' AND id_pinjam_ruangan <> ?';
            $params[] = $kecualiId;
        }

        $st = Database::connection()->prepare($sql);
        $st->execute($params);

        return (int) $st->fetchColumn() > 0;
    }
}
