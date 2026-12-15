<?php
$admin = \App\Core\Auth::is('admin');
?>
<aside class="sidebar">
    <div class="brand">SIPTA</div>
    <nav>
        <?php if ($admin): ?>
            <a class="menu<?= menu_aktif('/admin', true) ?>" href="<?= e(url('/admin')) ?>">Dashboard</a>
            <a class="menu<?= menu_aktif('/admin/alat') ?>" href="<?= e(url('/admin/alat')) ?>">Data Alat</a>
            <a class="menu<?= menu_aktif('/admin/ruangan') ?>" href="<?= e(url('/admin/ruangan')) ?>">Data Ruangan</a>
            <a class="menu<?= menu_aktif('/admin/permohonan') ?>" href="<?= e(url('/admin/permohonan')) ?>">Permohonan</a>
            <a class="menu<?= menu_aktif('/admin/pengembalian') ?>" href="<?= e(url('/admin/pengembalian')) ?>">Pengembalian</a>
            <a class="menu<?= menu_aktif('/admin/pembayaran') ?>" href="<?= e(url('/admin/pembayaran')) ?>">Verifikasi Pembayaran</a>
            <a class="menu<?= menu_aktif('/admin/riwayat') ?>" href="<?= e(url('/admin/riwayat')) ?>">Riwayat Transaksi</a>
        <?php else: ?>
            <a class="menu<?= menu_aktif('/beranda') ?>" href="<?= e(url('/beranda')) ?>">Beranda</a>
            <a class="menu<?= menu_aktif('/alat') ?>" href="<?= e(url('/alat')) ?>">Alat</a>
            <a class="menu<?= menu_aktif('/ruangan') ?>" href="<?= e(url('/ruangan')) ?>">Ruangan</a>
            <a class="menu<?= menu_aktif('/status') ?>" href="<?= e(url('/status')) ?>">Status &amp; Riwayat</a>
        <?php endif; ?>
    </nav>
    <form method="post" action="<?= e(url('/logout')) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="menu">Logout</button>
    </form>
</aside>
