<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $validateData = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ], [
            // text error yang akan muncul
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($validateData)) {
            $request->session()->regenerate();
            return redirect()->route('beranda')->with('success', 'Berhasil login');
        } else {
            // Jika Auth gagal (username/password salah)
            return redirect()->route('login')
                ->with('error', 'Login gagal, periksa kembali username dan password anda!')
                ->withInput($request->only('username'));
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }
}
