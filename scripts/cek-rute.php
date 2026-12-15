<?php

declare(strict_types=1);

// Pemakaian: php scripts/cek-rute.php
// Memastikan setiap rute menunjuk ke Controller + metode yang benar-benar ada.

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';

$router = new App\Core\Router();
require BASE_PATH . '/routes/web.php';

$gagal = 0;

foreach ($router->routes() as $rute) {
    [$kelas, $metode] = $rute['handler'];
    $ok = class_exists($kelas) && method_exists($kelas, $metode);
    printf("%-5s %-6s %-48s %s::%s\n", $ok ? 'OK' : 'GAGAL', $rute['method'], $rute['path'], $kelas, $metode);
    $gagal += $ok ? 0 : 1;
}

echo $gagal === 0 ? "\nSemua rute valid.\n" : "\n{$gagal} rute bermasalah.\n";
exit($gagal === 0 ? 0 : 1);
