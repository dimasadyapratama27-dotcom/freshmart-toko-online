<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAuthController extends AuthController
{
    public function showLogin(Request $r)
    {
        return view('auth.masuk');
    }

    public function showRegister(Request $r)
    {
        return view('auth.daftar');
    }

    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], ['email.unique' => 'Email sudah terdaftar.', 'password.confirmed' => 'Konfirmasi password tidak sama.']);
        $user = User::create([
            'name' => $d['name'], 'email' => $d['email'],
            'password' => $d['password'], 'role' => 'konsumen', 'active' => 1,
        ]);
        Auth::login($user);
        $r->session()->regenerate();

        return redirect()->intended(route('home'))->with('ok', 'Selamat datang, '.$user->name.'!');
    }
}
