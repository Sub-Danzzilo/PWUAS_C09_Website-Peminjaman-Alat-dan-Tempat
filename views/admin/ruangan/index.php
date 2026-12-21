<h1><?= e($title ?? 'Data Ruangan') ?></h1>

<p>
    <a class="btn" href="<?= e(url('/admin/ruangan/tambah')) ?>">Tambah Ruangan</a>
</p>

<div class="card">
    <?php if ($daftarRuangan === []): ?>
        <p>Belum ada data ruangan.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th scope="col">Nama Ruangan</th>
                    <th scope="col">Kapasitas</th>
                    <th scope="col">Tarif Akhir Pekan</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarRuangan as $ruangan): ?>
                    <tr>
                        <td><?= e($ruangan['nama_ruangan']) ?></td>
                        <td><?= e($ruangan['kapasitas']) ?> orang</td>
                        <td><?= e(rupiah($ruangan['tarif_akhir_pekan'])) ?></td>
                        <td><?= e(ucfirst($ruangan['status'])) ?></td>
                        <td>
                            <div class="aksi-alat">
                                <a class="btn"
                                   href="<?= e(url('/admin/ruangan/' . $ruangan['id_ruangan'] . '/ubah')) ?>">
                                    Ubah
                                </a>

                                <form method="post"
                                      action="<?= e(url('/admin/ruangan/' . $ruangan['id_ruangan'] . '/hapus')) ?>"
                                      onsubmit="return confirm('Hapus ruangan ini beserta fasilitasnya?')">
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