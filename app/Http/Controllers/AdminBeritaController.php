<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Kelola berita & agenda yang tampil di situs publik.
 */
class AdminBeritaController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $kategori = in_array($kategori, Berita::KATEGORI, true) ? $kategori : null;
        $cari = trim((string) $request->query('search', ''));

        $daftarBerita = Berita::when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->when($cari !== '', fn ($query) => $query->where('judul', 'like', "%{$cari}%"))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.berita.index', compact('daftarBerita', 'kategori', 'cari'));
    }

    public function create()
    {
        return view('admin.berita.create', ['berita' => null]);
    }

    public function store(Request $request)
    {
        Berita::create($this->validasi($request));

        return redirect()->route('admin.berita.index')->with('success', 'Berita/agenda berhasil dipublikasikan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $berita->update($this->validasi($request, $berita));

        return redirect()->route('admin.berita.index')->with('success', 'Berita/agenda berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita/agenda berhasil dihapus.');
    }

    private function validasi(Request $request, ?Berita $berita = null): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'kategori' => ['required', Rule::in(Berita::KATEGORI)],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'ringkasan' => ['nullable', 'string', 'max:300'],
            'isi' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.max' => 'Judul maksimal 180 karakter.',
            'kategori.required' => 'Pilih jenis: berita atau agenda.',
            'kategori.in' => 'Jenis harus berita atau agenda.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'lokasi.max' => 'Lokasi maksimal 150 karakter.',
            'ringkasan.max' => 'Ringkasan maksimal 300 karakter.',
            'isi.required' => 'Isi wajib diisi.',
        ]);

        // agenda memakai lokasi; berita tidak, jadi kosongkan agar tidak ikut tampil
        if ($data['kategori'] === 'berita' && empty($data['lokasi'])) {
            $data['lokasi'] = null;
        }

        $data['is_published'] = $request->boolean('is_published');
        $data['slug'] = $this->slugUnik($data['judul'], $berita?->id);

        return $data;
    }

    private function slugUnik(string $judul, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($judul) ?: 'berita';
        $slug = $dasar;
        $nomor = 2;

        while (Berita::where('slug', $slug)
            ->when($abaikanId, fn ($query) => $query->whereKeyNot($abaikanId))
            ->exists()) {
            $slug = $dasar . '-' . $nomor++;
        }

        return $slug;
    }
}
