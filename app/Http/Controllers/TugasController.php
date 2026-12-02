<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Tugas;
use App\Models\TugasKelas;
use App\Models\TugasMurid;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TugasController extends Controller
{
    // ===================== KHUSUS GURU =====================
    // Data: tugas, tugas_kelas, kelas (docs: Tugas-Tugas guru)

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // guru hanya melihat tugas yang dia buat sendiri
        $daftarTugas = Tugas::with(['mapel', 'tugasKelas.kelas', 'tugasMurid'])
            ->where('guru_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('guru.tugas.index', compact('daftarTugas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $daftarMurid = User::with('kelas')->where('role', 'murid')->orderBy('nama_lengkap')->get();

        return view('guru.tugas.create', compact('daftarKelas', 'daftarMurid'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $guru = Auth::user();

        // tugas baru: tenggat tidak boleh sebelum waktu sekarang
        $validatedData = $this->validasiTugas($request, true);

        // mapel diambil otomatis dari akun guru (form tidak punya field mapel)
        if (! $guru->mapel_id) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Akun guru ini belum memiliki mata pelajaran, tugas belum bisa dibuat.');
        }

        [$kelasDipilih, $muridPerorangan] = $this->hitungPenerima($validatedData);

        // pakai transaction supaya tugas dan penerimanya tersimpan bersamaan
        DB::transaction(function () use ($validatedData, $guru, $kelasDipilih, $muridPerorangan) {
            $tugas = Tugas::create([
                'guru_id' => $guru->id,
                'mapel_id' => $guru->mapel_id,
                'judul' => $validatedData['judul'],
                'jenis' => $validatedData['jenis'],
                'tenggat' => Carbon::parse($validatedData['tenggat']),
                'deskripsi' => $validatedData['deskripsi'],
            ]);

            $this->simpanPenerima($tugas, $kelasDipilih, $muridPerorangan);
        });

        return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tugas $tugas)
    {
        // guru hanya boleh membuka tugas miliknya sendiri
        if ((int) $tugas->guru_id !== (int) Auth::user()->id) {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $tugas->load(['mapel', 'guru', 'tugasKelas.kelas', 'tugasMurid.user.kelas']);
        $jumlahPengumpulan = $tugas->pengumpulan()->count();

        return view('guru.tugas.show', compact('tugas', 'jumlahPengumpulan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tugas $tugas)
    {
        if ((int) $tugas->guru_id !== (int) Auth::user()->id) {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $tugas->load(['tugasKelas', 'tugasMurid']);
        // id kelas & murid yang sudah terpilih (untuk mencentang isian lama)
        $kelasDipilih = $tugas->tugasKelas->pluck('kelas_id')->all();
        $muridDipilih = $tugas->tugasMurid->pluck('user_id')->all();

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $daftarMurid = User::with('kelas')->where('role', 'murid')->orderBy('nama_lengkap')->get();

        return view('guru.tugas.edit', compact('tugas', 'daftarKelas', 'daftarMurid', 'kelasDipilih', 'muridDipilih'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tugas $tugas)
    {
        if ((int) $tugas->guru_id !== (int) Auth::user()->id) {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        // edit tugas: aturan sama, kecuali tenggat boleh waktu yang sudah lewat
        $validatedData = $this->validasiTugas($request, false);

        [$kelasDipilih, $muridPerorangan] = $this->hitungPenerima($validatedData);

        DB::transaction(function () use ($validatedData, $tugas, $kelasDipilih, $muridPerorangan) {
            $tugas->update([
                'judul' => $validatedData['judul'],
                'jenis' => $validatedData['jenis'],
                'tenggat' => Carbon::parse($validatedData['tenggat']),
                'deskripsi' => $validatedData['deskripsi'],
            ]);

            // penerima lama dihapus, lalu diisi ulang sesuai pilihan terbaru
            TugasKelas::where('tugas_id', $tugas->id)->delete();
            TugasMurid::where('tugas_id', $tugas->id)->delete();
            $this->simpanPenerima($tugas, $kelasDipilih, $muridPerorangan);
        });

        return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     * Penerima, kelompok + anggota, dan seluruh pengumpulan (termasuk nilai) ikut terhapus (CASCADE).
     */
    public function destroy(Tugas $tugas)
    {
        // guru hanya boleh menghapus tugas miliknya sendiri
        if ((int) $tugas->guru_id !== (int) Auth::user()->id) {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $tugas->delete();

        return redirect()->route('guru.tugas.index')->with('success', 'Tugas berhasil dihapus.');
    }

    // ===================== KHUSUS MURID =====================
    // Data: tugas, tugas_kelas, mapel, pengumpulan (docs: Tugas-Tugas murid)

    /**
     * Daftar tugas murid (bisa difilter berdasarkan mata pelajaran).
     */
    public function muridIndex(Request $request)
    {
        $user = Auth::user();
        $mapelId = $request->integer('mapel');

        $daftarTugas = Tugas::with(['mapel', 'guru'])->untukMurid($user);

        if ($mapelId > 0) {
            $daftarTugas->where('mapel_id', $mapelId);
        }

        $daftarTugas = $daftarTugas->orderBy('created_at', 'desc')->orderBy('id', 'desc')->get();

        // status pengumpulan murid untuk tiap tugas
        $pengumpulan = $user->pengumpulanTugas($daftarTugas->pluck('id')->all())->keyBy('tugas_id');

        $daftarMapel = Mapel::orderBy('nama_mapel')->get();

        return view('murid.tugas.index', compact('daftarTugas', 'daftarMapel', 'mapelId', 'pengumpulan'));
    }

    /**
     * Detail satu tugas untuk murid.
     */
    public function muridShow(string $id)
    {
        $user = Auth::user();

        $tugas = Tugas::with(['mapel', 'guru'])->untukMurid($user)->where('id', $id)->first();

        // tugas tidak ada / bukan untuk murid ini
        if (! $tugas) {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $pengumpulanSaya = $user->pengumpulanTugas([$tugas->id])->first();

        return view('murid.tugas.show', compact('tugas', 'pengumpulanSaya'));
    }

    // ===================== BANTUAN (dipakai store & update) =====================

    // validasi form tugas, dipakai oleh store dan update
    protected function validasiTugas(Request $request, bool $tugasBaru)
    {
        $aturanTenggat = ['required', 'date'];
        if ($tugasBaru) {
            $aturanTenggat[] = 'after_or_equal:now';
        }

        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            // minimal pilih satu kelas ATAU satu murid perorangan
            'kelas' => ['required_without:murid', 'array'],
            'kelas.*' => ['integer', 'distinct', 'exists:kelas,id'],
            'murid' => ['required_without:kelas', 'array'],
            'murid.*' => ['integer', 'distinct', Rule::exists('users', 'id')->where('role', 'murid')],
            'jenis' => ['required', 'in:Individu,Kelompok'],
            'tenggat' => $aturanTenggat,
            'deskripsi' => ['required', 'string'],
        ], [
            // text error yang akan muncul
            'judul.required' => 'Judul tugas wajib diisi.',
            'judul.max' => 'Judul tugas maksimal 255 karakter.',
            'kelas.required_without' => 'Pilih minimal satu kelas atau satu murid.',
            'kelas.array' => 'Pilihan kelas tidak valid.',
            'kelas.*.integer' => 'Kelas yang dipilih tidak valid.',
            'kelas.*.distinct' => 'Kelas yang dipilih tidak boleh ganda.',
            'kelas.*.exists' => 'Kelas yang dipilih tidak valid.',
            'murid.required_without' => 'Pilih minimal satu kelas atau satu murid.',
            'murid.array' => 'Pilihan murid tidak valid.',
            'murid.*.integer' => 'Murid yang dipilih tidak valid.',
            'murid.*.distinct' => 'Murid yang dipilih tidak boleh ganda.',
            'murid.*.exists' => 'Murid yang dipilih tidak valid.',
            'jenis.required' => 'Jenis tugas wajib dipilih.',
            'jenis.in' => 'Jenis tugas harus Individu atau Kelompok.',
            'tenggat.required' => 'Tenggat waktu wajib diisi.',
            'tenggat.date' => 'Format tenggat waktu tidak valid.',
            'tenggat.after_or_equal' => 'Tenggat waktu tidak boleh sebelum waktu sekarang.',
            'deskripsi.required' => 'Deskripsi tugas wajib diisi.',
        ]);
    }

    // hasilnya [kelas yang dipilih, murid perorangan]
    protected function hitungPenerima(array $validatedData)
    {
        $kelasDipilih = collect($validatedData['kelas'] ?? [])->map(fn ($id) => (int) $id);

        // murid perorangan: buang murid yang kelasnya sudah dipilih (sudah otomatis dapat tugas lewat kelas)
        $muridPerorangan = User::whereIn('id', $validatedData['murid'] ?? [])
            ->where('role', 'murid')
            ->get()
            ->reject(fn ($murid) => $kelasDipilih->contains((int) $murid->kelas_id))
            ->pluck('id');

        return [$kelasDipilih, $muridPerorangan];
    }

    // simpan penerima tugas ke tabel tugas_kelas dan tugas_murid
    protected function simpanPenerima(Tugas $tugas, $kelasDipilih, $muridPerorangan)
    {
        foreach ($kelasDipilih as $kelasId) {
            TugasKelas::create([
                'tugas_id' => $tugas->id,
                'kelas_id' => $kelasId,
            ]);
        }

        foreach ($muridPerorangan as $muridId) {
            TugasMurid::create([
                'tugas_id' => $tugas->id,
                'user_id' => $muridId,
            ]);
        }
    }
}
