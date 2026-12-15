<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Pemilik: Carissa (Peminjaman & Permohonan)
 */
final class DetailPeminjamanAlat extends Model
{
    protected static string $table = 'detail_peminjaman_alat';
    protected static string $primaryKey = 'id_detail';

    /** @var string[] */
    protected static array $fillable = ['id_pinjam_alat', 'id_alat', 'jumlah'];
}
