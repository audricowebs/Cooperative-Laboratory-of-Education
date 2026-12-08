<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /**
     * Tandai satu notifikasi sebagai sudah dibaca lalu arahkan ke tujuan notifikasi.
     */
    public function baca(Request $request, string $id)
    {
        $notifikasi = $request->user()->notifications()->findOrFail($id);

        if ($notifikasi->read_at === null) {
            $notifikasi->markAsRead();
        }

        $tujuan = $notifikasi->data['url'] ?? null;

        // Ambil path saja supaya host dari payload notifikasi tidak bisa menjadi open redirect.
        if (is_string($tujuan)) {
            $path = parse_url($tujuan, PHP_URL_PATH);

            if (is_string($path)
                && str_starts_with($path, '/')
                && ! str_starts_with($path, '//')
                && ! str_starts_with($path, '/\\')
                && ! preg_match('/[\x00-\x1F]/', $path)) {
                return redirect()->to($path);
            }
        }

        return redirect()->route('beranda');
    }

    /**
     * Tandai seluruh notifikasi milik pengguna sebagai sudah dibaca.
     */
    public function bacaSemua(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return redirect()->back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
