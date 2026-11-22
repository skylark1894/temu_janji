<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Enforce strict RBAC per FR-03: user role must be explicitly included in $roles.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->guest(route('login'))
                ->with('error', 'Silakan masuk ke akun Anda terlebih dahulu.');
        }

        $user = Auth::user();

        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses ditolak: Peran Anda tidak diizinkan.'], 403);
            }

            $fallbackRoute = match ($user->role) {
                'vendor' => 'mitra.dashboard',
                'admin' => 'admin.dashboard',
                default => 'home',
            };

            return redirect()->route($fallbackRoute)
                ->with('error', "Akses Ditolak: Anda tidak memiliki izin untuk halaman tersebut (Peran Anda: {$user->role_label}).");
        }

        return $next($request);
    }
}
