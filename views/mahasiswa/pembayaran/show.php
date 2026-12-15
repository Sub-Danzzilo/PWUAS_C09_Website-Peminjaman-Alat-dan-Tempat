<?php
$nominalLama = old('jumlah_bayar');
$nominalAwal = $nominalLama !== '' ? $nominalLama : number_format((float) $pinjam['total_biaya'], 0, '.', '');
?>
<h1><?= e($title ?? 'Pembayaran Ruangan') ?></h1>

<div class="card">
    <h2>Rincian Peminjaman</h2>
    <dl class="ringkasan">
        <div>
            <dt>Ruangan</dt>
            <dd><?= e($pinjam['nama_ruangan']) ?></dd>
        </div>
        <div>
            <dt>Tanggal</dt>
            <dd><?= e(date('d-m-Y', strtotime((string) $pinjam['tgl_pinjam']))) ?></dd>
        </div>
        <div>
            <dt>Jam</dt>
            <dd><?= e(substr((string) $pinjam['jam_mulai'], 0, 5)) ?>–<?= e(substr((string) $pinjam['jam_selesai'], 0, 5)) ?></dd>
        </div>
        <div>
            <dt>Jenis Hari</dt>
            <dd><?= $pinjam['jenis_hari'] === 'akhir_pekan' ? 'Akhir Pekan' : 'Hari Kerja' ?></dd>
        </div>
        <div>
            <dt>Keperluan</dt>
            <dd><?= e($pinjam['keperluan']) ?></dd>
        </div>
        <div>
            <dt>Total Biaya</dt>
            <dd><?= e(rupiah((float) $pinjam['total_biaya'])) ?></dd>
        </div>
    </dl>
</div>

<?php if (($pinjam['status_verifikasi'] ?? null) === 'tidak_valid'): ?>
    <div class="alert error">
        Bukti pembayaran sebelumnya tidak valid.
        <?php if (!empty($pinjam['alasan_tidak_valid'])): ?>
            Alasan dari admin: <?= e($pinjam['alasan_tidak_valid']) ?>
        <?php endif; ?>
        Silakan unggah ulang bukti pembayaran yang sesuai.
    </div>
<?php endif; ?>

<div class="card">
    <h2>Unggah Bukti Pembayaran</h2>
    <p class="muted">
        Pembayaran dilakukan di luar sistem. Unggah bukti pembayaran dengan nominal
        yang sama dengan total biaya (<?= e(rupiah((float) $pinjam['total_biaya'])) ?>).
        Format berkas: PDF, JPG, atau PNG, maksimal 5 MB.
    </p>

    <?php if (!empty($pinjam['bukti_pembayaran'])): ?>
        <p class="muted">
            Bukti sebelumnya:
            <a href="<?= e(url('/berkas/' . $pinjam['bukti_pembayaran'])) ?>" target="_blank" rel="noopener">lihat berkas</a>
        </p>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/pembayaran/' . $pinjam['id_pinjam_ruangan'])) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <label for="jumlah_bayar">Nominal yang Dibayar (Rp)</label>
        <input type="number" id="jumlah_bayar" name="jumlah_bayar" min="1" step="0.01"
               value="<?= e($nominalAwal) ?>" required>
        <?php foreach (errors('jumlah_bayar') as $pesan): ?>
            <span class="error-teks"><?= e($pesan) ?></span>
        <?php endforeach; ?>

        <label for="bukti_pembayaran">Bukti Pembayaran</label>
        <input type="file" id="bukti_pembayaran" name="bukti_pembayaran" accept=".pdf,.jpg,.jpeg,.png" required>
        <?php foreach (errors('bukti_pembayaran') as $pesan): ?>
            <span class="error-teks"><?= e($pesan) ?></span>
        <?php endforeach; ?>

        <p>
            <button type="submit">Unggah Bukti</button>
            <a class="btn btn-sekunder" href="<?= e(url('/status')) ?>">Kembali</a>
        </p>
    </form>
</div>
