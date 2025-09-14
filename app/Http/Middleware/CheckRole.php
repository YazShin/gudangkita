<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user sudah login dan rolenya ada di dalam list $roles
        if (! $request->user() || ! in_array($request->user()->role, $roles)) {
            // Jika tidak, kembalikan ke halaman dashboard dengan pesan error
            return redirect('dashboard')->with('error', 'Anda tidak memiliki akses untuk halaman ini.');
        }

        return $next($request);
    }
}