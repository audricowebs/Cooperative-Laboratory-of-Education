<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class KaryaController extends Controller
{
    // Data: karya, users, apresiasi (docs: Gallery Karya)
    // Halaman daftar & detail dipakai guru dan murid, view-nya dipilih dari role (guru.karya.* / murid.karya.*)
    // Karya baru berstatus "menunggu" sampai disetujui wali kelas (lihat PersetujuanKaryaController).

    /**
     * Display a listing of the resource.
     * Galeri hanya menampilkan karya yang sudah disetujui; murid tetap melihat karyanya sendiri walau masih menunggu/ditolak.
     */
    public function index()
    {
        $user = Auth::user();

        $daftarKarya = Karya::with(['user', 'apresiasi'])
            ->where(function ($query) use ($user) {
                $query->where('status', 'disetujui');

                if ($user->role === 'murid') {
                    $query->orWhere('user_id', $user->id);
                }
            })
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // papan peringkat apresiasi: 3 karya disetujui dengan apresiasi terbanyak (dari data yang sama)
        $papanKarya = self::papanPeringkat($daftarKarya);

        return view(Auth::user()->role . '.karya.index', compact('daftarKarya', 'papanKarya'));
    }

    /**
     * Show the form for creating a new resource. (khusus murid)
     * Form: judul, tautan, berkas, deskripsi.
     */
    public function create()
    {
        $this->authorize('create', Karya::class);

        return view('murid.karya.create');
    }

    /**
     * Store a newly created resource in storage. (khusus murid)
     * judul & deskripsi wajib, tautan dan berkas opsional (docs: Tambah karya).
     * Karya baru langsung berstatus menunggu sampai disetujui wali kelas.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Karya::class);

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

        // kalau input file berkas ada, proses simpan file ke disk privat (local)
        if ($request->file('berkas')) {
            $berkas = $request->file('berkas');
            // nama file: waktu upload + id murid + supaya tidak sama antar murid
            $namaBerkas = time() . '_' . $user->id . '.' . $berkas->getClientOriginalExtension();
            // disk('local') = storage/app/private; disajikan lewat route ber-otorisasi (karya.berkas)
            Storage::disk('local')->putFileAs('karya', $berkas, $namaBerkas);
            $validatedData['berkas'] = 'karya/' . $namaBerkas;
        }

        Karya::create([
            'user_id' => $user->id,
            'judul' => $validatedData['judul'],
            'deskripsi' => $validatedData['deskripsi'],
            'tautan' => $validatedData['tautan'] ?? null,
            'berkas' => $validatedData['berkas'] ?? null,
            'status' => 'menunggu',
        ]);

        return redirect()->route('murid.karya.index')
            ->with('success', 'Karya berhasil dikirim. Menunggu persetujuan wali kelas sebelum tampil di galeri.');
    }

    /**
     * Show the form for editing the specified resource. (khusus murid, hanya karya miliknya)
     */
    public function edit(Karya $karya)
    {
        $this->authorize('update', $karya);

        return view('murid.karya.edit', ['karya' => $karya]);
    }

    /**
     * Update the specified resource in storage. (khusus murid, hanya karya miliknya)
     * berkas opsional: kalau tidak mengunggah berkas baru, berkas lama tetap dipakai.
     */
    public function update(Request $request, Karya $karya)
    {
        $this->authorize('update', $karya);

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

        // kalau ada berkas baru, simpan lalu hapus berkas lama supaya storage tidak menumpuk
        if ($request->file('berkas')) {
            $berkas = $request->file('berkas');
            $namaBerkas = time() . '_' . Auth::id() . '.' . $berkas->getClientOriginalExtension();
            Storage::disk('local')->putFileAs('karya', $berkas, $namaBerkas);

            if ($karya->berkas) {
                Storage::disk('local')->delete($karya->berkas);
            }

            $validatedData['berkas'] = 'karya/' . $namaBerkas;
        }

        // karya yang sudah disetujui/ditolak dan kemudian diedit harus diperiksa ulang wali kelas
        $karya->update([
            'judul' => $validatedData['judul'],
            'deskripsi' => $validatedData['deskripsi'],
            'tautan' => $validatedData['tautan'] ?? null,
            'berkas' => $validatedData['berkas'] ?? $karya->berkas,
            'status' => 'menunggu',
            'catatan_wali' => null,
            'disetujui_oleh' => null,
            'disetujui_pada' => null,
        ]);

        return redirect()->route('murid.karya.show', $karya->id)
            ->with('success', 'Karya berhasil diperbarui dan menunggu persetujuan wali kelas lagi.');
    }

    /**
     * Kirim ulang karya yang ditolak supaya diperiksa lagi oleh wali kelas. (khusus murid, hanya karya miliknya)
     */
    public function kirimUlang(Karya $karya)
    {
        $this->authorize('kirimUlang', $karya);

        // hanya karya yang ditolak yang perlu dikirim ulang
        if ($karya->status !== 'ditolak') {
            return redirect()->route('murid.karya.show', $karya->id)
                ->with('error', 'Karya ini tidak perlu dikirim ulang.');
        }

        $karya->update([
            'status' => 'menunggu',
            'catatan_wali' => null,
            'disetujui_oleh' => null,
            'disetujui_pada' => null,
        ]);

        return redirect()->route('murid.karya.show', $karya->id)
            ->with('success', 'Karya dikirim ulang. Menunggu persetujuan wali kelas.');
    }

    /**
     * Remove the specified resource from storage. (hanya guru / admin; murid tidak bisa menghapus karya)
     * Apresiasi untuk karya ini ikut terhapus (CASCADE).
     */
    public function destroy(Karya $karya)
    {
        $this->authorize('delete', $karya);

        $user = Auth::user();

        // hapus berkas dari storage juga
        if ($karya->berkas) {
            Storage::disk('local')->delete($karya->berkas);
        }

        $karya->delete();

        $ruteKembali = $user->role === 'admin' ? 'karya.publik' : 'guru.karya.index';

        return redirect()->route($ruteKembali)->with('success', 'Karya berhasil dihapus.');
    }

    /**
     * Display the specified resource.
     * Detail karya + form "Beri Apresiasi" + daftar apresiasi.
     * Karya yang belum disetujui hanya bisa dibuka oleh pembuatnya dan penyetujunya.
     */
    public function show(Karya $karya)
    {
        abort_unless(Gate::allows('view', $karya), 404);

        $karya->load(['user', 'apresiasi.user', 'komentars.user']);
        // apresiasi yang sudah pernah dikirim user ini (aturan: satu apresiasi per user per karya)
        $apresiasiSaya = $karya->apresiasi->firstWhere('user_id', Auth::user()->id);

        return view(Auth::user()->role . '.karya.show', compact('karya', 'apresiasiSaya'));
    }

    /**
     * Sajikan berkas karya lewat route ber-otorisasi.
     * Karya disetujui terbuka untuk umum; selain itu hanya pembuat/penyetuju (KaryaPolicy::view).
     */
    public function berkas(Karya $karya)
    {
        abort_unless(Gate::allows('view', $karya), 404);

        return $this->berkasPrivat($karya->berkas);
    }

    // ===================== PUBLIK (TANPA LOGIN) =====================
    // Galeri karya terbuka untuk semua orang, termasuk tamu; tamu hanya bisa melihat.

    /**
     * Galeri karya publik: semua karya yang sudah disetujui dari semua murid.
     */
    public function publikIndex()
    {
        $daftarKarya = Karya::with(['user.kelas', 'apresiasi'])
            ->disetujui()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // papan peringkat apresiasi juga tampil di galeri publik
        $papanKarya = self::papanPeringkat($daftarKarya);

        return view('publik.karya.index', compact('daftarKarya', 'papanKarya'));
    }

    // 3 karya disetujui dengan apresiasi terbanyak (dibedakan dengan rata-rata bintang kalau jumlahnya sama)
    protected static function papanPeringkat($daftarKarya)
    {
        return $daftarKarya
            ->filter(fn ($karyaItem) => $karyaItem->status === 'disetujui' && $karyaItem->apresiasi->isNotEmpty())
            ->sortByDesc(fn ($karyaItem) => [$karyaItem->apresiasi->count(), (float) $karyaItem->apresiasi->avg('rating')])
            ->take(3)
            ->values();
    }

    /**
     * Detail karya publik: pengunjung yang sudah login tetap bisa memberi apresiasi.
     */
    public function publikShow(Karya $karya)
    {
        abort_unless(Gate::allows('view', $karya), 404);

        $karya->load(['user.kelas', 'apresiasi.user', 'komentars.user']);
        // apresiasi yang sudah pernah dikirim pengunjung ini (null bila tamu / belum pernah)
        $apresiasiSaya = Auth::check() ? $karya->apresiasi->firstWhere('user_id', Auth::user()->id) : null;

        return view('publik.karya.show', compact('karya', 'apresiasiSaya'));
    }
}
