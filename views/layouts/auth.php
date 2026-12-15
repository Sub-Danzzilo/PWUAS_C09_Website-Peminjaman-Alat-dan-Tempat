<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($title ?? 'SIPTA') . ' | SIPTA') ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <h2>SIPTA</h2>
        <?php \App\Core\View::partial('partials/flash'); ?>
        <?= $content ?>
    </div>
</div>
</body>
</html>
