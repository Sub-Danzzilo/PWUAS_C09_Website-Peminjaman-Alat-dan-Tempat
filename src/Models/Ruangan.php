<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Pemilik: Natasya (Akun & Data Master)
 */
final class Ruangan extends Model
{
    protected static string $table = 'ruangan';
    protected static string $primaryKey = 'id_ruangan';

    /** @var string[] */
    protected static array $fillable = ['nama_ruangan', 'kapasitas', 'tarif_akhir_pekan', 'status'];
}
