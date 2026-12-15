<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    /**
     * Render view di views/<nama>.php lalu bungkus dengan layout (null = tanpa layout).
     *
     * @param array<string, mixed> $data
     */
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        $konten = self::tangkap($view, $data);

        if ($layout === null) {
            echo $konten;

            return;
        }

        echo self::tangkap($layout, $data + ['content' => $konten]);
    }

    /** @param array<string, mixed> $data */
    public static function partial(string $nama, array $data = []): void
    {
        echo self::tangkap($nama, $data);
    }

    public static function abort(int $kode): never
    {
        $pesan = [
            403 => 'Kamu tidak punya akses ke halaman ini.',
            404 => 'Halaman yang kamu cari tidak ditemukan.',
            419 => 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.',
            500 => 'Terjadi kesalahan pada server.',
        ];
        $judul = [
            403 => 'Akses Ditolak',
            404 => 'Tidak Ditemukan',
            419 => 'Sesi Kedaluwarsa',
            500 => 'Kesalahan Server',
        ];

        http_response_code($kode);
        self::render('errors/umum', [
            'kode' => $kode,
            'title' => $judul[$kode] ?? 'Kesalahan',
            'pesan' => $pesan[$kode] ?? '',
            'detail' => null,
        ], 'layouts/auth');

        exit;
    }

    /** @param array<string, mixed> $data */
    private static function tangkap(string $view, array $data): string
    {
        $berkas = BASE_PATH . '/views/' . $view . '.php';

        if (!is_file($berkas)) {
            throw new \RuntimeException('View tidak ditemukan: ' . $view);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        include $berkas;

        return (string) ob_get_clean();
    }
}
