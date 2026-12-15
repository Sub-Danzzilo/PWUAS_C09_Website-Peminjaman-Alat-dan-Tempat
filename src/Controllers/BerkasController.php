<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\FileUpload;
use App\Core\Request;

/**
 * Pemilik: Natasya (lead)
 * Menyajikan berkas upload (surat peminjaman & bukti pembayaran) hanya ke admin atau pemiliknya.
 */
final class BerkasController extends Controller
{
    public function tampil(Request $request, string $folder, string $nama): void
    {
        if (!in_array($folder, ['surat', 'bukti'], true) || !preg_match('/^[a-f0-9]{32}\.(pdf|jpe?g|png)$/', $nama)) {
            $this->abort(404);
        }

        $relatif = $folder . '/' . $nama;

        if (!Auth::is('admin') && !$this->milikPengguna($folder, $relatif, (int) Auth::id())) {
            $this->abort(403);
        }

        $path = FileUpload::pathLengkap($relatif);
        if ($path === null) {
            $this->abort(404);
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';

        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . $nama . '"');
        header('X-Content-Type-Options: nosniff');
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }

    private function milikPengguna(string $folder, string $relatif, int $idPengguna): bool
    {
        $sql = $folder === 'surat'
            ? 'SELECT COUNT(*) FROM peminjaman_ruangan WHERE file_surat = ? AND id_pengguna = ?'
            : 'SELECT COUNT(*) FROM pembayaran p'
                . ' JOIN peminjaman_ruangan r ON r.id_pinjam_ruangan = p.id_pinjam_ruangan'
                . ' WHERE p.bukti_pembayaran = ? AND r.id_pengguna = ?';

        $st = Database::connection()->prepare($sql);
        $st->execute([$relatif, $idPengguna]);

        return (int) $st->fetchColumn() > 0;
    }
}
