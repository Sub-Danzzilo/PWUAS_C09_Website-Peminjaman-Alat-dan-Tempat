<?php if ($pesan = flash('success')): ?>
    <div class="alert success"><?= e($pesan) ?></div>
<?php endif; ?>
<?php if ($pesan = flash('error')): ?>
    <div class="alert error"><?= e($pesan) ?></div>
<?php endif; ?>
