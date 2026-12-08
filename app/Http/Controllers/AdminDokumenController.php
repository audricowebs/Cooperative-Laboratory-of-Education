<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

/**
 * Kelola berkas dokumen unduhan publik.
 *
 * Daftar dokumen (judul, deskripsi, nama berkas) tetap berasal dari
 * config/sekolah.php agar template mudah disesuaikan. Admin hanya
 * mengunggah atau menghapus berkasnya di public/unduhan/.
 * Nama berkas selalu diambil dari config, bukan dari input pengguna.
 */
class AdminDokumenController extends Controller
{
    public function index()
    {
        $dokumen = collect($this->daftarDokumen())->map(function (array $item, int $slot) {
            $path = public_path('unduhan/' . $item['file']);
            $ada = File::isFile($path);

            return [
                'slot' => $slot,
                'judul' => $item['judul'],
                'deskripsi' => $item['deskripsi'] ?? null,
                'file' => $item['file'],
                'ada' => $ada,
                'ukuran' => $ada ? $this->formatUkuran(File::size($path)) : null,
                'diubah' => $ada ? File::lastModified($path) : null,
            ];
        });

        return view('admin.dokumen.index', compact('dokumen'));
    }

    public function unggah(Request $request, int $slot)
    {
        $dokumen = $this->daftarDokumen()[$slot] ?? abort(404);

        $request->validate([
            'berkas' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
        ], [
            'berkas.required' => 'Pilih berkas yang akan diunggah.',
            'berkas.file' => 'Berkas gagal diunggah, coba lagi.',
            'berkas.mimes' => 'Format berkas harus PDF, DOC/DOCX, atau XLS/XLSX.',
            'berkas.max' => 'Ukuran berkas maksimal 10 MB.',
        ]);

        $folder = public_path('unduhan');

        if (! File::isDirectory($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        // nama file mengikuti config, jadi tautan publik tidak pernah berubah
        $request->file('berkas')->move($folder, $dokumen['file']);

        return redirect()->route('admin.dokumen.index')
            ->with('success', 'Berkas "' . $dokumen['judul'] . '" berhasil diunggah.');
    }

    public function hapus(int $slot)
    {
        $dokumen = $this->daftarDokumen()[$slot] ?? abort(404);

        $path = public_path('unduhan/' . $dokumen['file']);

        if (File::isFile($path)) {
            File::delete($path);
        }

        return redirect()->route('admin.dokumen.index')
            ->with('success', 'Berkas "' . $dokumen['judul'] . '" dihapus. Halaman publik akan menandainya belum tersedia.');
    }

    private function daftarDokumen(): array
    {
        return config('sekolah.dokumen', []);
    }

    private function formatUkuran(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1, ',', '.') . ' MB';
        }

        if ($bytes < 1024) {
            return $bytes . ' B';
        }

        return number_format($bytes / 1024, 0, ',', '.') . ' KB';
    }
}
