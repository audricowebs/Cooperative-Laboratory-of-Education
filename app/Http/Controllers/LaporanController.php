<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    // Data: laporan, users (docs: Laporan Pribadi)

    // ===================== KHUSUS GURU =====================

    /**
     * Display a listing of the resource.
     * Dua sisi: kiri daftar kartu laporan, kanan Panduan Laporan Pribadi.
     */
    public function index()
    {
        // laporan bersifat privat: guru hanya melihat laporan yang ditujukan kepadanya
        $daftarLaporan = Laporan::with(['pelapor', 'guru'])
            ->where('guru_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('guru.laporan.index', compact('daftarLaporan'));
    }

    /**
     * Display the specified resource.
     * Detail laporan (hanya dibaca): jenis masalah, deskripsi, bukti, identitas pelapor.
     */
    public function show(Laporan $laporan)
    {
        // hanya laporan yang ditujukan ke guru ini
        if ((int) $laporan->guru_id !== (int) Auth::user()->id) {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $laporan->load(['pelapor', 'guru']);

        return view('guru.laporan.show', compact('laporan'));
    }

    // ===================== KHUSUS MURID =====================

    /**
     * Show the form for creating a new resource.
     * Form: guru penerima (chips), jenis masalah, bukti (gambar), telp pelapor, telp pelaku, deskripsi.
     */
    public function create()
    {
        // guru penerima: semua akun guru (tampil sebagai chips mata pelajaran sesuai Figma)
        $daftarGuru = User::with('mapelList')->where('role', 'guru')->orderBy('nama_lengkap')->get();

        return view('murid.laporan.create', compact('daftarGuru'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            // jenis masalah: teks bebas sesuai Figma ("Masalah apa yang ingin kamu laporkan?")
            'jenis_masalah' => ['required', 'string', 'max:255'],
            'guru_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'guru')],
            'bukti_png' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:20480'],
            'telp_pelapor' => ['required', 'string', 'max:25'],
            'deskripsi' => ['required', 'string'],
        ], [
            // text error yang akan muncul
            'jenis_masalah.required' => 'Jenis masalah wajib diisi.',
            'jenis_masalah.max' => 'Jenis masalah maksimal 255 karakter.',
            'guru_id.required' => 'Pilih guru penerima laporan.',
            'guru_id.integer' => 'Guru penerima tidak valid.',
            'guru_id.exists' => 'Guru penerima tidak valid.',
            'bukti_png.file' => 'Bukti tidak valid.',
            'bukti_png.uploaded' => 'Bukti gagal diunggah, ukurannya melebihi batas server.',
            'bukti_png.mimes' => 'Bukti harus berupa gambar.',
            'bukti_png.max' => 'Ukuran bukti maksimal 20 MB.',
            'telp_pelapor.required' => 'Nomor telephone Anda wajib diisi.',
            'telp_pelapor.max' => 'Nomor telephone maksimal 25 karakter.',
            'deskripsi.required' => 'Deskripsi laporan wajib diisi.',
        ]);

        // kalau input bukti ada, proses simpan gambar ke disk privat (local)
        if ($request->file('bukti_png')) {
            $bukti = $request->file('bukti_png');
            // nama file: waktu upload + id murid + ekstensi, supaya tidak sama antar murid
            $namaBukti = time() . '_' . $user->id . '.' . $bukti->getClientOriginalExtension();
            Storage::disk('local')->putFileAs('bukti-laporan', $bukti, $namaBukti);
            $validatedData['bukti_png'] = 'bukti-laporan/' . $namaBukti;
        }

        Laporan::create([
            'pelapor_id' => $user->id,
            'guru_id' => $validatedData['guru_id'],
            'jenis_masalah' => $validatedData['jenis_masalah'],
            'deskripsi' => $validatedData['deskripsi'],
            'telp_pelapor' => $validatedData['telp_pelapor'],
            'bukti_png' => $validatedData['bukti_png'] ?? null,
        ]);

        return redirect()->route('murid.laporan.create')->with('success', 'Laporan berhasil dikirim.');
    }

    /**
     * Sajikan bukti laporan lewat route ber-otorisasi.
     * Hanya pelapor, guru penerima, dan admin yang boleh membuka.
     */
    public function bukti(Laporan $laporan)
    {
        $user = Auth::user();

        $boleh = $user->role === 'admin'
            || (int) $laporan->pelapor_id === (int) $user->id
            || (int) $laporan->guru_id === (int) $user->id;

        abort_unless($boleh, 404);

        return $this->berkasPrivat($laporan->bukti_png);
    }
}
