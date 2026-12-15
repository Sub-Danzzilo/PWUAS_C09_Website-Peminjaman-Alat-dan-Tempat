<h3>Masuk</h3>
<form method="post" action="<?= e(url('/login')) ?>">
    <?= csrf_field() ?>
    <label for="login">Email atau NIM</label>
    <input type="text" id="login" name="login" value="<?= e(old('login')) ?>" autofocus>
    <?php foreach (errors('login') as $pesan): ?><small class="error-teks"><?= e($pesan) ?></small><?php endforeach; ?>

    <label for="password">Kata sandi</label>
    <input type="password" id="password" name="password">
    <?php foreach (errors('password') as $pesan): ?><small class="error-teks"><?= e($pesan) ?></small><?php endforeach; ?>

    <p><button type="submit">Masuk</button></p>
</form>
<p>Belum punya akun? <a href="<?= e(url('/register')) ?>">Registrasi</a></p>
