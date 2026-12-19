<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    /** Alamat lama /login dialihkan ke halaman Masuk (satu halaman untuk semua role). */
    public function show(Request $r)
    {
        return redirect()->route('customer.login');
    }

    /**
     * Satu pintu login untuk semua role: dibaca dari email + password.
     * Staf (admin, driver, mitra) -> dashboard; pembeli -> beranda.
     */
    public function login(Request $r)
    {
        $key = 'login:'.$r->ip();
        if (RateLimiter::tooManyAttempts($key, 8)) {
            return redirect()->route('customer.login')->withErrors(['email' => 'Terlalu banyak percobaan. Coba lagi sebentar.'])->onlyInput('email');
        }
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($cred + ['active' => true])) {
            RateLimiter::clear($key);
            $r->session()->regenerate();
            if (Auth::user()->role === 'konsumen') {
                return redirect()->intended(route('home'));
            }
            $r->session()->forget('url.intended');

            return redirect()->route('dash.home');
        }
        RateLimiter::hit($key, 60);

        return redirect()->route('customer.login')->withErrors(['email' => 'Email atau password salah, atau akun dinonaktifkan.'])->onlyInput('email');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('home');
    }
}
