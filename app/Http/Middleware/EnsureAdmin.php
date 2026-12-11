<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()
                ->route('admin.dashboard')
                ->with('warning', 'Silakan masuk menggunakan akun Administrator atau Kurator terlebih dahulu.');
        }

        if (! $user->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Administrator & Kurator Sinema Tegal.');
        }

        return $next($request);
    }
}
