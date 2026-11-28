<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsKepala
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isKepala()) {
            abort(403, 'Akses ditolak. Hanya Kepala Admin yang memiliki hak akses untuk mengelola akun admin.');
        }

        return $next($request);
    }
}
