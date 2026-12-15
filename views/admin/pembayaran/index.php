<?php
use App\Services\RiwayatService;
?>
<h1><?= e($title ?? 'Verifikasi Pembayaran') ?></h1>

<?php if ($daftar === []): ?>
    <div class="card">Belum ada bukti pembayaran yang diunggah.</div>
<?php else: ?>
    <div class="card">
        <table>
            <thead>
            <tr>
                <th>Mahasiswa</th>
                <th>Ruangan</th>
                <th>Jadwal</th>
                <th>Nominal</th>
                <th>Bukti</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($daftar as $baris): ?>
                <tr>
                    <td><?= e($baris['nama_pengguna']) ?></td>
                    <td><?= e($baris['nama_ruangan']) ?></td>
                    <td>
                        <?= e(date('d-m-Y', strtotime((string) $baris['tgl_pinjam']))) ?>
                        <br><span class="muted">
                            <?= e(substr((string) $baris['jam_mulai'], 0, 5)) ?>–<?= e(substr((string) $baris['jam_selesai'], 0, 5)) ?>
                        </span>
                    </td>
                    <td>
                        <?= e(rupiah((float) $baris['jumlah_bayar'])) ?>
                        <br><span class="muted">Tagihan: <?= e(rupiah((float) $baris['total_biaya'])) ?></span>
                    </td>
                    <td>
                        <a href="<?= e(url('/berkas/' . $baris['bukti_pembayaran'])) ?>" target="_blank" rel="noopener">Lihat bukti</a>
                    </td>
                    <td>
                        <span class="badge badge-<?= e($baris['status_verifikasi']) ?>">
                            <?= e(RiwayatService::labelStatus((string) $baris['status_verifikasi'])) ?>
                        </span>
                        <?php if (!empty($baris['tgl_verifikasi'])): ?>
                            <br><span class="muted">
                                <?= e(date('d-m-Y H:i', strtotime((string) $baris['tgl_verifikasi']))) ?>
                            </span>
                        <?php endif; ?>
                        <?php if ($baris['status_verifikasi'] === 'tidak_valid' && !empty($baris['alasan_tidak_valid'])): ?>
                            <br><span class="muted">Alasan: <?= e($baris['alasan_tidak_valid']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($baris['status_verifikasi'] === 'menunggu'): ?>
                            <div class="aksi">
                                <form method="post" action="<?= e(url('/admin/pembayaran/' . $baris['id_pembayaran'] . '/valid')) ?>"
                                      data-confirm="Tandai pembayaran ini valid dan ubah status peminjaman menjadi lunas?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-kecil">Valid</button>
                                </form>
                                <form method="post" action="<?= e(url('/admin/pembayaran/' . $baris['id_pembayaran'] . '/tidak-valid')) ?>">
                                    <?= csrf_field() ?>
                                    <textarea name="alasan_tidak_valid" maxlength="500" required
                                              placeholder="Alasan tidak valid (wajib)"></textarea>
                                    <button type="submit" class="btn-kecil btn-merah">Tidak Valid</button>
                                </form>
                            </div>
                        <?php else: ?>
                            <span class="muted">Sudah diverifikasi</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
