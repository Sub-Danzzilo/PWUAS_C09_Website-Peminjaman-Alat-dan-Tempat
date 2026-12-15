<?php

declare(strict_types=1);

use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;

define('BASE_PATH', dirname(__DIR__));

if (!is_file(BASE_PATH . '/vendor/autoload.php')) {
    exit('Jalankan "composer install" dulu di folder proyek.');
}

require BASE_PATH . '/vendor/autoload.php';

Dotenv\Dotenv::createImmutable(BASE_PATH)->safeLoad();

date_default_timezone_set('Asia/Jakarta');

$debug = filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN);
ini_set('display_errors', $debug ? '1' : '0');
error_reporting(E_ALL);

set_exception_handler(static function (Throwable $e) use ($debug): void {
    http_response_code(500);
    View::render('errors/umum', [
        'kode' => 500,
        'title' => 'Kesalahan Server',
        'pesan' => 'Terjadi kesalahan pada server.',
        'detail' => $debug ? $e->getMessage() . "\n\n" . $e->getTraceAsString() : null,
    ], 'layouts/auth');
});

Session::start();

$router = new Router();
require BASE_PATH . '/routes/web.php';
$router->dispatch(Request::capture());
