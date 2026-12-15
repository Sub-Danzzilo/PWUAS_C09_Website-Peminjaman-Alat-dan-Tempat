<?php

declare(strict_types=1);

namespace App\Core;

final class FileUpload
{
    private const MIME = [
        'pdf' => ['application/pdf'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
    ];

    /**
     * Simpan berkas unggahan ke storage/uploads/<folder>/ dengan nama acak.
     * Mengembalikan path relatif ("surat/abc123.pdf") untuk disimpan di database.
     *
     * @param array<string, mixed>|null $berkas isi $_FILES['nama'], lihat Request::file()
     * @param string[] $ekstensi mis. ['pdf'] atau ['pdf', 'jpg', 'png']
     * @throws \RuntimeException pesan berbahasa Indonesia, aman ditampilkan ke pengguna
     */
    public static function simpan(?array $berkas, string $folder, array $ekstensi, int $maksMb = 5): string
    {
        $kodeError = $berkas['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($berkas === null || $kodeError === UPLOAD_ERR_NO_FILE) {
            throw new \RuntimeException('Berkas wajib diunggah.');
        }
        if ($kodeError !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Berkas gagal diunggah. Coba lagi.');
        }
        if ((int) $berkas['size'] > $maksMb * 1024 * 1024) {
            throw new \RuntimeException('Ukuran berkas maksimal ' . $maksMb . ' MB.');
        }

        $ext = strtolower(pathinfo((string) $berkas['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $ekstensi, true)) {
            throw new \RuntimeException('Format berkas harus ' . strtoupper(implode('/', $ekstensi)) . '.');
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file((string) $berkas['tmp_name']);
        if (!in_array($mime, self::MIME[$ext] ?? [], true)) {
            throw new \RuntimeException('Isi berkas tidak sesuai dengan formatnya.');
        }

        $dir = BASE_PATH . '/storage/uploads/' . $folder;
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new \RuntimeException('Folder penyimpanan tidak bisa dibuat.');
        }

        $nama = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file((string) $berkas['tmp_name'], $dir . '/' . $nama)) {
            throw new \RuntimeException('Berkas gagal disimpan.');
        }

        return $folder . '/' . $nama;
    }

    /** Path absolut berkas, atau null jika tidak ada / keluar dari folder uploads. */
    public static function pathLengkap(string $relatif): ?string
    {
        $dasar = realpath(BASE_PATH . '/storage/uploads');
        $path = realpath(BASE_PATH . '/storage/uploads/' . $relatif);

        if ($dasar === false || $path === false || !is_file($path)) {
            return null;
        }

        return str_starts_with($path, $dasar . DIRECTORY_SEPARATOR) ? $path : null;
    }

    public static function hapus(?string $relatif): void
    {
        if ($relatif === null || $relatif === '') {
            return;
        }

        $path = self::pathLengkap($relatif);
        if ($path !== null) {
            unlink($path);
        }
    }
}
