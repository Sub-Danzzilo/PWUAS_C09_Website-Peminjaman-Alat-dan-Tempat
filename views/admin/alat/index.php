<h1><?= e($title ?? 'Data Alat') ?></h1>

<p>
    <a class="btn" href="<?= e(url('/admin/alat/tambah')) ?>">Tambah Alat</a>
</p>

<div class="card">
    <?php if ($daftarAlat === []): ?>
        <p>Belum ada data alat.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th scope="col">Nama Alat</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Jumlah Total</th>
                    <th scope="col">Tersedia</th>
                    <th scope="col">Kondisi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarAlat as $alat): ?>
                    <tr>
                        <td><?= e($alat['nama_alat']) ?></td>
                        <td><?= e($alat['deskripsi'] ?: '—') ?></td>
                        <td><?= e($alat['jumlah_total']) ?></td>
                        <td><?= e($alat['jumlah_tersedia']) ?></td>
                        <td><?= e(ucfirst($alat['kondisi'])) ?></td>
                        <td>
                            <div class="aksi-alat">
                                <a class="btn" href="<?= e(url('/admin/alat/' . $alat['id_alat'] . '/ubah')) ?>">
                                    Ubah
                                </a>

                                <form method="post"
                                      action="<?= e(url('/admin/alat/' . $alat['id_alat'] . '/hapus')) ?>"
                                      onsubmit="return confirm('Hapus alat ini dari daftar?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>