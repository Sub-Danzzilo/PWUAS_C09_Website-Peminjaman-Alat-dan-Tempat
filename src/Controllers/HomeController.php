<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;

/**
 * Pemilik: Natasya (lead)
 */
final class HomeController extends Controller
{
    public function index(Request $request): void
    {
        redirect(Auth::check() ? Auth::homePath() : '/login');
    }
}
