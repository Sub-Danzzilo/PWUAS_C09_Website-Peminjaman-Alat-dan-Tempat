<?php

declare(strict_types=1);

?>

<div class="page-header">
    <div>
        <h1><?= e($title ?? 'Penyerahan dan Pengembalian') ?></h1>
        <p>
            Kelola penyerahan alat, penerimaan pengembalian alat,
            dan penyelesaian peminjaman ruangan.
        </p>
    </div>
</div>

<section class="content-section">
    <h2>Penyerahan dan Pengembalian Alat</h2>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Peminjam</th>
                    <th>NIM</th>
                    <th>Daftar Alat dan Stok</th>
                    <th>Tanggal Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($alat)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">
                            Belum ada peminjaman alat yang menunggu
                            penyerahan atau pengembalian.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($alat as $index => $item): ?>
                        <tr>
                            <td><?= e((string) ($index + 1)) ?></td>
                            <td><?= e($item['nama_peminjam']) ?></td>
                            <td><?= e($item['nomor_induk'] ?? '-') ?></td>
                            <td><?= e($item['daftar_alat'] ?? '-') ?></td>
                            <td><?= e($item['tgl_pinjam']) ?></td>
                            <td><?= e($item['tgl_kembali_rencana']) ?></td>
                            <td><?= e(ucfirst($item['status'])) ?></td>
                            <td>
                                <?php if ($item['status'] === 'disetujui'): ?>
                                    <form
                                        action="<?= e(url(
                                            '/admin/pengembalian/' .
                                            $item['id_pinjam_alat'] .
                                            '/serahkan'
                                        )) ?>"
                                        method="POST"
                                    >
                                        <?= csrf_field() ?>

                                        <button type="submit">
                                            Serahkan Alat
                                        </button>
                                    </form>

                                <?php elseif ($item['status'] === 'dipinjam'): ?>
                                    <form
                                        action="<?= e(url(
                                            '/admin/pengembalian/' .
                                            $item['id_pinjam_alat'] .
                                            '/kembalikan'
                                        )) ?>"
                                        method="POST"
                                    >
                                        <?= csrf_field() ?>

                                        <button type="submit">
                                            Terima Pengembalian
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="content-section">
    <h2>Penyelesaian Peminjaman Ruangan</h2>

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
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($ruangan)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">
                            Belum ada peminjaman ruangan yang perlu diselesaikan.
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
                                <?= e(rupiah((float) $item['total_biaya'])) ?>
                            </td>
                            <td><?= e(ucfirst($item['status'])) ?></td>
                            <td>
                                <form
                                    action="<?= e(url(
                                        '/admin/ruangan-selesai/' .
                                        $item['id_pinjam_ruangan']
                                    )) ?>"
                                    method="POST"
                                >
                                    <?= csrf_field() ?>

                                    <button type="submit">
                                        Selesaikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
