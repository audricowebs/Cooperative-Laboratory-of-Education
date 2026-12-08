<?php

namespace App\Http\Controllers;

use App\Http\Requests\KenaikanKelasRequest;
use App\Http\Requests\StoreTahunAjaranRequest;
use App\Http\Requests\UpdateTahunAjaranRequest;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminTahunAjaranController extends Controller
{
    /**
     * Daftar tahun ajaran & panel kenaikan kelas massal.
     */
    public function index()
    {
        $daftarTahunAjaran = TahunAjaran::withCount(['kelas', 'jadwal'])
            ->orderByDesc('is_active')
            ->orderByDesc('nama')
            ->orderBy('semester')
            ->get();

        $daftarKelas = Kelas::with('tahunAjaran')
            ->withCount('murid')
            ->orderBy('nama_kelas')
            ->get();

        $muridPerKelas = User::where('role', 'murid')
            ->whereNotNull('kelas_id')
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'username', 'kelas_id'])
            ->groupBy('kelas_id');

        return view('admin.tahun-ajaran.index', compact('daftarTahunAjaran', 'daftarKelas', 'muridPerKelas'));
    }

    public function create()
    {
        return view('admin.tahun-ajaran.create', ['tahunAjaran' => null]);
    }

    public function store(StoreTahunAjaranRequest $request)
    {
        $validated = $request->validated();
        $aktif = (bool) ($validated['is_active'] ?? false);

        DB::transaction(function () use ($validated, $aktif) {
            if ($aktif) {
                TahunAjaran::query()->update(['is_active' => false]);
            }

            TahunAjaran::create([
                'nama' => $validated['nama'],
                'semester' => $validated['semester'],
                'is_active' => $aktif,
            ]);
        });

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function edit(TahunAjaran $tahunAjaran)
    {
        return view('admin.tahun-ajaran.edit', compact('tahunAjaran'));
    }

    public function update(UpdateTahunAjaranRequest $request, TahunAjaran $tahunAjaran)
    {
        $validated = $request->validated();
        $aktif = (bool) ($validated['is_active'] ?? false);

        DB::transaction(function () use ($tahunAjaran, $validated, $aktif) {
            if ($aktif) {
                TahunAjaran::where('id', '!=', $tahunAjaran->id)->update(['is_active' => false]);
            }

            $tahunAjaran->update([
                'nama' => $validated['nama'],
                'semester' => $validated['semester'],
                'is_active' => $aktif,
            ]);
        });

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    /**
     * Tetapkan tahun ajaran terpilih sebagai tahun ajaran aktif.
     */
    public function aktifkan(TahunAjaran $tahunAjaran)
    {
        DB::transaction(function () use ($tahunAjaran) {
            TahunAjaran::query()->update(['is_active' => false]);
            $tahunAjaran->update(['is_active' => true]);
        });

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran "' . $tahunAjaran->labelLengkap() . '" diaktifkan.');
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->is_active) {
            return redirect()->route('admin.tahun-ajaran.index')
                ->with('error', 'Tahun ajaran yang sedang aktif tidak dapat dihapus.');
        }

        if ($tahunAjaran->kelas()->exists() || $tahunAjaran->jadwal()->exists()) {
            return redirect()->route('admin.tahun-ajaran.index')
                ->with('error', 'Tahun ajaran masih memiliki data kelas atau jadwal.');
        }

        $tahunAjaran->delete();

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    /**
     * Proses kenaikan kelas massal: pindahkan murid terpilih dari kelas asal ke kelas tujuan.
     */
    public function kenaikanKelas(KenaikanKelasRequest $request)
    {
        $validated = $request->validated();
        $kelasAsal = Kelas::findOrFail($validated['kelas_asal_id']);
        $kelasTujuan = Kelas::findOrFail($validated['kelas_tujuan_id']);
        $muridIds = array_map('intval', $validated['murid_ids']);

        $jumlahDipindah = DB::transaction(function () use ($muridIds, $kelasAsal, $kelasTujuan) {
            return User::where('role', 'murid')
                ->where('kelas_id', $kelasAsal->id)
                ->whereIn('id', $muridIds)
                ->update(['kelas_id' => $kelasTujuan->id]);
        });

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', "{$jumlahDipindah} murid berhasil dinaikkan dari {$kelasAsal->nama_kelas} ke {$kelasTujuan->nama_kelas}.");
    }
}
