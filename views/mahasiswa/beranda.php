<?php use App\Services\RiwayatService; ?>

<h1><?= e($title) ?></h1>

<?php foreach ($ringkasan as $label => $jumlah): ?>
    <section class="card">
        <h2><?= e($label) ?></h2>
        <strong><?= e($jumlah) ?></strong>
    </section>
<?php endforeach; ?>

<section class="card">
    <h2>Aktivitas Terkini</h2>

    <?php if ($aktivitasTerkini === []): ?>
        <p>Belum ada pengajuan peminjaman.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th scope="col">Tanggal Pengajuan</th>
                    <th scope="col">Jenis</th>
                    <th scope="col">Alat atau Ruangan</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($aktivitasTerkini as $aktivitas): ?>
                    <tr>
                        <td><?= e($aktivitas['tgl_pengajuan']) ?></td>
                        <td><?= e(ucfirst($aktivitas['jenis'])) ?></td>
                        <td><?= e($aktivitas['item'] ?? '—') ?></td>
                        <td><?= e(RiwayatService::labelStatus($aktivitas['status'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><a href="<?= e(url('/status')) ?>">Lihat status dan riwayat peminjaman</a></p>
    <?php endif; ?>
</section>