<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Karya;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

/**
 * Halaman publik (tanpa login): beranda situs, profil sekolah,
 * direktori guru, berita/agenda, kebijakan privasi, dan unduhan dokumen.
 */
class PublikController extends Controller
{
    public function beranda()
    {
        $statistik = $this->statistik();

        $berita = Berita::published()->berita()
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->limit(3)->get();

        // agenda yang belum lewat; kalau kosong halaman menampilkan ajakan cek semua agenda
        $agenda = Berita::published()->agenda()
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->limit(4)->get();

        $guru = User::with(['mapelList', 'kelasDiwalikan'])
            ->where('role', 'guru')
            ->orderBy('nama_lengkap')
            ->limit(4)->get();

        return view('publik.beranda', compact('statistik', 'berita', 'agenda', 'guru'));
    }

    public function profil()
    {
        $statistik = $this->statistik();

        return view('publik.profil', compact('statistik'));
    }

    /**
     * Direktori guru: hanya data yang aman dipublikasikan (nama, mapel, wali kelas).
     * Username, email, dan nomor telepon tidak pernah ditampilkan.
     */
    public function guru(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));

        $daftarGuru = User::with(['mapelList', 'kelasDiwalikan'])
            ->where('role', 'guru')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($sub) use ($cari) {
                    $sub->where('nama_lengkap', 'like', "%{$cari}%")
                        ->orWhereHas('mapelList', fn ($mapel) => $mapel->where('nama_mapel', 'like', "%{$cari}%"));
                });
            })
            ->orderBy('nama_lengkap')
            ->paginate(12)
            ->withQueryString();

        return view('publik.guru.index', compact('daftarGuru', 'cari'));
    }

    public function beritaIndex(Request $request)
    {
        $kategori = $request->query('kategori');
        $kategori = in_array($kategori, Berita::KATEGORI, true) ? $kategori : 'berita';

        $daftar = Berita::published()
            ->where('kategori', $kategori)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('publik.berita.index', compact('daftar', 'kategori'));
    }

    public function beritaShow(Berita $berita)
    {
        abort_unless($berita->is_published, 404);

        $lainnya = Berita::published()
            ->where('kategori', $berita->kategori)
            ->whereKeyNot($berita->getKey())
            ->orderByDesc('tanggal')
            ->limit(3)
            ->get();

        return view('publik.berita.show', compact('berita', 'lainnya'));
    }

    public function kebijakanPrivasi()
    {
        return view('publik.kebijakan-privasi');
    }

    /**
     * Unduhan dokumen: daftar di config/sekolah.php, berkasnya di public/unduhan/.
     * Folder sengaja diberi nama lain dari URL (/dokumen) supaya tidak dianggap
     * direktori statis oleh web server.
     * Berkas yang belum diunggah tetap tampil dengan tanda "Belum tersedia".
     */
    public function dokumen()
    {
        $dokumen = collect(config('sekolah.dokumen', []))->map(function (array $item) {
            $path = public_path('unduhan/' . $item['file']);
            $ada = File::isFile($path);

            return [
                'judul' => $item['judul'],
                'deskripsi' => $item['deskripsi'] ?? null,
                'file' => $item['file'],
                'ada' => $ada,
                'url' => $ada ? asset('unduhan/' . $item['file']) : null,
                'ukuran' => $ada ? $this->formatUkuran(File::size($path)) : null,
            ];
        });

        return view('publik.dokumen', compact('dokumen'));
    }

    private function statistik(): array
    {
        return [
            'guru' => User::where('role', 'guru')->count(),
            'murid' => User::where('role', 'murid')->count(),
            'kelas' => Kelas::count(),
            'karya' => Karya::disetujui()->count(),
        ];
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
