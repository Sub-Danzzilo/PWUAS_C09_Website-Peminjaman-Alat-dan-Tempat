<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $nilai = $_ENV[$key] ?? $_SERVER[$key] ?? false;

        return $nilai === false ? $default : $nilai;
    }
}

function e(mixed $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim((string) env('APP_URL', ''), '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">';
}

function auth_user(): ?array
{
    return Auth::user();
}

function flash(string $key, mixed $default = null): mixed
{
    return Session::getFlash($key, $default);
}

function old(string $key, string $default = ''): string
{
    $lama = Session::getFlash('old', []);

    if (!is_array($lama)) {
        return $default;
    }

    $nilai = $lama[$key] ?? $default;

    return is_scalar($nilai) ? (string) $nilai : $default;
}

/** @return array<string, string[]>|string[] */
function errors(?string $field = null): array
{
    $semua = Session::getFlash('errors', []);
    if (!is_array($semua)) {
        return [];
    }

    return $field === null ? $semua : (array) ($semua[$field] ?? []);
}

function rupiah(float|int|string $angka): string
{
    return 'Rp' . number_format((float) $angka, 0, ',', '.');
}

function menu_aktif(string $prefix, bool $persis = false): string
{
    $path = Request::capture()->path;
    $cocok = $persis ? $path === $prefix : str_starts_with($path, $prefix);

    return $cocok ? ' aktif' : '';
}
