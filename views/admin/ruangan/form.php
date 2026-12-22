<?php
$dataRuangan = $ruangan ?? [];
$aksi = isset($ruangan) ? '/admin/ruangan/' . $ruangan['id_ruangan'] . '/ubah' : '/admin/ruangan';

$inputLama = flash('old', []);
$inputLama = is_array($inputLama) ? $inputLama : [];

$nilai = static fn (string $kolom) => array_key_exists($kolom, $inputLama)
    ? $inputLama[$kolom]
    : ($dataRuangan[$kolom] ?? '');
?>

<h1><?= e($title ?? 'Tambah Ruangan') ?></h1>

<div class="card">
    <form method="post" action="<?= e(url($aksi)) ?>">
        <?= csrf_field() ?>

        <label for="nama_ruangan">Nama Ruangan</label>
        <input type="text" id="nama_ruangan" name="nama_ruangan"
               value="<?= e($nilai('nama_ruangan')) ?>" maxlength="100" required>
        <?php foreach (errors('nama_ruangan') as $pesan): ?>
            <small class="error-teks"><?= e($pesan) ?></small>
        <?php endforeach; ?>

        <label for="kapasitas">Kapasitas (orang)</label>
        <input type="number" id="kapasitas" name="kapasitas"
               value="<?= e($nilai('kapasitas')) ?>" min="1" step="1" required>
        <?php foreach (errors('kapasitas') as $pesan): ?>
            <small class="error-teks"><?= e($pesan) ?></small>
        <?php endforeach; ?>

        <label for="tarif_akhir_pekan">Tarif Akhir Pekan (Rp)</label>
        <input type="number" id="tarif_akhir_pekan" name="tarif_akhir_pekan"
               value="<?= e($nilai('tarif_akhir_pekan')) ?>" min="0.01" step="0.01" required>
        <?php foreach (errors('tarif_akhir_pekan') as $pesan): ?>
            <small class="error-teks"><?= e($pesan) ?></small>
        <?php endforeach; ?>

        <label for="status">Status</label>
        <select id="status" name="status" required>
            <?php foreach (['tersedia', 'tidak tersedia'] as $status): ?>
                <option value="<?= e($status) ?>" <?= $nilai('status') === $status ? 'selected' : '' ?>>
                    <?= e(ucfirst($status)) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php foreach (errors('status') as $pesan): ?>
            <small class="error-teks"><?= e($pesan) ?></small>
        <?php endforeach; ?>

        <p>
            <button type="submit">Simpan Ruangan</button>
            <a href="<?= e(url('/admin/ruangan')) ?>">Kembali ke Daftar</a>
        </p>
    </form>
</div>

<?php if (isset($ruangan)): ?>
    <section class="card">
        <h2>Fasilitas Ruangan</h2>

        <?php if ($daftarFasilitas === []): ?>
    <p>Belum ada fasilitas.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th scope="col">Nama Fasilitas</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarFasilitas as $fasilitas): ?>
                <tr>
                    <td><?= e($fasilitas['nama_fasilitas']) ?></td>
                    <td><?= e($fasilitas['jumlah']) ?></td>
                    <td>
                        <div class="aksi-alat">
                            <form method="post"
                                  action="<?= e(url('/admin/fasilitas/' . $fasilitas['id_fasilitas'] . '/hapus')) ?>"
                                  onsubmit="return confirm('Hapus fasilitas ini dari ruangan?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

        <form method="post" action="<?= e(url('/admin/ruangan/' . $ruangan['id_ruangan'] . '/fasilitas')) ?>">
            <?= csrf_field() ?>

            <label for="nama_fasilitas">Nama Fasilitas</label>
            <input type="text" id="nama_fasilitas" name="nama_fasilitas"
                   value="<?= e($inputLama['nama_fasilitas'] ?? '') ?>" maxlength="100" required>
            <?php foreach (errors('nama_fasilitas') as $pesan): ?>
                <small class="error-teks"><?= e($pesan) ?></small>
            <?php endforeach; ?>

            <label for="jumlah_fasilitas">Jumlah</label>
            <input type="number" id="jumlah_fasilitas" name="jumlah"
                   value="<?= e($inputLama['jumlah'] ?? '1') ?>" min="1" step="1" required>
            <?php foreach (errors('jumlah') as $pesan): ?>
                <small class="error-teks"><?= e($pesan) ?></small>
            <?php endforeach; ?>

            <p><button type="submit">Tambah Fasilitas</button></p>
        </form>
    </section>
<?php endif; ?>