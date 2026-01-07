<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthCheck
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role = null): Response
    {
        // 1️⃣ Cek login
        if (!session('token') || !session('role')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        // 2️⃣ Cek role (jika dikirim)
        if ($role && session('role') !== $role) {
            return redirect()->route('login')
                ->with('error', 'Akses tidak diizinkan');
        }

        return $next($request);
    }
}
