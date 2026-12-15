<h1><?= e((string) ($kode ?? 500)) ?> - <?= e($title ?? 'Kesalahan') ?></h1>
<p><?= e($pesan ?? '') ?></p>
<?php if (!empty($detail)): ?>
    <pre class="debug"><?= e($detail) ?></pre>
<?php endif; ?>
<p><a href="<?= e(url('/')) ?>">Kembali ke beranda</a></p>
