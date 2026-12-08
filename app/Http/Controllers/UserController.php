<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function login(Request $request)
    {
        // kunci percobaan login: username + IP, supaya yang salah password tidak bisa coba terus
        $kunci = 'login:' . strtolower((string) $request->input('username')) . '|' . $request->ip();

        // 5 kali gagal dalam 60 detik: dikunci sementara sampai hitungannya selesai
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            return redirect()->route('login')
                ->with('error', "Terlalu banyak percobaan login. Coba lagi dalam {$detik} detik.")
                ->withInput($request->only('username'));
        }

        $validateData = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ], [
            // text error yang akan muncul
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($validateData)) {
            // login berhasil: hitungan percobaan gagal direset
            RateLimiter::clear($kunci);
            $request->session()->regenerate();
            return redirect()->route('beranda')->with('success', 'Berhasil login');
        } else {
            // Jika Auth gagal (username/password salah), catat percobaan ini (berlaku 60 detik)
            RateLimiter::hit($kunci, 60);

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

    // ===================== AKUN SENDIRI (semua role) =====================

    /**
     * Halaman akun sendiri: profil (nama & email) + ganti password.
     */
    public function akun()
    {
        return view('akun-saya', ['user' => Auth::user()]);
    }

    /**
     * Perbarui profil sendiri: nama lengkap dan email (username & kelas/rayon/mapel hanya bisa diubah admin).
     */
    public function akunUpdate(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
        ]);

        $user->update($validatedData);

        return redirect()->route('akun.saya')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Ganti password sendiri: wajib memasukkan password lama yang benar.
     */
    public function passwordUpdate(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'password_lama' => ['required'],
            'password_baru' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password tidak sama dengan password baru.',
        ]);

        // password lama harus benar supaya orang lain tidak bisa mengganti akun yang lupa logout
        if (! Hash::check($validatedData['password_lama'], $user->password)) {
            return redirect()->route('akun.saya')
                ->with('error', 'Password lama tidak sesuai.');
        }

        // password otomatis ter-hash lewat cast di model User
        $user->update(['password' => $validatedData['password_baru'], 'wajib_ganti_password' => false]);
        $request->session()->regenerate();

        return redirect()->route('akun.saya')->with('success', 'Password berhasil diganti.');
    }

    public function formPasswordAwal()
    {
        return view('akun.ganti-password-awal');
    }

    public function passwordAwalUpdate(Request $request)
    {
        $data = $request->validate([
            'password_baru' => ['required', 'string', 'min:12', 'confirmed'],
        ], [
            'password_baru.min' => 'Password baru minimal 12 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = $request->user();

        if (Hash::check($data['password_baru'], $user->password)) {
            return back()->withErrors([
                'password_baru' => 'Gunakan password baru yang berbeda dari password sementara.',
            ])->withInput();
        }

        $user->update([
            'password' => $data['password_baru'],
            'wajib_ganti_password' => false,
        ]);

        $request->session()->regenerate();

        return redirect()->route('beranda')->with('success', 'Password berhasil diperbarui.');
    }

    /**
     * Ubah foto profil murid yang sedang login (dipindah dari ProfilController).
     * Foto lama dihapus supaya storage tidak menumpuk.
     */
    public function updateFoto(Request $request)
    {
        $user = Auth::user();

        // foto profil hanya untuk akun murid
        abort_unless($user->role === 'murid', 403);

        $request->validate([
            'foto_profil' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'foto_profil.required' => 'Pilih foto profil terlebih dahulu.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.mimes' => 'Foto harus berformat jpg, jpeg, png, atau webp.',
            'foto_profil.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $foto = $request->file('foto_profil');
        // nama file: waktu upload + id murid + ekstensi, supaya tidak sama antar murid
        $namaFoto = time() . '_' . $user->id . '.' . $foto->getClientOriginalExtension();

        // hapus foto lama bila ada
        if ($user->foto_profil) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $user->foto_profil));
        }

        Storage::disk('public')->putFileAs('foto-profil', $foto, $namaFoto);
        $user->update(['foto_profil' => Storage::url('foto-profil/' . $namaFoto)]);

        return redirect()->route('akun.saya')->with('success', 'Foto profil berhasil diperbarui.');
    }
}
