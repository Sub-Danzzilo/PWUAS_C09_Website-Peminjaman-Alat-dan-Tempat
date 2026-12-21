<?php

declare(strict_types=1);

$daftarError = errors();
?>

<style>
    .alat-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .alat-hero {
        padding: 28px;
        border-radius: 18px;
        color: #fff;
        background: linear-gradient(120deg, #0b3d91, #2563eb);
    }

    .alat-hero h1 {
        margin: 0 0 8px;
        color: #fff;
    }

    .alat-hero p {
        margin: 0;
        color: #e8f0fb;
    }

    .alat-section {
        padding: 24px;
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 16px;
    }

    .alat-section h2 {
        margin-top: 0;
        color: #0b3d91;
    }

    .alat-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .alat-card {
        padding: 18px;
        border: 1px solid #e1e8f2;
        border-radius: 14px;
        background: #fbfdff;
    }

    .alat-card h3 {
        margin: 0 0 8px;
        color: #173b72;
    }

    .alat-card p {
        margin: 6px 0;
        color: #596579;
    }

    .alat-stok {
        display: inline-block;
        margin: 8px 0;
        padding: 5px 10px;
        border-radius: 20px;
        background: #e8f0fb;
        color: #0b3d91;
        font-size: 13px;
        font-weight: 600;
    }

    .alat-stok.habis,
    .alat-stok.tidak-layak {
        background: #fee2e2;
        color: #b91c1c;
    }

    .alat-card label,
    .alat-form label {
        display: block;
        margin: 12px 0 6px;
        font-weight: 600;
        color: #27364b;
    }

    .alat-card input,
    .alat-form input,
    .alat-form textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font: inherit;
    }

    .alat-card input:focus,
    .alat-form input:focus,
    .alat-form textarea:focus {
        outline: 2px solid #bfdbfe;
        border-color: #2563eb;
    }

    .alat-card input:disabled {
        background: #e2e8f0;
        cursor: not-allowed;
    }

    .alat-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .alat-form textarea {
        min-height: 100px;
        resize: vertical;
    }

    .alat-submit {
        margin-top: 20px;
        padding: 12px 22px;
        border: 0;
        border-radius: 9px;
        background: #0b3d91;
        color: #fff;
        font: inherit;
        font-weight: 600;
        cursor: pointer;
    }

    .alat-submit:hover {
        background: #164fa8;
    }

    .alat-submit:disabled {
        background: #94a3b8;
        cursor: not-allowed;
    }

    .alat-empty {
        padding: 24px;
        text-align: center;
        color: #64748b;
        background: #f8fafc;
        border-radius: 12px;
    }

    .alat-errors {
        padding: 14px 18px;
        border-radius: 10px;
        color: #991b1b;
        background: #fee2e2;
    }

    @media (max-width: 850px) {
        .alat-grid,
        .alat-form-grid {
            grid-template-columns: 1fr;
        }

        .alat-section,
        .alat-hero {
            padding: 18px;
        }
    }
</style>

<div class="alat-page">
    <section class="alat-hero">
        <h1><?= e($title ?? 'Katalog Alat') ?></h1>
        <p>
            Silakan pilih alat dan jumlah yang ingin dipinjam.
            Pastikan stok tersedia dan kondisi alat baik sebelum
            mengajukan peminjaman.
        </p>
    </section>

    <?php if (!empty($daftarError)): ?>
        <div class="alat-errors">
            <strong>Pengajuan belum berhasil:</strong>
            <ul>
                <?php foreach ($daftarError as $pesan): ?>
                    <li><?= e($pesan) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= e(url('/alat/pinjam')) ?>" method="POST">
        <?= csrf_field() ?>

        <section class="alat-section">
            <h2>Daftar Alat</h2>

            <?php if (empty($alat)): ?>
                <div class="alat-empty">
                    Belum ada alat yang tersedia di katalog.
                </div>
            <?php else: ?>
                <div class="alat-grid">
                    <?php foreach ($alat as $item): ?>
                        <?php
                        $stokHabis = (int) $item['jumlah_tersedia'] < 1;
                        $kondisiBaik = $item['kondisi'] === 'baik';
                        $tidakDapatDipinjam = $stokHabis || !$kondisiBaik;
                        ?>

                        <article class="alat-card">
                            <h3><?= e($item['nama_alat']) ?></h3>

                            <p>
                                <?= e($item['deskripsi'] ?: 'Tidak ada deskripsi.') ?>
                            </p>

                            <span class="alat-stok <?= $stokHabis ? 'habis' : '' ?>">
                                Stok tersedia:
                                <?= (int) $item['jumlah_tersedia'] ?>
                            </span>

                            <p>
                                Kondisi:
                                <?= e($item['kondisi']) ?>
                            </p>

                            <?php if (!$kondisiBaik): ?>
                                <span class="alat-stok tidak-layak">
                                    Tidak dapat dipinjam
                                </span>
                            <?php endif; ?>

                            <label for="jumlah-<?= (int) $item['id_alat'] ?>">
                                Jumlah yang ingin dipinjam
                            </label>

                            <input
                                type="number"
                                id="jumlah-<?= (int) $item['id_alat'] ?>"
                                name="detail[<?= (int) $item['id_alat'] ?>]"
                                min="0"
                                max="<?= (int) $item['jumlah_tersedia'] ?>"
                                value="0"
                                <?= $tidakDapatDipinjam ? 'disabled' : '' ?>
                            >
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <?php if (!empty($alat)): ?>
            <section class="alat-section" style="margin-top: 22px;">
                <h2>Form Peminjaman</h2>

                <div class="alat-form">
                    <div class="alat-form-grid">
                        <div>
                            <label for="tgl_pinjam">Tanggal Peminjaman</label>
                            <input
                                type="date"
                                id="tgl_pinjam"
                                name="tgl_pinjam"
                                min="<?= e(date('Y-m-d')) ?>"
                                value="<?= e(old('tgl_pinjam', '')) ?>"
                                required
                            >
                        </div>

                        <div>
                            <label for="tgl_kembali_rencana">
                                Tanggal Pengembalian
                            </label>
                            <input
                                type="date"
                                id="tgl_kembali_rencana"
                                name="tgl_kembali_rencana"
                                value="<?= e(old('tgl_kembali_rencana', '')) ?>"
                                required
                            >
                        </div>
                    </div>

                    <label for="keperluan">Keperluan Peminjaman</label>
                    <textarea
                        id="keperluan"
                        name="keperluan"
                        placeholder="Jelaskan keperluan peminjaman alat..."
                        required
                    ><?= e(old('keperluan', '')) ?></textarea>

                    <button type="submit" class="alat-submit">
                        Ajukan Peminjaman
                    </button>
                </div>
            </section>
        <?php endif; ?>
    </form>
</div>
