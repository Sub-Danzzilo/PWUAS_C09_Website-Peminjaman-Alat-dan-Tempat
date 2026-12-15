<?php

declare(strict_types=1);

// Pemakaian: php scripts/buat-admin.php "Nama Admin" email password

use App\Models\Pengguna;

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';

Dotenv\Dotenv::createImmutable(BASE_PATH)->safeLoad();

if ($argc < 4) {
    fwrite(STDERR, "Pemakaian: php scripts/buat-admin.php \"Nama Admin\" email password\n");
    exit(1);
}

[, $nama, $email, $password] = $argv;

$model = new Pengguna();

if ($model->emailAtauNimTerdaftar($email, null)) {
    fwrite(STDERR, "Email sudah terdaftar.\n");
    exit(1);
}

$id = $model->create([
    'nama' => $nama,
    'nomor_induk' => null,
    'email' => $email,
    'no_telepon' => '-',
    'unit_prodi' => 'Tata Usaha Fakultas Vokasi',
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'peran' => 'admin',
]);

echo "Admin dibuat dengan id {$id}\n";
