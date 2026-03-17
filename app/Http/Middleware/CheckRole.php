<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Akun Anda tidak aktif. Hubungi administrator.');
        }

        // Cek berdasarkan active role (session), bukan seluruh role milik user
        // Mirip pola siakad-id: cek session('user.id_role')
        $activeRole = $user->activeRoleName();

        foreach ($roles as $role) {
            if ($activeRole === $role) {
                return $next($request);
            }
        }

        // Fallback: jika tidak ada role aktif cocok, abort 403
        abort(403, 'Anda tidak memiliki akses ke halaman ini. Role aktif: ' . ($activeRole ?: 'tidak ada'));
    }
}
