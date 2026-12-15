<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

/**
 * Pemilik: Riski (Status & Pembayaran)
 * Query gabungan peminjaman_alat + peminjaman_ruangan + pembayaran untuk halaman Status & Riwayat.
 * Dibuat sebagai service sendiri supaya tidak mengedit Model milik Carissa.
 */
final class RiwayatService
{
    private const STATUS_BERJALAN_ALAT = ['menunggu', 'disetujui', 'dipinjam'];
    private const STATUS_BERJALAN_RUANGAN = ['menunggu', 'disetujui', 'menunggu_pembayaran', 'lunas'];
    private const STATUS_TERTUTUP_ALAT = ['ditolak', 'dikembalikan'];
    private const STATUS_TERTUTUP_RUANGAN = ['ditolak', 'selesai'];

    private const LABEL_STATUS = [
        'menunggu' => 'Menunggu',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'dipinjam' => 'Dipinjam',
        'dikembalikan' => 'Dikembalikan',
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'lunas' => 'Lunas',
        'selesai' => 'Selesai',
        'valid' => 'Valid',
        'tidak_valid' => 'Tidak Valid',
    ];

    private const KOLOM_ALAT = "SELECT 'alat' AS jenis, pa.id_pinjam_alat AS id, NULL AS id_pembayaran,"
        . ' pa.id_pengguna, u.nama AS nama_pengguna, pa.tgl_pengajuan, pa.tgl_pinjam, NULL AS jam_mulai,'
        . ' NULL AS jam_selesai, pa.tgl_kembali_rencana AS tgl_selesai, pa.keperluan, pa.status,'
        . ' pa.alasan_penolakan, NULL AS jenis_hari, 0 AS total_biaya,'
        . ' (SELECT GROUP_CONCAT(CONCAT(a.nama_alat, \' (\', d.jumlah, \')\') ORDER BY a.nama_alat SEPARATOR \' , \')'
        . ' FROM detail_peminjaman_alat d JOIN alat a ON a.id_alat = d.id_alat'
        . ' WHERE d.id_pinjam_alat = pa.id_pinjam_alat) AS item,'
        . ' NULL AS status_verifikasi, NULL AS alasan_tidak_valid, NULL AS bukti_pembayaran';

    private const KOLOM_RUANGAN = "SELECT 'ruangan' AS jenis, pr.id_pinjam_ruangan AS id, p.id_pembayaran,"
        . ' pr.id_pengguna, u.nama AS nama_pengguna, pr.tgl_pengajuan, pr.tgl_pinjam, pr.jam_mulai, pr.jam_selesai,'
        . ' NULL AS tgl_selesai, pr.keperluan, pr.status, pr.alasan_penolakan, pr.jenis_hari, pr.total_biaya,'
        . ' r.nama_ruangan AS item, p.status_verifikasi, p.alasan_tidak_valid, p.bukti_pembayaran';

    public static function labelStatus(string $status): string
    {
        return self::LABEL_STATUS[$status] ?? ucfirst(str_replace('_', ' ', $status));
    }

    /**
     * Pengajuan yang masih berjalan milik mahasiswa
     * (menunggu, disetujui, menunggu_pembayaran, lunas, dipinjam).
     *
     * @return array<int, array<string, mixed>>
     */
    public function statusBerjalan(int $idPengguna): array
    {
        return $this->ambil($idPengguna, self::STATUS_BERJALAN_ALAT, self::STATUS_BERJALAN_RUANGAN);
    }

    /**
     * Transaksi tertutup milik mahasiswa (ditolak, dikembalikan, selesai).
     *
     * @return array<int, array<string, mixed>>
     */
    public function riwayatTertutup(int $idPengguna): array
    {
        return $this->ambil($idPengguna, self::STATUS_TERTUTUP_ALAT, self::STATUS_TERTUTUP_RUANGAN);
    }

    /**
     * Seluruh transaksi alat, ruangan, dan pembayaran untuk admin.
     *
     * @return array<int, array<string, mixed>>
     */
    public function semuaTransaksi(?string $jenis = null, ?string $status = null): array
    {
        return $this->ambil(null, null, null, $jenis, $status);
    }

    /**
     * @param string[]|null $statusAlat null = semua status
     * @param string[]|null $statusRuangan null = semua status
     * @return array<int, array<string, mixed>>
     */
    private function ambil(
        ?int $idPengguna,
        ?array $statusAlat,
        ?array $statusRuangan,
        ?string $jenis = null,
        ?string $status = null
    ): array {
        $bagian = [];
        $params = [];

        if ($jenis === null || $jenis === 'alat') {
            $where = [];
            $paramsAlat = [];

            if ($idPengguna !== null) {
                $where[] = 'pa.id_pengguna = ?';
                $paramsAlat[] = $idPengguna;
            }
            if ($statusAlat !== null) {
                $where[] = 'pa.status IN (' . implode(', ', array_fill(0, count($statusAlat), '?')) . ')';
                $paramsAlat = [...$paramsAlat, ...$statusAlat];
            }
            if ($status !== null) {
                $where[] = 'pa.status = ?';
                $paramsAlat[] = $status;
            }

            $bagian[] = self::KOLOM_ALAT . ' FROM peminjaman_alat pa'
                . ' JOIN pengguna u ON u.id_pengguna = pa.id_pengguna'
                . ($where !== [] ? ' WHERE ' . implode(' AND ', $where) : '');
            $params = [...$params, ...$paramsAlat];
        }

        if ($jenis === null || $jenis === 'ruangan') {
            $where = [];
            $paramsRuangan = [];

            if ($idPengguna !== null) {
                $where[] = 'pr.id_pengguna = ?';
                $paramsRuangan[] = $idPengguna;
            }
            if ($statusRuangan !== null) {
                $where[] = 'pr.status IN (' . implode(', ', array_fill(0, count($statusRuangan), '?')) . ')';
                $paramsRuangan = [...$paramsRuangan, ...$statusRuangan];
            }
            if ($status !== null) {
                $where[] = 'pr.status = ?';
                $paramsRuangan[] = $status;
            }

            $bagian[] = self::KOLOM_RUANGAN . ' FROM peminjaman_ruangan pr'
                . ' JOIN pengguna u ON u.id_pengguna = pr.id_pengguna'
                . ' JOIN ruangan r ON r.id_ruangan = pr.id_ruangan'
                . ' LEFT JOIN pembayaran p ON p.id_pinjam_ruangan = pr.id_pinjam_ruangan'
                . ($where !== [] ? ' WHERE ' . implode(' AND ', $where) : '');
            $params = [...$params, ...$paramsRuangan];
        }

        if ($bagian === []) {
            return [];
        }

        $sql = 'SELECT * FROM (' . implode(' UNION ALL ', $bagian) . ') AS t'
            . ' ORDER BY t.tgl_pengajuan DESC, t.id DESC';

        $st = Database::connection()->prepare($sql);
        $st->execute($params);

        return $st->fetchAll();
    }
}
