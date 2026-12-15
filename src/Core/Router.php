<?php

declare(strict_types=1);

namespace App\Core;

use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;
use App\Middleware\Middleware;
use App\Middleware\RoleMiddleware;

final class Router
{
    public const MAHASISWA = ['auth', 'role:mahasiswa'];
    public const ADMIN = ['auth', 'role:admin'];

    /** @var array<int, array{method: string, path: string, pattern: string, handler: array{0: string, 1: string}, middleware: string[]}> */
    private array $routes = [];

    /**
     * @param array{0: string, 1: string} $handler [KelasController::class, 'metode']
     * @param string[] $middleware 'auth', 'guest', 'role:admin', 'role:mahasiswa'
     */
    public function get(string $path, array $handler, array $middleware = []): void
    {
        $this->tambah('GET', $path, $handler, $middleware);
    }

    /**
     * @param array{0: string, 1: string} $handler
     * @param string[] $middleware
     */
    public function post(string $path, array $handler, array $middleware = []): void
    {
        $this->tambah('POST', $path, $handler, $middleware);
    }

    /** @return array<int, array<string, mixed>> */
    public function routes(): array
    {
        return $this->routes;
    }

    public function dispatch(Request $request): void
    {
        foreach ($this->routes as $rute) {
            if ($rute['method'] !== $request->method) {
                continue;
            }
            if (!preg_match($rute['pattern'], $request->path, $cocok)) {
                continue;
            }

            $params = array_values(array_filter($cocok, 'is_string', ARRAY_FILTER_USE_KEY));

            foreach ($rute['middleware'] as $spec) {
                $this->middleware($spec)->handle($request);
            }

            if ($request->method === 'POST') {
                Csrf::verify($request);
            }

            [$kelas, $metode] = $rute['handler'];
            (new $kelas())->$metode($request, ...$params);

            return;
        }

        View::abort(404);
    }

    /**
     * @param array{0: string, 1: string} $handler
     * @param string[] $middleware
     */
    private function tambah(string $method, string $path, array $handler, array $middleware): void
    {
        $pola = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $path) . '$#';

        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'pattern' => $pola,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    private function middleware(string $spec): Middleware
    {
        [$nama, $argumen] = array_pad(explode(':', $spec, 2), 2, null);

        return match ($nama) {
            'auth' => new AuthMiddleware(),
            'guest' => new GuestMiddleware(),
            'role' => new RoleMiddleware((string) $argumen),
            default => throw new \InvalidArgumentException('Middleware tidak dikenal: ' . $spec),
        };
    }
}
