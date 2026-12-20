<?php

declare(strict_types=1);

namespace App\Controllers\Mahasiswa;

use App\Controllers\Controller;
use App\Core\Request;
use App\Models\FasilitasRuangan;
use App\Models\Ruangan;

final class KatalogRuanganController extends Controller
{
    public function index(Request $request): void
    {
        $ruangan = (new Ruangan())->all();
        $modelFasilitas = new FasilitasRuangan();

        foreach ($ruangan as &$item) {
            $item['fasilitas'] = $modelFasilitas->byRuangan(
                (int) $item['id_ruangan']
            );
        }

        unset($item);

        $this->view('mahasiswa/ruangan/index', [
            'title' => 'Katalog Ruangan',
            'ruangan' => $ruangan,
        ]);
    }
}
