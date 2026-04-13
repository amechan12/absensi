<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberAuthController extends Controller
{
    /**
     * Show member login form
     */
    public function showLoginForm()
    {
        // If already logged in as member, redirect to dashboard
        if (Auth::check() && Auth::user()->role === 'member') {
            return redirect()->route('member.dashboard');
        }

        // If logged in as admin, redirect to admin dashboard
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('member.login');
    }

    /**
     * Handle member login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check if user is member
            if ($user->role !== 'member') {
                Auth::logout();
                return back()->with('error', 'Akun ini tidak memiliki akses member');
            }

            // Check if account is active
            if (!$user->is_active) {
                Auth::logout();
                return back()->with('error', 'Akun Anda tidak aktif. Hubungi admin.');
            }

            $request->session()->regenerate();

            ActivityLog::logActivity('login', "Member login: {$user->name}");

            return redirect()->intended(route('member.dashboard'));
        }

        return back()->with('error', 'Username atau password salah');
    }

    /**
     * Handle member logout
     */
    public function logout(Request $request)
    {
        ActivityLog::logActivity('logout', "Member logout: " . Auth::user()->name);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('member.login');
    }
}
