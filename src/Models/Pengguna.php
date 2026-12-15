<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Pemilik: Natasya (Akun & Data Master)
 * findByLogin() dipakai AuthController::login() sebagai contoh pola.
 */
final class Pengguna extends Model
{
    protected static string $table = 'pengguna';
    protected static string $primaryKey = 'id_pengguna';

    /** @var string[] */
    protected static array $fillable = ['nama', 'nomor_induk', 'email', 'no_telepon', 'unit_prodi', 'password', 'peran'];

    /** @return array<string, mixed>|null cari berdasarkan email ATAU NIM */
    public function findByLogin(string $login): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM pengguna WHERE email = ? OR nomor_induk = ? LIMIT 1',
            [$login, $login]
        );
    }

    public function emailAtauNimTerdaftar(string $email, ?string $nim): bool
    {
        return (int) $this->scalar(
            'SELECT COUNT(*) FROM pengguna WHERE email = ? OR nomor_induk = ?',
            [$email, $nim]
        ) > 0;
    }
}
