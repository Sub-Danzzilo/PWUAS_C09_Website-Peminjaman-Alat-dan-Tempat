<?php

declare(strict_types=1);

?>

<div class="page-header">
    <div>
        <h1>Permohonan Peminjaman</h1>
        <p>Daftar permohonan peminjaman alat dan ruangan yang menunggu persetujuan.</p>
    </div>
</div>

<section class="content-section">
    <h2>Permohonan Peminjaman Alat</h2>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Peminjam</th>
                    <th>NIM</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($alat)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">
                            Belum ada permohonan peminjaman alat.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($alat as $index => $item): ?>
                        <tr>
                            <td><?= e((string) ($index + 1)) ?></td>
                            <td><?= e($item['nama_peminjam']) ?></td>
                            <td><?= e($item['nomor_induk'] ?? '-') ?></td>
                            <td><?= e($item['tgl_pinjam']) ?></td>
                            <td><?= e($item['tgl_kembali_rencana']) ?></td>
                            <td><?= e($item['keperluan']) ?></td>
                            <td><?= e(ucfirst($item['status'])) ?></td>
                            <td>
                                <a href="<?= e(url(
                                    '/admin/permohonan/alat/' . $item['id_pinjam_alat']
                                )) ?>">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="content-section">
    <h2>Permohonan Peminjaman Ruangan</h2>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Peminjam</th>
                    <th>NIM</th>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Jenis Hari</th>
                    <th>Total Biaya</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($ruangan)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">
                            Belum ada permohonan peminjaman ruangan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($ruangan as $index => $item): ?>
                        <tr>
                            <td><?= e((string) ($index + 1)) ?></td>
                            <td><?= e($item['nama_peminjam']) ?></td>
                            <td><?= e($item['nomor_induk'] ?? '-') ?></td>
                            <td><?= e($item['nama_ruangan']) ?></td>
                            <td><?= e($item['tgl_pinjam']) ?></td>
                            <td>
                                <?= e($item['jam_mulai']) ?>
                                -
                                <?= e($item['jam_selesai']) ?>
                            </td>
                            <td>
                                <?= e(ucfirst(str_replace(
                                    '_',
                                    ' ',
                                    $item['jenis_hari']
                                ))) ?>
                            </td>
                            <td><?= e(rupiah((float) $item['total_biaya'])) ?></td>
                            <td>
                                <a href="<?= e(url(
                                    '/admin/permohonan/ruangan/' . $item['id_pinjam_ruangan']
                                )) ?>">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
