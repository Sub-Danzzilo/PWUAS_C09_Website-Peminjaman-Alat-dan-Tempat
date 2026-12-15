<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;

interface Middleware
{
    /** Hentikan request (redirect / abort) jika syarat tidak terpenuhi. */
    public function handle(Request $request): void;
}
