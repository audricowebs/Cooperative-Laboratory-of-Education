<?php

namespace App\Http\Controllers;

use App\Exports\AkunKredensialSementaraExport;
use App\Exports\TemplateAkunExport;
use App\Http\Requests\ImportAkunRequest;
use App\Http\Requests\StoreAkunRequest;
use App\Http\Requests\UpdateAkunRequest;
use App\Imports\AkunImport;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AdminAkunController extends Controller
{
    // Data: users, kelas, mapel — admin hanya mengelola akun guru & murid (akun admin dibuat lewat seeder)

    /**
     * Daftar akun guru & murid (bisa difilter per role dan dicari berdasarkan nama).
     */
    public function index(Request $request)
    {
        $role = $request->query('role');
        $search = trim((string) $request->query('search'));

        $daftarAkun = User::with(['kelas', 'mapelList'])
            ->whereIn('role', ['guru', 'murid'])
            ->when(in_array($role, ['guru', 'murid']), fn ($query) => $query->where('role', $role))
            ->when($search !== '', fn ($query) => $query->where('nama_lengkap', 'like', "%{$search}%"))
            ->orderBy('nama_lengkap')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.akun.index', compact('daftarAkun', 'role', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $daftarMapel = Mapel::orderBy('nama_mapel')->get();

        return view('admin.akun.create', ['akun' => null, 'daftarKelas' => $daftarKelas, 'daftarMapel' => $daftarMapel]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAkunRequest $request)
    {
        $validatedData = $request->validated();

        [$dataAkun, $mapelDiampu] = $this->pisahkanData($validatedData);

        $akun = User::create($dataAkun + ['wajib_ganti_password' => true]);
        // guru bisa mengampu lebih dari satu mapel (tabel guru_mapel)
        $akun->mapelList()->sync($mapelDiampu);

        return redirect()->route('admin.akun.index')->with('success', 'Akun ' . $validatedData['role'] . ' berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $akun)
    {
        // akun admin tidak bisa diubah dari halaman ini (dikelola lewat seeder/database)
        if ($akun->role === 'admin') {
            return redirect()->route('admin.akun.index')->with('error', 'Akun admin tidak bisa diubah dari halaman ini.');
        }

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $daftarMapel = Mapel::orderBy('nama_mapel')->get();

        return view('admin.akun.edit', ['daftarKelas' => $daftarKelas, 'daftarMapel' => $daftarMapel] + compact('akun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAkunRequest $request, User $akun)
    {
        if ($akun->role === 'admin') {
            return redirect()->route('admin.akun.index')->with('error', 'Akun admin tidak bisa diubah dari halaman ini.');
        }

        $validatedData = $request->validated();

        // password kosong berarti tidak diganti (jangan sampai menyimpan password kosong)
        if (empty($validatedData['password'])) {
            unset($validatedData['password']);
        }

        [$dataAkun, $mapelDiampu] = $this->pisahkanData($validatedData);

        if (! empty($dataAkun['password'])) {
            $dataAkun['wajib_ganti_password'] = true;
        }

        $akun->update($dataAkun);
        $akun->mapelList()->sync($mapelDiampu);

        return redirect()->route('admin.akun.index')->with('success', 'Akun berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * Database memakai cascade, jadi akun yang masih dipakai data lain diblokir supaya nilai/tugas tidak ikut hilang.
     */
    public function destroy(User $akun)
    {
        // akun admin hanya bisa dikelola lewat seeder/database
        if ($akun->role === 'admin') {
            return redirect()->route('admin.akun.index')->with('error', 'Akun admin tidak bisa dihapus dari halaman ini.');
        }

        // guru: semua tugasnya (termasuk kelompok & nilai murid) ikut terhapus lewat cascade,
        // begitu juga materi, pertemuan presensi, dan absensi kehadirannya
        if ($akun->role === 'guru' && ($akun->tugasDibuat()->exists() || $akun->laporanDiterima()->exists()
            || $akun->materiDibuat()->exists() || $akun->pertemuanDibuat()->exists() || $akun->absensiGuru()->exists())) {
            return redirect()->route('admin.akun.index')
                ->with('error', $akun->nama_lengkap . ' masih memiliki tugas, materi, presensi, atau laporan pribadi. Hapus dulu datanya, atau gunakan akun ini terus.');
        }

        // murid: nilai pengumpulan, karya, keanggotaan kelompok, presensi, dan laporan ikut terhapus lewat cascade
        if ($akun->role === 'murid' && ($akun->pengumpulan()->exists() || $akun->karya()->exists()
            || $akun->anggotaKelompok()->exists() || $akun->absensiMurid()->exists() || $akun->laporanDikirim()->exists())) {
            return redirect()->route('admin.akun.index')
                ->with('error', $akun->nama_lengkap . ' masih memiliki data (nilai, karya, kelompok, presensi, atau laporan). Akun tidak bisa dihapus.');
        }

        $akun->delete();

        return redirect()->route('admin.akun.index')->with('success', 'Akun berhasil dihapus.');
    }

    // pisahkan isian form jadi [data kolom users, daftar id mapel yang diampu].
    // detail tambahan dirapikan sesuai peran: guru tidak punya kelas/rayon, murid tidak mengampu mapel.
    protected function pisahkanData(array $validatedData): array
    {
        $role = $validatedData['role'];
        $mapelDiampu = $role === 'guru' ? ($validatedData['mapel'] ?? []) : [];

        unset($validatedData['mapel']);

        if ($role === 'guru') {
            $validatedData['kelas_id'] = null;
            $validatedData['rayon'] = null;
        }

        return [$validatedData, $mapelDiampu];
    }

    // ===================== IMPORT AKUN DARI EXCEL =====================

    /**
     * Halaman import akun massal: unduh template + unggah file.
     */
    public function importForm()
    {
        return view('admin.akun.import');
    }

    /**
     * Unduh template Excel berisi contoh isian akun guru & murid.
     */
    public function importTemplate()
    {
        return Excel::download(new TemplateAkunExport, 'template-import-akun.xlsx');
    }

    /**
     * Proses file Excel: setiap baris dibuat jadi akun. Baris yang tidak valid dilewati dan dilaporkan.
     * Kolom sesuai template: nama_lengkap, username, email, role, kelas, rayon, mapel.
     */
    public function importStore(ImportAkunRequest $request)
    {
        $import = new AkunImport();
        Excel::import($import, $request->file('file'));

        if ($import->jumlahDiproses() === 0) {
            return redirect()->route('admin.akun.import')
                ->with('error', 'File tidak berisi data akun (hanya judul kolom atau kosong).');
        }

        $berhasil = $import->jumlahBerhasil();
        $errors = $import->daftarError();

        if ($berhasil === 0) {
            return redirect()->route('admin.akun.import')
                ->with('error', 'Tidak ada akun yang berhasil diimport.')
                ->with('importErrors', $errors);
        }

        $request->session()->flash('importErrors', $errors);

        $response = Excel::download(
            new AkunKredensialSementaraExport($import->kredensialSementara()),
            'kredensial-sementara-' . now()->format('Ymd-His') . '.xlsx'
        );
        $response->headers->set('Cache-Control', 'private, no-store, no-cache, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}
