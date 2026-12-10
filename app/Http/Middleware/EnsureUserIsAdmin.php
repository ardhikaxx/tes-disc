<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            if ($request->expectsJson()) {
                abort(403, 'Akses ditolak. Hanya administrator yang diizinkan.');
            }

            return redirect()->route('admin.login')
                ->with('error', 'Silakan masuk sebagai administrator yang aktif.');
        }

        return $next($request);
    }
}
