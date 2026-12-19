
<h1><?= e($title ?? 'Katalog Alat') ?></h1>

<p>Silakan pilih alat dan jumlah yang ingin dipinjam.</p>

<?php if ($pesan = flash('success')): ?>
    <div class="alert success"><?= e($pesan) ?></div>
<?php endif; ?>

<?php if ($pesan = flash('error')): ?>
    <div class="alert error"><?= e($pesan) ?></div>
<?php endif; ?>

<?php foreach (errors() as $daftarError): ?>
    <?php foreach ((array) $daftarError as $pesanError): ?>
        <div class="alert error"><?= e($pesanError) ?></div>
    <?php endforeach; ?>
<?php endforeach; ?>

<?php if ($daftarAlat === []): ?>
    <div class="card">
        Belum ada alat yang tersedia di katalog.
    </div>
<?php else: ?>
    <form method="POST" action="<?= e(url('/alat/pinjam')) ?>">
        <?= csrf_field() ?>

        <div class="card">
            <h2>Daftar Alat</h2>

            <div class="table-responsive">
                <table>
                    <thead>
                    <tr>
                        <th>Nama Alat</th>
                        <th>Deskripsi</th>
                        <th>Stok Tersedia</th>
                        <th>Kondisi</th>
                        <th>Jumlah Pinjam</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($daftarAlat as $alat): ?>
                        <tr>
                            <td><?= e($alat['nama_alat']) ?></td>
                            <td><?= e($alat['deskripsi'] ?? '-') ?></td>
                            <td><?= e($alat['jumlah_tersedia']) ?></td>
                            <td><?= e(ucfirst((string) $alat['kondisi'])) ?></td>
                            <td>
                                <?php if (
                                    (int) $alat['jumlah_tersedia'] > 0
                                    && $alat['kondisi'] === 'baik'
                                ): ?>
                                    <input
                                        type="number"
                                        name="detail[<?= e($alat['id_alat']) ?>]"
                                        min="0"
                                        max="<?= e($alat['jumlah_tersedia']) ?>"
                                        value="0"
                                    >
                                <?php else: ?>
                                    <span class="muted">Tidak tersedia</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2>Informasi Peminjaman</h2>

            <div class="form-group">
                <label for="tgl_pinjam">Tanggal Pinjam</label>
                <input
                    type="date"
                    id="tgl_pinjam"
                    name="tgl_pinjam"
                    min="<?= e(date('Y-m-d')) ?>"
                    value="<?= e(old('tgl_pinjam')) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tgl_kembali_rencana">Tanggal Rencana Kembali</label>
                <input
                    type="date"
                    id="tgl_kembali_rencana"
                    name="tgl_kembali_rencana"
                    min="<?= e(date('Y-m-d')) ?>"
                    value="<?= e(old('tgl_kembali_rencana')) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="keperluan">Keperluan Peminjaman</label>
                <textarea
                    id="keperluan"
                    name="keperluan"
                    rows="4"
                    required
                ><?= e(old('keperluan')) ?></textarea>
            </div>

            <button type="submit" class="btn">
                Ajukan Peminjaman
            </button>
        </div>
    </form>
<?php endif; ?>
