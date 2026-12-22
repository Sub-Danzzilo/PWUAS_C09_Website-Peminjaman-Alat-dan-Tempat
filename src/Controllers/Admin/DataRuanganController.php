<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Validator;
use App\Models\FasilitasRuangan;
use App\Models\Ruangan;
use PDOException;

final class DataRuanganController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('admin/ruangan/index', [
            'title' => 'Data Ruangan',
            'daftarRuangan' => (new Ruangan())->all(),
        ]);
    }

    public function create(Request $request): void
    {
        $this->view('admin/ruangan/form', ['title' => 'Tambah Ruangan']);
    }

    public function store(Request $request): void
    {
        $data = $this->dataFormRuangan($request, '/admin/ruangan/tambah');

        (new Ruangan())->create($data);

        $this->sukses('Ruangan berhasil ditambahkan.', '/admin/ruangan');
    }

    public function edit(Request $request, string $id): void
    {
        $idRuangan = $this->idRuangan($id);
        $ruangan = (new Ruangan())->find($idRuangan);

        if ($ruangan === null) {
            $this->abort(404);
        }

        $this->view('admin/ruangan/form', [
            'title' => 'Ubah Ruangan',
            'ruangan' => $ruangan,
            'daftarFasilitas' => (new FasilitasRuangan())->byRuangan($idRuangan),
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $idRuangan = $this->idRuangan($id);
        $model = new Ruangan();

        if ($model->find($idRuangan) === null) {
            $this->abort(404);
        }

        $alamatForm = '/admin/ruangan/' . $idRuangan . '/ubah';
        $data = $this->dataFormRuangan($request, $alamatForm);

        $model->update($idRuangan, $data);

        $this->sukses('Ruangan berhasil diubah.', '/admin/ruangan');
    }

    public function hapus(Request $request, string $id): void
    {
        $idRuangan = $this->idRuangan($id);
        $model = new Ruangan();

        if ($model->find($idRuangan) === null) {
            $this->abort(404);
        }

        try {
            $model->delete($idRuangan);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1451) {
                throw $e;
            }

            $this->gagal(
                'Ruangan tercatat dalam transaksi peminjaman sehingga tidak bisa dihapus.',
                '/admin/ruangan'
            );
        }

        $this->sukses('Ruangan berhasil dihapus.', '/admin/ruangan');
    }

    public function tambahFasilitas(Request $request, string $id): void
    {
        $idRuangan = $this->idRuangan($id);

        if ((new Ruangan())->find($idRuangan) === null) {
            $this->abort(404);
        }

        $alamatForm = '/admin/ruangan/' . $idRuangan . '/ubah';
        $data = [
            'nama_fasilitas' => $this->inputTeks($request, 'nama_fasilitas'),
            'jumlah' => $this->inputTeks($request, 'jumlah'),
        ];

        $validator = Validator::make(
            $data,
            [
                'nama_fasilitas' => 'required|max:100',
                'jumlah' => 'required|integer|positive',
            ],
            [
                'nama_fasilitas' => 'Nama fasilitas',
                'jumlah' => 'Jumlah',
            ]
        );

        if ($validator->fails()) {
            $this->kembaliDenganError($validator->errors(), $data, $alamatForm);
        }

        $jumlah = (int) $data['jumlah'];

        if ($jumlah > 2147483647) {
            $this->kembaliDenganError(
                ['jumlah' => ['Jumlah fasilitas melebihi batas yang bisa disimpan.']],
                $data,
                $alamatForm
            );
        }

        try {
            (new FasilitasRuangan())->create([
                'id_ruangan' => $idRuangan,
                'nama_fasilitas' => $data['nama_fasilitas'],
                'jumlah' => $jumlah,
            ]);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1452) {
                throw $e;
            }

            $this->abort(404);
        }

        $this->sukses('Fasilitas berhasil ditambahkan.', $alamatForm);
    }

    public function hapusFasilitas(Request $request, string $id): void
    {
        $idFasilitas = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($idFasilitas === false) {
            $this->abort(404);
        }

        $model = new FasilitasRuangan();
        $fasilitas = $model->find($idFasilitas);

        if ($fasilitas === null) {
            $this->abort(404);
        }

        $model->delete($idFasilitas);

        $this->sukses(
            'Fasilitas berhasil dihapus.',
            '/admin/ruangan/' . $fasilitas['id_ruangan'] . '/ubah'
        );
    }

    private function idRuangan(string $id): int
    {
        $idRuangan = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($idRuangan === false) {
            $this->abort(404);
        }

        return $idRuangan;
    }

    private function inputTeks(Request $request, string $kolom): string
    {
        $nilai = $request->input($kolom);

        return is_string($nilai) ? trim($nilai) : '';
    }

    /** @return array{nama_ruangan: string, kapasitas: int, tarif_akhir_pekan: string, status: string} */
    private function dataFormRuangan(Request $request, string $alamatForm): array
    {
        $data = [
            'nama_ruangan' => $this->inputTeks($request, 'nama_ruangan'),
            'kapasitas' => $this->inputTeks($request, 'kapasitas'),
            'tarif_akhir_pekan' => $this->inputTeks($request, 'tarif_akhir_pekan'),
            'status' => $this->inputTeks($request, 'status'),
        ];

        $validator = Validator::make(
            $data,
            [
                'nama_ruangan' => 'required|max:100',
                'kapasitas' => 'required|integer|positive',
                'tarif_akhir_pekan' => 'required',
                'status' => 'required|in:tersedia,tidak tersedia',
            ],
            [
                'nama_ruangan' => 'Nama ruangan',
                'kapasitas' => 'Kapasitas',
                'tarif_akhir_pekan' => 'Tarif akhir pekan',
                'status' => 'Status',
            ]
        );

        if ($validator->fails()) {
            $this->kembaliDenganError($validator->errors(), $data, $alamatForm);
        }

        $kapasitas = (int) $data['kapasitas'];

        if ($kapasitas > 2147483647) {
            $this->kembaliDenganError(
                ['kapasitas' => ['Kapasitas melebihi batas yang bisa disimpan.']],
                $data,
                $alamatForm
            );
        }

        if (!preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $data['tarif_akhir_pekan'])) {
            $this->kembaliDenganError(
                ['tarif_akhir_pekan' => ['Masukkan tarif antara 0.01 dan 99999999.99 tanpa pemisah ribuan.']],
                $data,
                $alamatForm
            );
        }

        if ((float) $data['tarif_akhir_pekan'] <= 0) {
            $this->kembaliDenganError(
                ['tarif_akhir_pekan' => ['Tarif akhir pekan harus lebih dari 0.']],
                $data,
                $alamatForm
            );
        }

        $data['kapasitas'] = $kapasitas;

        return $data;
    }
}