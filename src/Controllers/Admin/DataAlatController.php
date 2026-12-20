<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Validator;
use App\Models\Alat;
use PDOException;

/**
 * Pemilik: Natasya (Akun & Data Master)
 */
final class DataAlatController extends Controller
{
    public function index(Request $request): void
    {
        $this->view('admin/alat/index', [
            'title' => 'Data Alat',
            'daftarAlat' => (new Alat())->all(),
        ]);
    }

    public function create(Request $request): void
    {
        $this->view('admin/alat/form', ['title' => 'Tambah Alat']);
    }

    public function store(Request $request): void
    {
        $data = $this->dataFormAlat($request, '/admin/alat/tambah');

        (new Alat())->create($data + ['jumlah_tersedia' => $data['jumlah_total']]);

        $this->sukses('Alat berhasil ditambahkan.', '/admin/alat');
    }

    public function edit(Request $request, string $id): void
    {
        $alat = (new Alat())->find($this->idAlat($id));

        if ($alat === null) {
            $this->abort(404);
        }

        $this->view('admin/alat/form', [
            'title' => 'Ubah Alat',
            'alat' => $alat,
        ]);
    }

    public function update(Request $request, string $id): void
    {
        $idAlat = $this->idAlat($id);
        $alamatForm = '/admin/alat/' . $idAlat . '/ubah';
        $data = $this->dataFormAlat($request, $alamatForm);

        $hasil = (new Alat())->ubahDenganStok($idAlat, $data);

        if ($hasil === null) {
            $this->abort(404);
        }

        if ($hasil === false) {
            $this->kembaliDenganError(
                ['jumlah_total' => ['Jumlah total tidak boleh kurang dari jumlah alat yang sedang dipinjam.']],
                $data,
                $alamatForm
            );
        }

        $this->sukses('Alat berhasil diubah.', '/admin/alat');
    }

    public function hapus(Request $request, string $id): void
    {
        $idAlat = $this->idAlat($id);
        $model = new Alat();
        $alat = $model->find($idAlat);

        if ($alat === null) {
            $this->abort(404);
        }

        if ((int) $alat['jumlah_tersedia'] < (int) $alat['jumlah_total']) {
            $this->gagal('Alat masih dipinjam sehingga tidak bisa dihapus.', '/admin/alat');
        }

        try {
            $model->delete($idAlat);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1451) {
                throw $e;
            }

            $this->gagal('Alat tercatat dalam transaksi peminjaman sehingga tidak bisa dihapus.', '/admin/alat');
        }

        $this->sukses('Alat berhasil dihapus.', '/admin/alat');
    }

    private function idAlat(string $id): int
    {
        $idAlat = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($idAlat === false) {
            $this->abort(404);
        }

        return $idAlat;
    }

    /** @return array{nama_alat: string, deskripsi: ?string, jumlah_total: int, kondisi: string} */
    private function dataFormAlat(Request $request, string $alamatForm): array
    {
        $inputTeks = static function (string $kolom) use ($request): string {
            $nilai = $request->input($kolom);

            return is_string($nilai) ? trim($nilai) : '';
        };

        $data = [
            'nama_alat' => $inputTeks('nama_alat'),
            'deskripsi' => $inputTeks('deskripsi'),
            'jumlah_total' => $inputTeks('jumlah_total'),
            'kondisi' => $inputTeks('kondisi'),
        ];

        $validator = Validator::make(
            $data,
            [
                'nama_alat' => 'required|max:100',
                'jumlah_total' => 'required|integer',
                'kondisi' => 'required|in:baik,rusak ringan,rusak berat',
            ],
            [
                'nama_alat' => 'Nama alat',
                'jumlah_total' => 'Jumlah total',
                'kondisi' => 'Kondisi',
            ]
        );

        if ($validator->fails()) {
            $this->kembaliDenganError($validator->errors(), $data, $alamatForm);
        }

        $jumlah = (int) $data['jumlah_total'];

        if ($jumlah < 0 || $jumlah > 2147483647) {
            $this->kembaliDenganError(
                ['jumlah_total' => ['Jumlah total harus antara 0 dan 2.147.483.647.']],
                $data,
                $alamatForm
            );
        }

        if (strlen($data['deskripsi']) > 65535) {
            $this->kembaliDenganError(
                ['deskripsi' => ['Deskripsi terlalu panjang.']],
                $data,
                $alamatForm
            );
        }

        $data['jumlah_total'] = $jumlah;
        $data['deskripsi'] = $data['deskripsi'] === '' ? null : $data['deskripsi'];

        return $data;
    }
}