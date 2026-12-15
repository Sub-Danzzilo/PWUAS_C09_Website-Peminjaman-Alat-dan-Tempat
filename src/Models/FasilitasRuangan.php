<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Pemilik: Natasya (Akun & Data Master)
 */
final class FasilitasRuangan extends Model
{
    protected static string $table = 'fasilitas_ruangan';
    protected static string $primaryKey = 'id_fasilitas';

    /** @var string[] */
    protected static array $fillable = ['id_ruangan', 'nama_fasilitas', 'jumlah'];

    /** @return array<int, array<string, mixed>> */
    public function byRuangan(int $idRuangan): array
    {
        return $this->fetchAll(
            'SELECT * FROM fasilitas_ruangan WHERE id_ruangan = ? ORDER BY nama_fasilitas',
            [$idRuangan]
        );
    }
}
