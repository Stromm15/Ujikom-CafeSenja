<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'no_hp' => ['required'],
            'password' => ['required'],
        ]);

        // Periksa akun
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Arahkan berdasarkan role
            if ($user->role === 'manager') {
                return redirect('/manager');
            }

            if ($user->role === 'kasir') {
                return redirect()->route('kasir.index');
            }

            if ($user->role === 'pelanggan') {
                return redirect('/');
            }

            Auth::logout();

            return back()->withErrors([
                'no_hp' => 'Role akun tidak dikenali.',
            ]);
        }

        return back()->withErrors([
            'no_hp' => 'Nomor HP atau password salah.',
        ])->onlyInput('no_hp');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form');
    }
}


