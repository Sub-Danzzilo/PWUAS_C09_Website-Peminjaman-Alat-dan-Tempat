<?php

declare(strict_types=1);

?>

<div class="page-header">
    <div>
        <h1>Detail Permohonan</h1>
        <p>Periksa informasi permohonan sebelum memberikan keputusan.</p>
    </div>
</div>

<section class="content-section">
    <h2>Informasi Peminjam</h2>

    <table>
        <tbody>
            <tr>
                <th>Nama</th>
                <td><?= e($permohonan['nama_peminjam']) ?></td>
            </tr>
            <tr>
                <th>NIM</th>
                <td><?= e($permohonan['nomor_induk'] ?? '-') ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= e($permohonan['email'] ?? '-') ?></td>
            </tr>
            <tr>
                <th>No. Telepon</th>
                <td><?= e($permohonan['no_telepon'] ?? '-') ?></td>
            </tr>
            <tr>
                <th>Tanggal Pengajuan</th>
                <td><?= e($permohonan['tgl_pengajuan']) ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><?= e(ucfirst($permohonan['status'])) ?></td>
            </tr>
        </tbody>
    </table>
</section>

<?php if ($jenis === 'alat'): ?>
    <section class="content-section">
        <h2>Informasi Peminjaman Alat</h2>

        <table>
            <tbody>
                <tr>
                    <th>Tanggal Pinjam</th>
                    <td><?= e($permohonan['tgl_pinjam']) ?></td>
                </tr>
                <tr>
                    <th>Rencana Pengembalian</th>
                    <td><?= e($permohonan['tgl_kembali_rencana']) ?></td>
                </tr>
                <tr>
                    <th>Keperluan</th>
                    <td><?= e($permohonan['keperluan']) ?></td>
                </tr>
            </tbody>
        </table>

        <h3>Daftar Alat</h3>

        <?php if (empty($detail)): ?>
            <p>Tidak ada detail alat pada permohonan ini.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Alat</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detail as $index => $item): ?>
                        <tr>
                            <td><?= e((string) ($index + 1)) ?></td>
                            <td><?= e($item['nama_alat']) ?></td>
                            <td><?= e((string) $item['jumlah']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </section>
<?php else: ?>
    <section class="content-section">
        <h2>Informasi Peminjaman Ruangan</h2>

        <table>
            <tbody>
                <tr>
                    <th>Nama Ruangan</th>
                    <td><?= e($permohonan['nama_ruangan']) ?></td>
                </tr>
                <tr>
                    <th>Kapasitas</th>
                    <td><?= e((string) $permohonan['kapasitas']) ?> orang</td>
                </tr>
                <tr>
                    <th>Tanggal Peminjaman</th>
                    <td><?= e($permohonan['tgl_pinjam']) ?></td>
                </tr>
                <tr>
                    <th>Jam Mulai</th>
                    <td><?= e($permohonan['jam_mulai']) ?></td>
                </tr>
                <tr>
                    <th>Jam Selesai</th>
                    <td><?= e($permohonan['jam_selesai']) ?></td>
                </tr>
                <tr>
                    <th>Jenis Hari</th>
                    <td><?= e(ucfirst(str_replace('_', ' ', $permohonan['jenis_hari']))) ?></td>
                </tr>
                <tr>
                    <th>Total Biaya</th>
                    <td><?= e(rupiah((float) $permohonan['total_biaya'])) ?></td>
                </tr>
                <tr>
                    <th>Keperluan</th>
                    <td><?= e($permohonan['keperluan']) ?></td>
                </tr>
                <tr>
                    <th>Surat Peminjaman</th>
                    <td>
                        <?php if (!empty($permohonan['file_surat'])): ?>
                            <a
                                href="<?= e(url('/berkas/' . $permohonan['file_surat'])) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Lihat Surat
                            </a>
                        <?php else: ?>
                            Tidak ada surat.
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </section>
<?php endif; ?>

<?php if ($permohonan['status'] === 'menunggu'): ?>
    <section class="content-section">
        <h2>Keputusan Permohonan</h2>

        <form
            action="<?= e(url(
                '/admin/permohonan/' . $jenis . '/' .
                ($jenis === 'alat'
                    ? $permohonan['id_pinjam_alat']
                    : $permohonan['id_pinjam_ruangan']) .
                '/setujui'
            )) ?>"
            method="POST"
        >
            <?= csrf_field() ?>

            <button type="submit">
                Setujui Permohonan
            </button>
        </form>

        <form
            action="<?= e(url(
                '/admin/permohonan/' . $jenis . '/' .
                ($jenis === 'alat'
                    ? $permohonan['id_pinjam_alat']
                    : $permohonan['id_pinjam_ruangan']) .
                '/tolak'
            )) ?>"
            method="POST"
        >
            <?= csrf_field() ?>

            <label for="alasan_penolakan">
                Alasan Penolakan
            </label>

            <textarea
                id="alasan_penolakan"
                name="alasan_penolakan"
                rows="4"
                required
            ></textarea>

            <button type="submit">
                Tolak Permohonan
            </button>
        </form>
    </section>
<?php else: ?>
    <section class="content-section">
        <p>Permohonan ini sudah diproses dan tidak dapat diputuskan kembali.</p>
    </section>
<?php endif; ?>

<p>
    <a href="<?= e(url('/admin/permohonan')) ?>">
        Kembali ke Daftar Permohonan
    </a>
</p>