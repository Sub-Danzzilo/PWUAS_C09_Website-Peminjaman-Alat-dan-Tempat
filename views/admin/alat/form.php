<?php
$dataAlat = $alat ?? [];
$aksi = isset($alat) ? '/admin/alat/' . $alat['id_alat'] . '/ubah' : '/admin/alat';

$inputLama = flash('old', []);
$inputLama = is_array($inputLama) ? $inputLama : [];

$nilai = static fn (string $kolom) => array_key_exists($kolom, $inputLama)
    ? $inputLama[$kolom]
    : ($dataAlat[$kolom] ?? '');
?>

<h1><?= e($title ?? 'Tambah Alat') ?></h1>

<div class="card">
    <form method="post" action="<?= e(url($aksi)) ?>">
        <?= csrf_field() ?>

        <label for="nama_alat">Nama Alat</label>
        <input type="text" id="nama_alat" name="nama_alat"
               value="<?= e($nilai('nama_alat')) ?>" maxlength="100" required>
        <?php foreach (errors('nama_alat') as $pesan): ?>
            <small class="error-teks"><?= e($pesan) ?></small>
        <?php endforeach; ?>

        <label for="deskripsi">Deskripsi (opsional)</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"><?= e($nilai('deskripsi')) ?></textarea>
        <?php foreach (errors('deskripsi') as $pesan): ?>
            <small class="error-teks"><?= e($pesan) ?></small>
        <?php endforeach; ?>

        <label for="jumlah_total">Jumlah Total</label>
        <input type="number" id="jumlah_total" name="jumlah_total"
               value="<?= e($nilai('jumlah_total')) ?>" min="0" step="1" required>
        <?php foreach (errors('jumlah_total') as $pesan): ?>
            <small class="error-teks"><?= e($pesan) ?></small>
        <?php endforeach; ?>

        <label for="kondisi">Kondisi</label>
        <select id="kondisi" name="kondisi" required>
            <?php foreach (['baik', 'rusak ringan', 'rusak berat'] as $kondisi): ?>
                <option value="<?= e($kondisi) ?>" <?= $nilai('kondisi') === $kondisi ? 'selected' : '' ?>>
                    <?= e(ucfirst($kondisi)) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php foreach (errors('kondisi') as $pesan): ?>
            <small class="error-teks"><?= e($pesan) ?></small>
        <?php endforeach; ?>

        <p>
            <button type="submit">Simpan</button>
            <a href="<?= e(url('/admin/alat')) ?>">Batal</a>
        </p>
    </form>
</div>