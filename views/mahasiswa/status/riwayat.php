<?php
use App\Services\RiwayatService;
?>
<h1>Status &amp; Riwayat</h1>

<div class="tabs">
    <a class="tab" href="<?= e(url('/status')) ?>">Status Berjalan</a>
    <a class="tab aktif" href="<?= e(url('/status/riwayat')) ?>">Riwayat Transaksi</a>
</div>

<?php if ($daftar === []): ?>
    <div class="card">Belum ada riwayat transaksi.</div>
<?php else: ?>
    <div class="card">
        <table>
            <thead>
            <tr>
                <th>Jenis</th>
                <th>Item</th>
                <th>Jadwal</th>
                <th>Status</th>
                <th>Biaya</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($daftar as $baris): ?>
                <tr>
                    <td><?= $baris['jenis'] === 'alat' ? 'Alat' : 'Ruangan' ?></td>
                    <td><?= e($baris['item'] ?? '-') ?></td>
                    <td>
                        <?= e(date('d-m-Y', strtotime((string) $baris['tgl_pinjam']))) ?>
                        <?php if ($baris['jenis'] === 'ruangan'): ?>
                            <br><span class="muted">
                                <?= e(substr((string) $baris['jam_mulai'], 0, 5)) ?>–<?= e(substr((string) $baris['jam_selesai'], 0, 5)) ?>
                            </span>
                        <?php else: ?>
                            <br><span class="muted">
                                Kembali: <?= e(date('d-m-Y', strtotime((string) $baris['tgl_selesai']))) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-<?= e($baris['status']) ?>">
                            <?= e(RiwayatService::labelStatus((string) $baris['status'])) ?>
                        </span>
                        <?php if ($baris['status'] === 'ditolak' && !empty($baris['alasan_penolakan'])): ?>
                            <br><span class="muted">Alasan: <?= e($baris['alasan_penolakan']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= e(rupiah((float) $baris['total_biaya'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
