<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KaryaController extends Controller
{
    // Data: karya, users, apresiasi (docs: Gallery Karya)
    // Halaman daftar & detail dipakai guru dan murid, view-nya dipilih dari role (guru.karya.* / murid.karya.*)

    /**
     * Display a listing of the resource.
     * Kartu karya: nama pembuat, kotak deskripsi, judul, bintang + nilai rata-rata apresiasi.
     */
    public function index()
    {
        $daftarKarya = Karya::with(['user', 'apresiasi'])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view(Auth::user()->role . '.karya.index', compact('daftarKarya'));
    }

    /**
     * Show the form for creating a new resource. (khusus murid)
     * Form: judul, tautan, berkas, deskripsi.
     */
    public function create()
    {
        return view('murid.karya.create');
    }

    /**
     * Store a newly created resource in storage. (khusus murid)
     * judul & deskripsi wajib, tautan dan berkas opsional (docs: Tambah karya).
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tautan' => ['nullable', 'url', 'max:255'],
            'berkas' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi,webm,pdf,doc,docx,ppt,pptx,xls,xlsx', 'max:20480'],
            'deskripsi' => ['required', 'string'],
        ], [
            // text error yang akan muncul
            'judul.required' => 'Judul karya wajib diisi.',
            'judul.max' => 'Judul karya maksimal 255 karakter.',
            'tautan.url' => 'Format tautan tidak valid (harus diawali http:// atau https://).',
            'tautan.max' => 'Tautan maksimal 255 karakter.',
            'berkas.file' => 'Berkas tidak valid.',
            'berkas.uploaded' => 'Berkas gagal diunggah, ukurannya melebihi batas server.',
            'berkas.mimes' => 'Berkas harus berupa foto, video, atau dokumen.',
            'berkas.max' => 'Ukuran berkas maksimal 20 MB.',
            'deskripsi.required' => 'Deskripsi karya wajib diisi.',
        ]);

        // kalau input file berkas ada, proses simpan file ke storage
        if ($request->file('berkas')) {
            $berkas = $request->file('berkas');
            // nama file: waktu upload + id murid + ekstensi, supaya tidak sama antar murid
            $namaBerkas = time() . '_' . $user->id . '.' . $berkas->getClientOriginalExtension();
            // disk('public') = storage/app/public (bisa dibuka lewat public/storage setelah storage:link)
            Storage::disk('public')->putFileAs('karya', $berkas, $namaBerkas);
            $validatedData['berkas'] = Storage::url('karya/' . $namaBerkas);
        }

        Karya::create([
            'user_id' => $user->id,
            'judul' => $validatedData['judul'],
            'deskripsi' => $validatedData['deskripsi'],
            'tautan' => $validatedData['tautan'] ?? null,
            'berkas' => $validatedData['berkas'] ?? null,
        ]);

        return redirect()->route('murid.karya.index')->with('success', 'Karya berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     * Detail karya + form "Beri Apresiasi" + daftar apresiasi.
     */
    public function show(Karya $karya)
    {
        $karya->load(['user', 'apresiasi.user']);
        // apresiasi yang sudah pernah dikirim user ini (aturan: satu apresiasi per user per karya)
        $apresiasiSaya = $karya->apresiasi->firstWhere('user_id', Auth::user()->id);

        return view(Auth::user()->role . '.karya.show', compact('karya', 'apresiasiSaya'));
    }

    // ===================== PUBLIK (TANPA LOGIN) =====================
    // Galeri karya terbuka untuk semua orang, termasuk tamu; tamu hanya bisa melihat.

    /**
     * Galeri karya publik: semua karya dari semua murid.
     */
    public function publikIndex()
    {
        $daftarKarya = Karya::with(['user.kelas', 'apresiasi'])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('publik.karya.index', compact('daftarKarya'));
    }

    /**
     * Detail karya publik: pengunjung yang sudah login tetap bisa memberi apresiasi.
     */
    public function publikShow(Karya $karya)
    {
        $karya->load(['user.kelas', 'apresiasi.user']);
        // apresiasi yang sudah pernah dikirim pengunjung ini (null bila tamu / belum pernah)
        $apresiasiSaya = Auth::check() ? $karya->apresiasi->firstWhere('user_id', Auth::user()->id) : null;

        return view('publik.karya.show', compact('karya', 'apresiasiSaya'));
    }
}
