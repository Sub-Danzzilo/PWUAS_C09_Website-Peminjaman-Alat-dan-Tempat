<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Pemilik: Riski (Status & Pembayaran)
 * Query gabungan peminjaman_alat + peminjaman_ruangan + pembayaran untuk halaman Status & Riwayat.
 * Dibuat sebagai service sendiri supaya tidak mengedit Model milik Carissa.
 */
final class RiwayatService
{
    /**
     * Pengajuan yang masih berjalan milik mahasiswa
     * (menunggu, disetujui, menunggu_pembayaran, lunas, dipinjam).
     *
     * @return array<int, array<string, mixed>>
     */
    public function statusBerjalan(int $idPengguna): array
    {
        // TODO(Riski): UNION peminjaman_alat & peminjaman_ruangan (+ LEFT JOIN pembayaran), urut tgl_pengajuan DESC.
        throw new \BadMethodCallException(__METHOD__ . ' belum diimplementasikan.');
    }

    /**
     * Transaksi tertutup milik mahasiswa (ditolak, dikembalikan, selesai).
     *
     * @return array<int, array<string, mixed>>
     */
    public function riwayatTertutup(int $idPengguna): array
    {
        // TODO(Riski): seperti statusBerjalan, tapi status akhir.
        throw new \BadMethodCallException(__METHOD__ . ' belum diimplementasikan.');
    }

    /**
     * Seluruh transaksi alat, ruangan, dan pembayaran untuk admin.
     *
     * @return array<int, array<string, mixed>>
     */
    public function semuaTransaksi(): array
    {
        // TODO(Riski): untuk halaman admin/riwayat (filter jenis/status/tanggal bila sempat).
        throw new \BadMethodCallException(__METHOD__ . ' belum diimplementasikan.');
    }
}
