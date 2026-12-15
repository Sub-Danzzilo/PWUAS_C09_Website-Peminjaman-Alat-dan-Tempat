<?php
use App\Services\RiwayatService;

$opsiStatus = [
    'menunggu' => 'Menunggu',
    'disetujui' => 'Disetujui',
    'ditolak' => 'Ditolak',
    'dipinjam' => 'Dipinjam',
    'dikembalikan' => 'Dikembalikan',
    'menunggu_pembayaran' => 'Menunggu Pembayaran',
    'lunas' => 'Lunas',
    'selesai' => 'Selesai',
];
?>
<h1><?= e($title ?? 'Riwayat Transaksi') ?></h1>

<div class="card">
    <form method="get" action="<?= e(url('/admin/riwayat')) ?>" class="filter-bar">
        <div class="grup">
            <label for="jenis">Jenis</label>
            <select id="jenis" name="jenis">
                <option value="">Semua</option>
                <option value="alat" <?= $filterJenis === 'alat' ? 'selected' : '' ?>>Alat</option>
                <option value="ruangan" <?= $filterJenis === 'ruangan' ? 'selected' : '' ?>>Ruangan</option>
            </select>
        </div>
        <div class="grup">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua</option>
                <?php foreach ($opsiStatus as $nilai => $label): ?>
                    <option value="<?= e($nilai) ?>" <?= $filterStatus === $nilai ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button type="submit">Terapkan</button>
            <a class="btn btn-sekunder" href="<?= e(url('/admin/riwayat')) ?>">Reset</a>
        </div>
    </form>
</div>

<?php if ($daftar === []): ?>
    <div class="card">Belum ada transaksi untuk ditampilkan.</div>
<?php else: ?>
    <div class="card">
        <table>
            <thead>
            <tr>
                <th>Tanggal Pengajuan</th>
                <th>Jenis</th>
                <th>Mahasiswa</th>
                <th>Item</th>
                <th>Jadwal</th>
                <th>Status</th>
                <th>Biaya</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($daftar as $baris): ?>
                <tr>
                    <td><?= e(date('d-m-Y H:i', strtotime((string) $baris['tgl_pengajuan']))) ?></td>
                    <td><?= $baris['jenis'] === 'alat' ? 'Alat' : 'Ruangan' ?></td>
                    <td><?= e($baris['nama_pengguna']) ?></td>
                    <td><?= e($baris['item'] ?? '-') ?></td>
                    <td>
                        <?= e(date('d-m-Y', strtotime((string) $baris['tgl_pinjam']))) ?>
                        <?php if ($baris['jenis'] === 'ruangan'): ?>
                            <br><span class="muted">
                                <?= e(substr((string) $baris['jam_mulai'], 0, 5)) ?>–<?= e(substr((string) $baris['jam_selesai'], 0, 5)) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-<?= e($baris['status']) ?>">
                            <?= e(RiwayatService::labelStatus((string) $baris['status'])) ?>
                        </span>
                        <?php if ($baris['jenis'] === 'ruangan' && !empty($baris['status_verifikasi'])): ?>
                            <br><span class="muted">
                                Pembayaran: <?= e(RiwayatService::labelStatus((string) $baris['status_verifikasi'])) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td><?= e(rupiah((float) $baris['total_biaya'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
