<?php
$kolom = [
    'nama' => ['Nama lengkap', 'text', 'name', 100],
    'nomor_induk' => ['NIM', 'text', 'off', 30],
    'unit_prodi' => ['Program studi', 'text', 'organization-title', 100],
    'no_telepon' => ['Nomor telepon', 'tel', 'tel', 20],
    'email' => ['Email', 'email', 'email', 100],
    'password' => ['Kata sandi', 'password', 'new-password', 72],
    'password_confirmation' => ['Konfirmasi kata sandi', 'password', 'new-password', 72],
];
?>

<h1><?= e($title ?? 'Registrasi Mahasiswa') ?></h1>

<form method="post" action="<?= e(url('/register')) ?>">
    <?= csrf_field() ?>

    <?php foreach ($kolom as $nama => [$label, $tipe, $autocomplete, $maksimum]): ?>
        <label for="<?= e($nama) ?>"><?= e($label) ?></label>
        <input
            type="<?= e($tipe) ?>"
            id="<?= e($nama) ?>"
            name="<?= e($nama) ?>"
            autocomplete="<?= e($autocomplete) ?>"
            maxlength="<?= e($maksimum) ?>"
            <?php if ($tipe === 'password'): ?>
                minlength="8"
            <?php else: ?>
                value="<?= e(old($nama)) ?>"
            <?php endif; ?>
            <?php if ($nama === 'nomor_induk'): ?>
                inputmode="numeric"
                pattern="[0-9]+"
            <?php endif; ?>
            required
        >
        <?php foreach (errors($nama) as $pesan): ?>
            <small class="error-teks"><?= e($pesan) ?></small>
        <?php endforeach; ?>
    <?php endforeach; ?>

    <p><button type="submit">Daftar</button></p>
</form>

<p>Sudah punya akun? <a href="<?= e(url('/login')) ?>">Masuk</a></p>