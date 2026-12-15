<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\View;

final class RoleMiddleware implements Middleware
{
    public function __construct(private string $peran)
    {
    }

    public function handle(Request $request): void
    {
        if (!Auth::is($this->peran)) {
            View::abort(403);
        }
    }
}
