<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role = null)
    {
        // Check if user is logged in
        if (!session('token')) {
            return redirect()->route('login')->withErrors([
                'error' => 'Please login first.'
            ]);
        }

        // Check role if specified
        if ($role && session('role') !== $role) {
            return redirect()->route('login')->withErrors([
                'error' => 'Unauthorized access.'
            ]);
        }

        return $next($request);
    }
}