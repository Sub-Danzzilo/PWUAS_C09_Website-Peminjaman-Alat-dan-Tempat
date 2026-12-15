<?php

declare(strict_types=1);

// Pemakaian: php scripts/lint.php   (atau: composer lint)
// Menjalankan "php -l" (cek sintaks) ke semua file PHP proyek.

$akar = dirname(__DIR__);
$folder = ['public', 'routes', 'scripts', 'src', 'views'];
$jumlah = 0;
$gagal = 0;

foreach ($folder as $nama) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($akar . '/' . $nama, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $berkas) {
        if ($berkas->getExtension() !== 'php') {
            continue;
        }

        $jumlah++;
        $keluaran = [];
        $kode = 0;
        exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($berkas->getPathname()) . ' 2>&1', $keluaran, $kode);

        if ($kode !== 0) {
            $gagal++;
            echo implode("\n", $keluaran) . "\n";
        }
    }
}

echo "{$jumlah} file diperiksa, {$gagal} bermasalah.\n";
exit($gagal === 0 ? 0 : 1);
