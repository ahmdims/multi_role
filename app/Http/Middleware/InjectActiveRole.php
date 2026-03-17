<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pastikan session 'active_role_name' terisi valid pada setiap request.
 * Mirip pola SiakadUserProvider::retrieveById() di siakad-id yang membaca
 * role aktif dari session setiap request.
 */
class InjectActiveRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $active = session('active_role_name');

            // Session kosong atau role sudah dicabut → reset ke role tertinggi
            if (!$active || !$user->hasRole($active)) {
                $highest = $user->getHighestRole();
                if ($highest) {
                    session()->put('active_role_name', $highest);
                }
            }
        }

        return $next($request);
    }
}
