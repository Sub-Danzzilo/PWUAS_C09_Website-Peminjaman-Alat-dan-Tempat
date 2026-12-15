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
</head>
<body>
<div class="app">
    <?php View::partial('partials/sidebar'); ?>
    <main class="main">
        <header class="topbar">
            <strong>SIPTA - Fakultas Vokasi UNESA</strong>
            <span><?= e($user['nama'] ?? '') ?></span>
        </header>
        <section class="content">
            <?php View::partial('partials/flash'); ?>
            <?= $content ?>
        </section>
    </main>
</div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
