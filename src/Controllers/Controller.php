<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;

abstract class Controller
{
    /** @param array<string, mixed> $data */
    protected function view(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        View::render($view, $data, $layout);
    }

    /**
     * Kembali ke halaman form membawa pesan error validasi + input lama (jangan sertakan password).
     *
     * @param array<string, string[]> $errors
     * @param array<string, mixed> $old
     */
    protected function kembaliDenganError(array $errors, array $old, string $path): never
    {
        Session::flash('errors', $errors);
        Session::flash('old', $old);
        redirect($path);
    }

    protected function sukses(string $pesan, string $path): never
    {
        Session::flash('success', $pesan);
        redirect($path);
    }

    protected function gagal(string $pesan, string $path): never
    {
        Session::flash('error', $pesan);
        redirect($path);
    }

    /** Dipakai stub yang belum dikerjakan. Hapus pemanggilan ini saat fitur diimplementasikan. */
    protected function belumTersedia(): never
    {
        $this->gagal('Fitur ini belum diimplementasikan.', Auth::homePath());
    }

    protected function abort(int $kode): never
    {
        View::abort($kode);
    }
}
