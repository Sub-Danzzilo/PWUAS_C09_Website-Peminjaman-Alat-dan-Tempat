<h1><?= e($title) ?></h1>

<section class="card">
    <h2>Permohonan Alat Menunggu</h2>
    <p><strong><?= e($permohonanAlat) ?></strong></p>
    <a href="<?= e(url('/admin/permohonan')) ?>">Buka daftar permohonan</a>
</section>

<section class="card">
    <h2>Permohonan Ruangan Menunggu</h2>
    <p><strong><?= e($permohonanRuangan) ?></strong></p>
    <a href="<?= e(url('/admin/permohonan')) ?>">Buka daftar permohonan</a>
</section>

<section class="card">
    <h2>Pembayaran Menunggu Verifikasi</h2>
    <p><strong><?= e($pembayaranMenunggu) ?></strong></p>
    <a href="<?= e(url('/admin/pembayaran')) ?>">Buka daftar pembayaran</a>
</section>