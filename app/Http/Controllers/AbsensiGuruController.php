<?php

namespace App\Http\Controllers;

use App\Models\AbsensiGuru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AbsensiGuruController extends Controller
{
    // ===================== KHUSUS GURU (HANYA LIHAT) =====================
    // Absensi kehadiran guru diisi oleh admin, bukan oleh guru sendiri, supaya datanya valid.
    // Halaman ini hanya menampilkan rekap & riwayat milik guru yang sedang login.

    /**
     * Halaman absensi guru: rekap bulan berjalan + riwayat (hanya lihat).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $hariIni = now()->startOfDay();

        $bulan = $this->bulanDari($request);
        $bulanIni = $bulan->isSameMonth($hariIni);

        // hari kerja yang dihitung: bulan berjalan sampai hari ini, bulan lalu sampai akhir bulannya
        $batas = $bulanIni ? $hariIni : $bulan->copy()->endOfMonth();
        $hariKerja = $this->hariKerja($bulan, $batas);

        $absensi = AbsensiGuru::where('user_id', $user->id)
            ->whereYear('tanggal', $bulan->year)
            ->whereMonth('tanggal', $bulan->month)
            ->get();

        $rekap = array_fill_keys(AbsensiGuru::STATUS, 0);
        foreach ($absensi as $item) {
            if (isset($rekap[$item->status])) {
                $rekap[$item->status]++;
            }
        }

        // hari kerja yang belum dicatat admin
        $belumDiisi = $hariKerja->filter(
            fn ($hari) => ! $absensi->contains(fn ($item) => $item->tanggal->isSameDay($hari))
        )->count();

        $riwayat = $absensi->sortByDesc('tanggal')->values();

        return view('guru.absensi-guru.index', compact(
            'user', 'bulan', 'bulanIni', 'rekap', 'belumDiisi', 'riwayat'
        ));
    }

    // ===================== KHUSUS ADMIN =====================

    /**
     * Rekap absensi semua guru pada bulan terpilih (admin).
     * Bisa menampilkan rincian per hari kerja untuk satu guru (?guru=id).
     */
    public function adminIndex(Request $request)
    {
        $hariIni = now()->startOfDay();

        $bulan = $this->bulanDari($request);
        $bulanIni = $bulan->isSameMonth($hariIni);

        // bulan berjalan: sampai hari ini; bulan lalu: sampai akhir bulan; bulan depan: tidak ada hari yang dihitung
        if ($bulanIni) {
            $batas = $hariIni;
        } elseif ($bulan->gt($hariIni)) {
            $batas = $bulan->copy()->startOfMonth()->subDay();
        } else {
            $batas = $bulan->copy()->endOfMonth();
        }
        $hariKerja = $this->hariKerja($bulan, $batas);

        $daftarGuru = User::with('mapelList')->where('role', 'guru')->orderBy('nama_lengkap')->orderBy('id')->get();

        $absensiSemua = AbsensiGuru::whereYear('tanggal', $bulan->year)->whereMonth('tanggal', $bulan->month)->get();

        // rekap per guru: jumlah tiap status + hari kerja yang belum diabsen
        $rekap = $daftarGuru->map(function ($guru) use ($absensiSemua, $hariKerja) {
            $milik = $absensiSemua->where('user_id', $guru->id);
            $total = array_fill_keys(AbsensiGuru::STATUS, 0);

            foreach ($milik as $item) {
                if (isset($total[$item->status])) {
                    $total[$item->status]++;
                }
            }

            $hariKerjaDiisi = $hariKerja->filter(
                fn ($hari) => $milik->contains(fn ($item) => $item->tanggal->isSameDay($hari))
            )->count();

            return [
                'guru' => $guru,
                'total' => $total,
                'belum' => max($hariKerja->count() - $hariKerjaDiisi, 0),
                // persentase hadir dihitung dari hari kerja yang sudah diabsen
                'persen' => $hariKerjaDiisi > 0 ? round(($total['Hadir'] / $hariKerjaDiisi) * 100, 1) : null,
            ];
        });

        // rincian satu guru per hari kerja (dipilih admin)
        $guruTerpilih = $daftarGuru->firstWhere('id', $request->integer('guru'));
        $detail = collect();

        if ($guruTerpilih) {
            $absensiGuru = $absensiSemua->where('user_id', $guruTerpilih->id)
                ->keyBy(fn ($item) => $item->tanggal->format('Y-m-d'));

            $detail = $hariKerja->map(fn ($hari) => [
                'tanggal' => $hari,
                'catatan' => $absensiGuru->get($hari->format('Y-m-d')),
            ]);
        }

        $jumlahHariKerja = $hariKerja->count();

        return view('admin.absensi-guru.index', compact(
            'bulan', 'bulanIni', 'rekap', 'guruTerpilih', 'detail', 'jumlahHariKerja', 'daftarGuru', 'hariKerja'
        ));
    }

    /**
     * Catat/ubah absensi seorang guru pada tanggal hari kerja terpilih (khusus admin).
     * Input absensi guru hanya boleh dilakukan admin supaya datanya valid.
     */
    public function adminSimpan(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', 'in:' . implode(',', AbsensiGuru::STATUS)],
            // Izin dan Sakit wajib disertai keterangan (misal: surat izin, sakit pilek)
            'keterangan' => ['required_if:status,Izin,Sakit', 'nullable', 'string', 'max:255'],
        ], [
            'user_id.required' => 'Pilih guru terlebih dahulu.',
            'user_id.exists' => 'Guru tidak ditemukan.',
            'tanggal.required' => 'Tanggal wajib dipilih.',
            'tanggal.date_format' => 'Tanggal tidak valid.',
            'status.required' => 'Status kehadiran wajib dipilih.',
            'status.in' => 'Status kehadiran tidak valid.',
            'keterangan.required_if' => 'Tulis keterangan untuk status Izin atau Sakit.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ]);

        $guru = User::where('role', 'guru')->find($validatedData['user_id']);
        if (! $guru) {
            return redirect()->back()->withInput()->with('error', 'Akun yang dipilih bukan guru.');
        }

        $tanggal = Carbon::parse($validatedData['tanggal'])->startOfDay();
        $hariIni = now()->startOfDay();

        if ($tanggal->isWeekend()) {
            return redirect()->back()->withInput()->with('error', 'Tanggal itu hari libur (Sabtu/Minggu), tidak perlu diabsen.');
        }

        if ($tanggal->gt($hariIni)) {
            return redirect()->back()->withInput()->with('error', 'Tidak bisa mengisi absensi untuk tanggal yang belum tiba.');
        }

        AbsensiGuru::updateOrCreate(
            ['user_id' => $guru->id, 'tanggal' => $tanggal->format('Y-m-d')],
            [
                'status' => $validatedData['status'],
                'keterangan' => $validatedData['keterangan'] ?? null,
                'waktu_isi' => now(),
            ]
        );

        return redirect()->route('admin.absensiguru.index', array_filter([
            'bulan' => $tanggal->format('Y-m'),
            'guru' => $guru->id,
        ]))->with('success', 'Absensi ' . $guru->nama_lengkap . ' tanggal ' . $tanggal->translatedFormat('d M Y') . ' tersimpan (' . $validatedData['status'] . ').');
    }

    // ===================== BANTUAN =====================

    // bulan yang dipilih dari ?bulan=YYYY-MM (tidak valid = bulan sekarang)
    protected function bulanDari(Request $request): Carbon
    {
        $nilai = (string) $request->query('bulan', now()->format('Y-m'));

        // dipaksa tanggal 1 supaya bulan pendek tidak meleset ke bulan berikutnya
        if (! preg_match('/^\d{4}-\d{2}$/', $nilai)) {
            return now()->startOfMonth();
        }

        try {
            return Carbon::parse($nilai . '-01')->startOfDay();
        } catch (\Throwable) {
            return now()->startOfMonth();
        }
    }

    // hari kerja (Senin-Jumat) dari awal bulan sampai tanggal batas
    protected function hariKerja(Carbon $bulan, Carbon $batas): \Illuminate\Support\Collection
    {
        $hari = collect();

        for ($tanggal = $bulan->copy()->startOfMonth(); $tanggal->lte($batas); $tanggal->addDay()) {
            if (! $tanggal->isWeekend()) {
                $hari->push($tanggal->copy());
            }
        }

        return $hari;
    }
}
