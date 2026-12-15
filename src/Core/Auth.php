<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\Pengguna;

final class Auth
{
    public static function attempt(string $login, string $password): bool
    {
        $pengguna = (new Pengguna())->findByLogin($login);

        if ($pengguna === null || !password_verify($password, (string) $pengguna['password'])) {
            return false;
        }

        self::login($pengguna);

        return true;
    }

    /** @param array<string, mixed> $pengguna baris tabel pengguna */
    public static function login(array $pengguna): void
    {
        Session::regenerate();
        Session::set('user', [
            'id' => (int) $pengguna['id_pengguna'],
            'nama' => (string) $pengguna['nama'],
            'nomor_induk' => $pengguna['nomor_induk'] ?? null,
            'peran' => (string) $pengguna['peran'],
        ]);
    }

    /** @return array{id: int, nama: string, nomor_induk: ?string, peran: string}|null */
    public static function user(): ?array
    {
        $user = Session::get('user');

        return is_array($user) ? $user : null;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function is(string $peran): bool
    {
        return (self::user()['peran'] ?? null) === $peran;
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    public static function homePath(): string
    {
        return self::is('admin') ? '/admin' : '/beranda';
    }
}
