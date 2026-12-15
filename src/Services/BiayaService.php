<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class BiayaService
{
    /** Senin-Jumat = hari_kerja, Sabtu-Minggu = akhir_pekan (sesuai batasan masalah laporan). */
    public static function jenisHari(string $tanggal): string
    {
        $hari = (int) (new \DateTimeImmutable($tanggal))->format('N');

        return $hari >= 6 ? 'akhir_pekan' : 'hari_kerja';
    }

    public static function hitungBiaya(string $jenisHari, float $tarifAkhirPekan): float
    {
        return $jenisHari === 'akhir_pekan' ? $tarifAkhirPekan : 0.0;
    }
}
