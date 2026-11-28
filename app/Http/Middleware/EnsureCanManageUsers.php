<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanManageUsers
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || (! $user->isKepala() && ! $user->isAdminBiasa())) {
            abort(403, 'Akses ditolak. Hanya Kepala Admin dan Admin yang memiliki izin untuk mengelola pengguna.');
        }

        return $next($request);
    }
}
