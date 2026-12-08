<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminKelasController extends Controller
{
    // Data: kelas, users — dikelola admin, dipakai murid, jadwal, tugas, dan kelompok

    /**
     * Daftar kelas beserta jumlah pemakaiannya.
     */
    public function index(Request $request)
    {
        $tahunAjaranId = $request->integer('tahun_ajaran');

        $daftarKelas = Kelas::withCount(['murid', 'jadwal', 'tugasKelas'])
            ->with(['wali', 'tahunAjaran'])
            ->when($tahunAjaranId > 0, fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaranId))
            ->orderBy('nama_kelas')
            ->orderBy('id')
            ->get();

        $daftarTahunAjaran = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->get();

        return view('admin.kelas.index', compact('daftarKelas', 'daftarTahunAjaran', 'tahunAjaranId'));
    }

    /**
     * Display the specified resource.
     * Detail kelas: wali kelas + daftar murid di kelasnya.
     */
    public function show(Kelas $kelas)
    {
        $kelas->load('wali.mapelList');
        $daftarMurid = $kelas->murid()->orderBy('nama_lengkap')->orderBy('id')->get();

        return view('admin.kelas.show', compact('kelas', 'daftarMurid'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $daftarGuru = User::with('mapelList')->where('role', 'guru')->orderBy('nama_lengkap')->get();
        $daftarTahunAjaran = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->get();

        return view('admin.kelas.create', ['kelas' => null, 'daftarGuru' => $daftarGuru, 'daftarTahunAjaran' => $daftarTahunAjaran]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $this->validasiKelas($request);
        $validatedData['tahun_ajaran_id'] = $validatedData['tahun_ajaran_id'] ?? TahunAjaran::aktif()?->id;

        Kelas::create($validatedData);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kelas $kelas)
    {
        $daftarGuru = User::with('mapelList')->where('role', 'guru')->orderBy('nama_lengkap')->get();
        $daftarTahunAjaran = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->get();

        return view('admin.kelas.edit', compact('kelas', 'daftarGuru', 'daftarTahunAjaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kelas $kelas)
    {
        $kelas->update($this->validasiKelas($request));

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * Hapus kelas meng-cascade jadwal, tugas, kelompok, presensi, bahkan nilai pengumpulan muridnya,
     * jadi diblokir kalau masih dipakai.
     */
    public function destroy(Kelas $kelas)
    {
        if ($kelas->murid()->exists() || $kelas->jadwal()->exists() || $kelas->tugasKelas()->exists()
            || $kelas->pertemuan()->exists() || Kelompok::where('kelas_id', $kelas->id)->exists()) {
            return redirect()->route('admin.kelas.index')
                ->with('error', 'Kelas "' . $kelas->nama_kelas . '" masih memiliki murid, jadwal, tugas, atau presensi, jadi tidak bisa dihapus.');
        }

        $kelas->delete();

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }

    // validasi form kelas, dipakai store dan update
    protected function validasiKelas(Request $request)
    {
        return $request->validate([
            'tahun_ajaran_id' => ['nullable', 'integer', 'exists:tahun_ajarans,id'],
            'nama_kelas' => ['required', 'string', 'max:100'],
            // wali kelas opsional dan hanya boleh akun guru
            'wali_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'guru')],
        ], [
            'tahun_ajaran_id.exists' => 'Tahun ajaran yang dipilih tidak valid.',
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.max' => 'Nama kelas maksimal 100 karakter.',
            'wali_id.exists' => 'Wali kelas yang dipilih tidak valid.',
        ]);
    }
}
