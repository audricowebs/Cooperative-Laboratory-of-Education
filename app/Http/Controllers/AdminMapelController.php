<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;

class AdminMapelController extends Controller
{
    // Data: mapel — dikelola admin, dipakai guru, tugas, dan jadwal

    /**
     * Daftar mata pelajaran beserta jumlah pemakaiannya.
     */
    public function index()
    {
        $daftarMapel = Mapel::withCount(['guru', 'jadwal', 'tugas'])
            ->orderBy('nama_mapel')
            ->orderBy('id')
            ->get();

        return view('admin.mapel.index', compact('daftarMapel'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mapel.create', ['mapel' => null]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $this->validasiMapel($request);

        Mapel::create($validatedData);

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mapel $mapel)
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mapel $mapel)
    {
        $mapel->update($this->validasiMapel($request));

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * Hapus mapel meng-cascade tugas, jadwal, materi, & presensi yang memakainya, jadi diblokir kalau masih dipakai.
     */
    public function destroy(Mapel $mapel)
    {
        if ($mapel->tugas()->exists() || $mapel->jadwal()->exists() || $mapel->guru()->exists()
            || $mapel->materi()->exists() || $mapel->pertemuan()->exists()) {
            return redirect()->route('admin.mapel.index')
                ->with('error', 'Mata pelajaran "' . $mapel->nama_mapel . '" masih dipakai guru, tugas, jadwal, materi, atau presensi, jadi tidak bisa dihapus.');
        }

        $mapel->delete();

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    // validasi form mapel, dipakai store dan update
    protected function validasiMapel(Request $request)
    {
        return $request->validate([
            'nama_mapel' => ['required', 'string', 'max:100'],
        ], [
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'nama_mapel.max' => 'Nama mata pelajaran maksimal 100 karakter.',
        ]);
    }
}
