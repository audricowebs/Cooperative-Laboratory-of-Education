<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Materi;
use App\Models\User;
use App\Notifications\MateriBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    // ===================== KHUSUS GURU =====================
    // Bank materi: guru mengunggah bahan ajar per mapel yang diampu, murid mengunduhnya.

    /**
     * Daftar materi milik guru yang login.
     * (nama method harus `index` karena dipanggil lewat Route::resource)
     */
    public function index()
    {
        $daftarMateri = Materi::with(['mapel'])
            ->withCount('komentars')
            ->where('guru_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('guru.materi.index', compact('daftarMateri'));
    }

    /**
     * Detail materi beserta forum diskusi (komentar) untuk Guru.
     */
    public function show(Materi $materi)
    {
        if ($tolak = $this->tolakBukanPemilik($materi)) {
            return $tolak;
        }

        $materi->load(['mapel', 'guru', 'komentars.user']);

        return view('guru.materi.show', compact('materi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // guru hanya bisa memilih mapel yang dia ampu
        $daftarMapelSaya = Auth::user()->mapelList()->orderBy('nama_mapel')->get();

        return view('guru.materi.create', ['materi' => null, 'daftarMapelSaya' => $daftarMapelSaya]);
    }

    /**
     * Store a newly created resource in storage.
     * Isi berkas dan/atau tautan: minimal salah satu, biarkan murid punya yang bisa dibuka.
     */
    public function store(Request $request)
    {
        $validatedData = $this->validasiMateri($request);

        if (! $this->mapelDiampu(Auth::user(), $validatedData['mapel_id'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Mata pelajaran yang dipilih bukan mapel yang Anda ampu.');
        }

        $validatedData['berkas'] = $this->simpanBerkas($request);
        $validatedData['guru_id'] = Auth::user()->id;

        $materi = Materi::create($validatedData);

        $kelasIds = Jadwal::where('mapel_id', $materi->mapel_id)->pluck('kelas_id')->unique();
        if ($kelasIds->isNotEmpty()) {
            $penerima = User::where('role', 'murid')
                ->whereIn('kelas_id', $kelasIds)
                ->get();

            if ($penerima->isNotEmpty()) {
                Notification::send($penerima, new MateriBaruNotification($materi));
            }
        }

        return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Materi $materi)
    {
        if ($tolak = $this->tolakBukanPemilik($materi)) {
            return $tolak;
        }

        $daftarMapelSaya = Auth::user()->mapelList()->orderBy('nama_mapel')->get();

        return view('guru.materi.edit', compact('materi', 'daftarMapelSaya'));
    }

    /**
     * Update the specified resource in storage.
     * berkas opsional: kalau tidak mengunggah berkas baru, berkas lama tetap dipakai.
     */
    public function update(Request $request, Materi $materi)
    {
        if ($tolak = $this->tolakBukanPemilik($materi)) {
            return $tolak;
        }

        $validatedData = $this->validasiMateri($request, $materi);

        if (! $this->mapelDiampu(Auth::user(), $validatedData['mapel_id'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Mata pelajaran yang dipilih bukan mapel yang Anda ampu.');
        }

        // berkas baru diunggah: simpan lalu hapus berkas lama supaya storage tidak menumpuk
        if ($request->file('berkas')) {
            $this->hapusBerkas($materi);
            $validatedData['berkas'] = $this->simpanBerkas($request);
        } else {
            // tanpa berkas baru: berkas lama tetap dipakai
            $validatedData['berkas'] = $materi->berkas;
        }

        $materi->update($validatedData);

        return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Materi $materi)
    {
        if ($tolak = $this->tolakBukanPemilik($materi)) {
            return $tolak;
        }

        $this->hapusBerkas($materi);
        $materi->delete();

        return redirect()->route('guru.materi.index')->with('success', 'Materi berhasil dihapus.');
    }

    // ===================== KHUSUS MURID =====================

    /**
     * Bank materi untuk murid: semua materi dari mapel yang ada di jadwal kelasnya,
     * dikelompokkan per mata pelajaran.
     */
    public function muridIndex()
    {
        $user = Auth::user();

        // mapel yang dipelajari murid = mapel pada jadwal kelasnya
        $mapelIds = Jadwal::where('kelas_id', $user->kelas_id)->pluck('mapel_id')->unique();

        $materiPerMapel = Materi::with(['mapel', 'guru'])
            ->withCount('komentars')
            ->whereIn('mapel_id', $mapelIds)
            ->orderBy('mapel_id')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(fn ($materi) => $materi->mapel->nama_mapel);

        return view('murid.materi.index', compact('materiPerMapel'));
    }

    /**
     * Detail materi & forum diskusi untuk Murid (hanya mapel yang ada di jadwal kelasnya).
     */
    public function muridShow(Materi $materi)
    {
        $user = Auth::user();

        $terjadwal = $user->kelas_id
            && Jadwal::where('kelas_id', $user->kelas_id)->where('mapel_id', $materi->mapel_id)->exists();

        abort_unless($terjadwal, 403, 'Anda tidak memiliki akses ke materi ini.');

        $materi->load(['mapel', 'guru', 'komentars.user']);

        return view('murid.materi.show', compact('materi'));
    }

    /**
     * Sajikan berkas materi lewat route ber-otorisasi.
     * Hanya guru pengampu dan murid di kelas yang menjadwalkan mapel ini.
     */
    public function berkas(Materi $materi)
    {
        $user = Auth::user();

        $boleh = (int) $materi->guru_id === (int) $user->id
            || ($user->kelas_id
                && Jadwal::where('kelas_id', $user->kelas_id)->where('mapel_id', $materi->mapel_id)->exists());

        abort_unless($boleh, 404);

        return $this->berkasPrivat($materi->berkas);
    }

    // ===================== BANTUAN =====================

    // validasi form materi, dipakai store dan update.
    // saat edit tanpa berkas baru, berkas lama tetap dianggap ada (tidak wajib unggah ulang).
    protected function validasiMateri(Request $request, ?Materi $materi = null)
    {
        $punyaBerkasLama = (bool) $materi?->berkas;

        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'mapel_id' => ['required', 'integer'],
            'deskripsi' => ['nullable', 'string'],
            'tautan' => [$punyaBerkasLama ? 'nullable' : 'required_without:berkas', 'nullable', 'url', 'max:255'],
            'berkas' => [$punyaBerkasLama ? 'nullable' : 'required_without:tautan', 'nullable', 'file',
                'mimes:jpg,jpeg,png,webp,pdf,doc,docx,ppt,pptx,xls,xlsx,mp4', 'max:20480'],
        ], [
            'judul.required' => 'Judul materi wajib diisi.',
            'judul.max' => 'Judul materi maksimal 255 karakter.',
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'tautan.required_without' => 'Isi tautan atau unggah berkas materi.',
            'tautan.url' => 'Format tautan tidak valid (harus diawali http:// atau https://).',
            'tautan.max' => 'Tautan maksimal 255 karakter.',
            'berkas.required_without' => 'Unggah berkas atau isi tautan materi.',
            'berkas.mimes' => 'Berkas harus berupa dokumen, gambar, atau video.',
            'berkas.max' => 'Ukuran berkas maksimal 20 MB.',
        ]);
    }

    // cek apakah mapel ini diampu guru; kalau tidak, kembalikan false
    protected function mapelDiampu($guru, $mapelId)
    {
        return $guru->mapelList()->whereKey($mapelId)->exists();
    }

    // simpan berkas materi ke disk privat (local), kembalikan path relatifnya
    protected function simpanBerkas(Request $request)
    {
        if (! $request->file('berkas')) {
            return null;
        }

        $berkas = $request->file('berkas');
        $namaBerkas = time() . '_' . Auth::id() . '.' . $berkas->getClientOriginalExtension();
        Storage::disk('local')->putFileAs('materi', $berkas, $namaBerkas);

        return 'materi/' . $namaBerkas;
    }

    // hapus berkas materi dari storage bila ada
    protected function hapusBerkas(Materi $materi)
    {
        if ($materi->berkas) {
            Storage::disk('local')->delete($materi->berkas);
        }
    }

    // cek apakah materi ini milik guru yang login; kalau bukan, kembalikan redirect-nya
    protected function tolakBukanPemilik(Materi $materi)
    {
        if ((int) $materi->guru_id !== (int) Auth::id()) {
            return redirect()->route('guru.materi.index')->with('error', 'Materi ini bukan milik Anda.');
        }

        return null;
    }
}
