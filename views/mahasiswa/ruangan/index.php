
<?php

$daftarError = errors();
$idRuanganLama = old('id_ruangan');
$kolomForm = ['tgl_pinjam', 'jam_mulai', 'jam_selesai', 'keperluan'];
$galatUmum = array_diff_key($daftarError, array_flip($kolomForm));
?>

<style>
    .katalog-ruangan {
        max-width: 1200px;
        margin: 0 auto;
    }

    .katalog-header {
        margin-bottom: 24px;
    }

    .katalog-header h1 {
        margin: 0 0 8px;
        color: #0b3d91;
        font-size: 1.8rem;
    }

    .katalog-header p {
        color: #64748b;
        margin: 0;
        line-height: 1.6;
    }

    .room-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        align-items: start;
    }

    .room-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .05);
        transition: transform .2s, box-shadow .2s;
    }

    .room-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, .09);
    }

    .room-card-header {
        padding: 20px;
        background: linear-gradient(135deg, #0b3d91, #2563eb);
        color: #fff;
    }

    .room-card-header h2 {
        margin: 0 0 12px;
        font-size: 1.25rem;
    }

    .room-status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 700;
        background: #dcfce7;
        color: #166534;
    }

    .room-status.tidak-tersedia {
        background: #fee2e2;
        color: #991b1b;
    }

    .room-card-body {
        padding: 20px;
    }

    .room-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 20px;
    }

    .room-info-box {
        background: #f1f5f9;
        border-radius: 9px;
        padding: 12px;
    }

    .room-info-label {
        display: block;
        color: #64748b;
        font-size: .78rem;
        margin-bottom: 5px;
    }

    .room-info-value {
        display: block;
        color: #1e293b;
        font-size: .95rem;
        font-weight: 700;
    }

    .room-facilities {
        margin-bottom: 20px;
    }

    .room-facilities h3 {
        font-size: .95rem;
        margin: 0 0 10px;
        color: #1e293b;
    }

    .facility-list {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .facility-list li {
        padding: 6px 10px;
        border-radius: 7px;
        background: #e8f0fb;
        color: #0b3d91;
        font-size: .8rem;
        font-weight: 600;
    }

    .room-no-facility {
        color: #94a3b8;
        font-size: .85rem;
    }

    .room-form {
        border-top: 1px solid #e2e8f0;
        padding-top: 16px;
    }

    .room-form summary {
        cursor: pointer;
        display: block;
        text-align: center;
        padding: 11px 16px;
        border-radius: 8px;
        background: #0b3d91;
        color: #fff;
        font-weight: 600;
        list-style: none;
        transition: background .2s;
    }

    .room-form summary::-webkit-details-marker {
        display: none;
    }

    .room-form summary:hover {
        background: #164eaa;
    }

    .room-form[open] summary {
        margin-bottom: 16px;
    }

    .room-form-content {
        padding: 16px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .room-form-content h3 {
        margin: 0 0 12px;
        color: #0b3d91;
        font-size: 1rem;
    }

    .room-form-content label {
        display: block;
        margin: 12px 0 5px;
        font-size: .88rem;
        font-weight: 600;
        color: #334155;
    }

    .room-form-content input,
    .room-form-content textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        font: inherit;
    }

    .room-form-content textarea {
        min-height: 90px;
        resize: vertical;
    }

    .room-form-content input:focus,
    .room-form-content textarea:focus {
        outline: 2px solid #bfdbfe;
        border-color: #2563eb;
    }

    .room-form-content .room-submit {
        width: 100%;
        margin-top: 18px;
        padding: 11px;
        border: none;
        border-radius: 8px;
        background: #0b3d91;
        color: #fff;
        font: inherit;
        font-weight: 600;
        cursor: pointer;
    }

    .room-form-content .room-submit:hover {
        background: #164eaa;
    }

    .room-disabled {
        padding: 12px;
        text-align: center;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
        font-size: .88rem;
    }

    .room-error {
        padding: 14px 16px;
        margin-bottom: 20px;
        border: 1px solid #fecaca;
        border-radius: 9px;
        background: #fef2f2;
        color: #991b1b;
    }

    .room-empty {
        padding: 35px 20px;
        text-align: center;
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        color: #64748b;
    }

    @media (max-width: 850px) {
        .room-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="katalog-ruangan">

    <header class="katalog-header">
        <h1><?= e($title ?? 'Katalog Ruangan') ?></h1>
        <p>
            Temukan ruangan yang sesuai dengan kebutuhanmu.
            Pilih ruangan yang tersedia, kemudian lengkapi formulir pengajuan.
        </p>
    </header>

    <?php if ($galatUmum !== []): ?>
        <div class="room-error">
            <strong>Pengajuan belum berhasil.</strong>

            <?php foreach ($galatUmum as $pesan): ?>
                <?php foreach ((array) $pesan as $itemError): ?>
                    <p><?= e($itemError) ?></p>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($ruangan)): ?>

        <div class="room-empty">
            <h3>Belum Ada Data Ruangan</h3>
            <p>Data ruangan belum tersedia saat ini.</p>
        </div>

    <?php else: ?>

        <div class="room-grid">

            <?php foreach ($ruangan as $item): ?>

                <?php
                $formIni = $idRuanganLama !== '' && $idRuanganLama === (string) $item['id_ruangan'];
                $galatFormIni = $formIni
                    ? array_intersect_key($daftarError, array_flip($kolomForm))
                    : [];
                $nilaiForm = static fn (string $kolom): string => $formIni ? old($kolom) : '';
                ?>

                <article class="room-card">

                    <div class="room-card-header">
                        <h2><?= e($item['nama_ruangan']) ?></h2>

                        <?php if ($item['status'] === 'tersedia'): ?>
                            <span class="room-status">
                                Tersedia
                            </span>
                        <?php else: ?>
                            <span class="room-status tidak-tersedia">
                                <?= e(ucfirst($item['status'])) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="room-card-body">

                        <div class="room-info-grid">

                            <div class="room-info-box">
                                <span class="room-info-label">
                                    Kapasitas
                                </span>

                                <span class="room-info-value">
                                    <?= e((string) $item['kapasitas']) ?>
                                    orang
                                </span>
                            </div>

                            <div class="room-info-box">
                                <span class="room-info-label">
                                    Tarif akhir pekan
                                </span>

                                <span class="room-info-value">
                                    <?= e(rupiah(
                                        (float) $item['tarif_akhir_pekan']
                                    )) ?>
                                </span>
                            </div>

                        </div>

                        <div class="room-facilities">
                            <h3>Fasilitas Ruangan</h3>

                            <?php if (empty($item['fasilitas'])): ?>

                                <p class="room-no-facility">
                                    Belum ada informasi fasilitas.
                                </p>

                            <?php else: ?>

                                <ul class="facility-list">

                                    <?php foreach (
                                        $item['fasilitas'] as $fasilitas
                                    ): ?>

                                        <li>
                                            <?= e($fasilitas['nama_fasilitas']) ?>
                                            (<?= e((string) $fasilitas['jumlah']) ?>)
                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                            <?php endif; ?>
                        </div>

                        <?php if ($item['status'] === 'tersedia'): ?>

                            <details class="room-form"<?= $formIni ? ' open' : '' ?>>

                                <summary>
                                    Ajukan Peminjaman
                                </summary>

                                <div class="room-form-content">

                                    <h3>Formulir Pengajuan Ruangan</h3>

                                    <?php if ($galatFormIni !== []): ?>
                                        <div class="room-error">
                                            <?php foreach ($galatFormIni as $pesan): ?>
                                                <?php foreach ((array) $pesan as $itemError): ?>
                                                    <p><?= e($itemError) ?></p>
                                                <?php endforeach; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <form
                                        action="<?= e(url('/ruangan/ajukan')) ?>"
                                        method="POST"
                                        enctype="multipart/form-data"
                                    >

                                        <?= csrf_field() ?>

                                        <input
                                            type="hidden"
                                            name="id_ruangan"
                                            value="<?= e((string) $item['id_ruangan']) ?>"
                                        >

                                        <label>
                                            Tanggal Peminjaman
                                        </label>

                                        <input
                                            type="date"
                                            name="tgl_pinjam"
                                            min="<?= e(date('Y-m-d')) ?>"
                                            value="<?= e($nilaiForm('tgl_pinjam')) ?>"
                                            required
                                        >

                                        <label>
                                            Jam Mulai
                                        </label>

                                        <input
                                            type="time"
                                            name="jam_mulai"
                                            value="<?= e($nilaiForm('jam_mulai')) ?>"
                                            required
                                        >

                                        <label>
                                            Jam Selesai
                                        </label>

                                        <input
                                            type="time"
                                            name="jam_selesai"
                                            value="<?= e($nilaiForm('jam_selesai')) ?>"
                                            required
                                        >

                                        <label>
                                            Keperluan Peminjaman
                                        </label>

                                        <textarea
                                            name="keperluan"
                                            minlength="5"
                                            placeholder="Tuliskan keperluan peminjaman ruangan..."
                                            required
                                        ><?= e($nilaiForm('keperluan')) ?></textarea>

                                        <label>
                                            Surat Peminjaman (PDF, maksimal 5 MB)
                                        </label>

                                        <input
                                            type="file"
                                            name="file_surat"
                                            accept=".pdf,application/pdf"
                                            required
                                        >

                                        <button
                                            type="submit"
                                            class="room-submit"
                                        >
                                            Kirim Pengajuan
                                        </button>

                                    </form>

                                </div>

                            </details>

                        <?php else: ?>

                            <div class="room-disabled">
                                Ruangan sedang tidak tersedia untuk dipinjam.
                            </div>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>
