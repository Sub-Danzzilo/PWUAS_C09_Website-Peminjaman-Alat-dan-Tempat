<?php
use App\Core\View;

$user = auth_user();
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($title ?? 'SIPTA') . ' | SIPTA') ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/layout.css')) ?>">
</head>
<body>
<a class="skip-link" href="#konten-utama">Lewati ke konten</a>
<div class="app">
    <?php View::partial('partials/sidebar'); ?>
    <div class="main">
        <header class="topbar">
            <span class="topbar-instansi">Fakultas Vokasi UNESA</span>
            <?php if (!empty($user['nama'])): ?>
                <span class="topbar-nama"><?= e($user['nama']) ?></span>
            <?php endif; ?>
        </header>
        <main class="content" id="konten-utama" tabindex="-1">
            <?php View::partial('partials/flash'); ?>
            <?= $content ?>
        </main>
    </div>
</div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
