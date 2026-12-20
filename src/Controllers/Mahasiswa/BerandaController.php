<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Request;
use App\Services\RiwayatService;

final class BerandaController extends Controller
{
    public function index(Request $request): void
    {
        $idMahasiswa = Auth::id();
        if ($idMahasiswa === null) {
            redirect('/login');
        }

        $riwayat = new RiwayatService();
        $pengajuanAktif = $riwayat->statusBerjalan($idMahasiswa);
        $jumlahPerStatus = array_count_values(array_column($pengajuanAktif, 'status'));

        $aktivitas = array_merge($pengajuanAktif, $riwayat->riwayatTertutup($idMahasiswa));
        usort(
            $aktivitas,
            static fn (array $a, array $b): int => [$b['tgl_pengajuan'], $b['id']]
                <=> [$a['tgl_pengajuan'], $a['id']]
        );

        $this->view('mahasiswa/beranda', [
            'title' => 'Beranda',
            'ringkasan' => [
                'Menunggu Diproses' => $jumlahPerStatus['menunggu'] ?? 0,
                'Menunggu Pembayaran' => $jumlahPerStatus['menunggu_pembayaran'] ?? 0,
                'Alat Dipinjam' => $jumlahPerStatus['dipinjam'] ?? 0,
            ],
            'aktivitasTerkini' => array_slice($aktivitas, 0, 5),
        ]);
    }
}