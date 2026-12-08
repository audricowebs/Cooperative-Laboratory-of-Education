<?php

namespace App\Http\Controllers;

use App\Exports\TemplateJadwalExport;
use App\Http\Requests\ImportJadwalRequest;
use App\Imports\JadwalImport;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AdminJadwalController extends Controller
{
    // Data: jadwal, kelas, mapel — dikelola admin, tampil di beranda murid & guru

    // urutan hari yang dipakai mengurutkan tabel jadwal
    protected const URUTAN_HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    /**
     * Daftar jadwal (bisa difilter per kelas), urut dari hari pertama lalu jam mulai.
     */
    public function index(Request $request)
    {
        $kelasId = $request->integer('kelas');
        $tahunAjaranId = $request->integer('tahun_ajaran');

        $daftarJadwal = Jadwal::with(['kelas', 'mapel', 'tahunAjaran'])
            ->when($kelasId > 0, fn ($query) => $query->where('kelas_id', $kelasId))
            ->when($tahunAjaranId > 0, fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaranId))
            ->get();

        // urutan hari di SQL berbeda antar database, jadi pengurutan hari dilakukan di PHP
        $daftarJadwal = $daftarJadwal->sort(function ($a, $b) {
            $selisih = array_search($a->hari, self::URUTAN_HARI) <=> array_search($b->hari, self::URUTAN_HARI);
            return $selisih !== 0 ? $selisih : strcmp($a->jam_mulai, $b->jam_mulai);
        })->values();

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $daftarTahunAjaran = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->get();

        return view('admin.jadwal.index', compact('daftarJadwal', 'daftarKelas', 'kelasId', 'daftarTahunAjaran', 'tahunAjaranId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $daftarMapel = Mapel::orderBy('nama_mapel')->get();
        $daftarTahunAjaran = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->get();

        return view('admin.jadwal.create', [
            'jadwal' => null,
            'daftarKelas' => $daftarKelas,
            'daftarMapel' => $daftarMapel,
            'daftarTahunAjaran' => $daftarTahunAjaran,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $this->validasiJadwal($request);
        $validatedData['tahun_ajaran_id'] = $validatedData['tahun_ajaran_id'] ?? TahunAjaran::aktif()?->id;

        Jadwal::create($validatedData);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jadwal $jadwal)
    {
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $daftarMapel = Mapel::orderBy('nama_mapel')->get();
        $daftarTahunAjaran = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->get();

        return view('admin.jadwal.edit', [
            'daftarKelas' => $daftarKelas,
            'daftarMapel' => $daftarMapel,
            'daftarTahunAjaran' => $daftarTahunAjaran,
        ] + compact('jadwal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jadwal $jadwal)
    {
        $jadwal->update($this->validasiJadwal($request));

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * Jadwal tidak dipakai tabel lain, jadi bebas dihapus.
     */
    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    // ===================== IMPORT JADWAL DARI EXCEL =====================

    /**
     * Halaman import jadwal massal: unduh template + unggah file.
     */
    public function importForm()
    {
        return view('admin.jadwal.import');
    }

    /**
     * Unduh template Excel berisi contoh isian jadwal.
     */
    public function importTemplate()
    {
        return Excel::download(new TemplateJadwalExport, 'template-import-jadwal.xlsx');
    }

    /**
     * Proses file Excel: setiap baris dibuat jadi jadwal. Baris yang tidak valid dilewati dan dilaporkan.
     * Kolom (urutan sesuai template): nama_kelas, nama_mapel, hari, jam_mulai, jam_selesai.
     */
    public function importStore(ImportJadwalRequest $request)
    {
        $import = new JadwalImport();
        Excel::import($import, $request->file('file'));

        if ($import->jumlahDiproses() === 0) {
            return redirect()->route('admin.jadwal.import')
                ->with('error', 'File tidak berisi data jadwal (hanya judul kolom atau kosong).');
        }

        $berhasil = $import->jumlahBerhasil();
        $errors = $import->daftarError();

        if ($berhasil === 0) {
            return redirect()->route('admin.jadwal.import')
                ->with('error', 'Tidak ada jadwal yang berhasil diimport.')
                ->with('importErrors', $errors);
        }

        return redirect()->route('admin.jadwal.import')
            ->with('success', "{$berhasil} jadwal berhasil diimport.")
            ->with('importErrors', $errors);
    }

    // validasi form jadwal, dipakai store dan update
    protected function validasiJadwal(Request $request)
    {
        return $request->validate([
            'tahun_ajaran_id' => ['nullable', 'integer', 'exists:tahun_ajarans,id'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'mapel_id' => ['required', 'integer', 'exists:mapel,id'],
            'hari' => ['required', 'in:' . implode(',', self::URUTAN_HARI)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            // jam selesai harus setelah jam mulai
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ], [
            'tahun_ajaran_id.exists' => 'Tahun ajaran yang dipilih tidak valid.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'mapel_id.exists' => 'Mata pelajaran yang dipilih tidak valid.',
            'hari.required' => 'Hari wajib dipilih.',
            'hari.in' => 'Hari yang dipilih tidak valid.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);
    }
}
