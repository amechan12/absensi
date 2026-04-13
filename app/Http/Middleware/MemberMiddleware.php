<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('member.login');
        }

        // Check if user has member role
        if (Auth::user()->role !== 'member') {
            Auth::logout();
            return redirect()->route('member.login')->with('error', 'Anda tidak memiliki akses');
        }

        // Check if account is active
        if (!Auth::user()->is_active) {
            Auth::logout();
            return redirect()->route('member.login')->with('error', 'Akun Anda tidak aktif. Hubungi admin.');
        }

        return $next($request);
    }
}
