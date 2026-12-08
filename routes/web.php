<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\PengumpulanController;
use App\Http\Controllers\KelompokController;
use App\Http\Controllers\SubTugasKelompokController;
use App\Http\Controllers\KaryaController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\ApresiasiController;
use App\Http\Controllers\PersetujuanKaryaController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\AbsensiGuruController;
use App\Http\Controllers\PoinController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\PublikController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\AdminAkunController;
use App\Http\Controllers\AdminMapelController;
use App\Http\Controllers\AdminKelasController;
use App\Http\Controllers\AdminJadwalController;
use App\Http\Controllers\AdminPengumumanController;
use App\Http\Controllers\AdminBeritaController;
use App\Http\Controllers\AdminDokumenController;
use App\Http\Controllers\AdminTahunAjaranController;
use App\Models\User;

// ===== Situs publik sekolah (tanpa login) =====
// Beranda publik menjadi halaman utama; pengguna yang sudah login tetap
// bisa masuk ke aplikasi lewat tombol "Buka Aplikasi" di navigasi.
Route::get('/', [PublikController::class, 'beranda'])->name('situs.beranda');
Route::get('/profil-sekolah', [PublikController::class, 'profil'])->name('situs.profil');
Route::get('/guru', [PublikController::class, 'guru'])->name('situs.guru');
Route::get('/berita', [PublikController::class, 'beritaIndex'])->name('situs.berita');
Route::get('/berita/{berita}', [PublikController::class, 'beritaShow'])->name('situs.berita.show');
Route::get('/kebijakan-privasi', [PublikController::class, 'kebijakanPrivasi'])->name('situs.privasi');
Route::get('/dokumen', [PublikController::class, 'dokumen'])->name('situs.dokumen');

// ===== Guest (hanya yang belum login) =====
Route::middleware(['isGuest'])->group(function () {
    Route::get('/login', function () {
        return view('login');
    })->name('login');

    Route::post('/login', [UserController::class, 'login'])->name('login.store');
});

// ===== Publik (tanpa login): galeri karya & halaman profil publik siswa =====
Route::get('/karya', [KaryaController::class, 'publikIndex'])->name('karya.publik');
Route::get('/karya/{karya}', [KaryaController::class, 'publikShow'])->name('karya.publik.show');
// berkas karya: publik hanya untuk karya disetujui; selain itu dicek lewat KaryaPolicy::view()
Route::get('/karya/{karya}/berkas', [KaryaController::class, 'berkas'])->name('karya.berkas');
Route::get('/siswa/{username}', [PortofolioController::class, 'show'])->name('siswa.publik');

// kompatibilitas tautan lama: /portofolio & /profil dialihkan permanen (301) ke halaman siswa
Route::get('/portofolio/{username}', fn (string $username) =>
    redirect()->route('siswa.publik', $username, 301));
Route::get('/profil/{user}', function (User $user) {
    abort_if($user->role !== 'murid', 404);

    return redirect()->route('siswa.publik', $user->username, 301);
});

// ===== Wajib login =====
Route::middleware(['isLoggedIn', 'wajibGantiPassword'])->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

    Route::get('akun-saya/ganti-password-awal', [UserController::class, 'formPasswordAwal'])
        ->name('akun.password-awal.form');
    Route::put('akun-saya/ganti-password-awal', [UserController::class, 'passwordAwalUpdate'])
        ->name('akun.password-awal.update');

    // notifikasi in-app untuk semua role yang login
    Route::post('notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::post('notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.bacaSemua');

    // forum diskusi / komentar polymorphic (Materi & Karya)
    Route::post('komentar', [KomentarController::class, 'store'])->name('komentar.store');
    Route::delete('komentar/{komentar}', [KomentarController::class, 'destroy'])->name('komentar.destroy');

    // apresiasi karya: satu route untuk semua role (guru/murid/admin),
    // otorisasi dipusatkan di KaryaPolicy (bukan dari nama route per role)
    Route::post('karya/{karya}/apresiasi', [ApresiasiController::class, 'store'])->name('karya.apresiasi.store');

    // berkas privat: disajikan lewat route ber-otorisasi, bukan URL disk publik
    Route::get('laporan/{laporan}/bukti', [LaporanController::class, 'bukti'])->name('laporan.bukti');
    Route::get('pengumpulan/{pengumpulan}/berkas', [PengumpulanController::class, 'berkas'])->name('pengumpulan.berkas');
    Route::get('riwayat-pengumpulan/{riwayat}/berkas', [PengumpulanController::class, 'berkasRiwayat'])->name('riwayat-pengumpulan.berkas');
    Route::get('materi/{materi}/berkas', [MateriController::class, 'berkas'])->name('materi.berkas');

    // akun sendiri: semua role bisa mengubah profil & mengganti passwordnya sendiri
    Route::get('akun-saya', [UserController::class, 'akun'])->name('akun.saya');
    Route::put('akun-saya', [UserController::class, 'akunUpdate'])->name('akun.saya.update');
    Route::put('akun-saya/password', [UserController::class, 'passwordUpdate'])->name('akun.saya.password');
    // ganti foto profil sendiri (khusus murid, dicek di controller)
    Route::post('akun-saya/foto', [UserController::class, 'updateFoto'])->name('akun.saya.foto');

    // persetujuan karya: wali kelas yang memeriksa; admin sebagai fallback.
    // controller sendiri yang membatasi guru/admin dan menolak yang bukan penyetuju.
    Route::get('persetujuan', [PersetujuanKaryaController::class, 'index'])->name('persetujuan.index');
    Route::post('persetujuan/{karya}/setujui', [PersetujuanKaryaController::class, 'setujui'])->name('persetujuan.setujui');
    Route::post('persetujuan/{karya}/tolak', [PersetujuanKaryaController::class, 'tolak'])->name('persetujuan.tolak');

    // ===== Khusus guru =====
    Route::middleware(['isGuru'])->prefix('guru')->name('guru.')->group(function () {
        // acak kelompok otomatis ditaruh di atas resource kelompok
        Route::post('kelompok/acak', [KelompokController::class, 'acakStore'])->name('kelompok.acak');

        // salin tugas (duplikat dengan penerima yang sama) ditaruh di atas resource tugas
        Route::post('tugas/{tugas}/salin', [TugasController::class, 'salin'])->name('tugas.salin');

        // parameters() supaya {tugas} tidak berubah jadi {tuga} (singular bahasa Inggris)
        Route::resource('tugas', TugasController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'])
            ->parameters(['tugas' => 'tugas']);

        Route::resource('kelompok', KelompokController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'])
            ->parameters(['kelompok' => 'kelompok']);

        Route::resource('karya', KaryaController::class)
            ->only(['index', 'show', 'destroy'])
            ->parameters(['karya' => 'karya']);

        Route::resource('laporan', LaporanController::class)
            ->only(['index', 'show'])
            ->parameters(['laporan' => 'laporan']);

        // rekap nilai (Excel) ditaruh di atas resource penilaian
        Route::get('penilaian/rekap', [PenilaianController::class, 'rekap'])->name('penilaian.rekap');
        Route::resource('penilaian', PenilaianController::class)
            ->only(['index', 'edit', 'update'])
            ->parameters(['penilaian' => 'pengumpulan']);

        // bank materi: guru mengelola bahan ajar per mapel yang diampu
        Route::resource('materi', MateriController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'])
            ->parameters(['materi' => 'materi']);

        // presensi murid: guru membuat pertemuan lalu mengisi kehadiran murid atau membuka sesi token/QR
        Route::get('presensi', [PresensiController::class, 'guruIndex'])->name('presensi.index');
        Route::get('presensi/buat', [PresensiController::class, 'create'])->name('presensi.create');
        Route::post('presensi', [PresensiController::class, 'store'])->name('presensi.store');
        Route::get('presensi/rekap', [PresensiController::class, 'rekap'])->name('presensi.rekap');
        Route::get('presensi/rekap/unduh', [PresensiController::class, 'rekapExport'])->name('presensi.rekap.export');
        Route::get('presensi/{pertemuan}/edit', [PresensiController::class, 'edit'])->name('presensi.edit');
        Route::put('presensi/{pertemuan}', [PresensiController::class, 'update'])->name('presensi.update');
        Route::get('presensi/{pertemuan}/isi', [PresensiController::class, 'isi'])->name('presensi.isi');
        Route::post('presensi/{pertemuan}/isi', [PresensiController::class, 'simpan'])->name('presensi.simpan');
        Route::get('presensi/{pertemuan}/sesi', [PresensiController::class, 'sesi'])->name('presensi.sesi');
        Route::post('presensi/{pertemuan}/sesi', [PresensiController::class, 'bukaSesi'])->name('presensi.sesi.buka');
        Route::post('presensi/{pertemuan}/sesi/tutup', [PresensiController::class, 'tutupSesi'])->name('presensi.sesi.tutup');
        Route::delete('presensi/{pertemuan}', [PresensiController::class, 'destroy'])->name('presensi.destroy');

        // absensi kehadiran guru: guru hanya melihat rekapnya (pengisian dilakukan admin)
        Route::get('absensi-kehadiran', [AbsensiGuruController::class, 'index'])->name('absensiguru.index');
    });

    // ===== Khusus admin: kelola akun guru/murid, mata pelajaran, kelas, dan jadwal =====
    Route::middleware(['isAdmin'])->prefix('admin')->name('admin.')->group(function () {
        // import akun massal dari Excel (ditaruh di atas resource akun)
        Route::get('akun/import/template', [AdminAkunController::class, 'importTemplate'])->name('akun.import.template');
        Route::get('akun/import', [AdminAkunController::class, 'importForm'])->name('akun.import');
        Route::post('akun/import', [AdminAkunController::class, 'importStore'])->name('akun.import.store');

        Route::resource('akun', AdminAkunController::class)
            ->except(['show'])
            ->parameters(['akun' => 'akun']);

        Route::resource('mapel', AdminMapelController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['mapel' => 'mapel']);

        Route::resource('kelas', AdminKelasController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'])
            ->parameters(['kelas' => 'kelas']);

        // import jadwal massal dari Excel (ditaruh di atas resource jadwal)
        Route::get('jadwal/import/template', [AdminJadwalController::class, 'importTemplate'])->name('jadwal.import.template');
        Route::get('jadwal/import', [AdminJadwalController::class, 'importForm'])->name('jadwal.import');
        Route::post('jadwal/import', [AdminJadwalController::class, 'importStore'])->name('jadwal.import.store');

        Route::resource('jadwal', AdminJadwalController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['jadwal' => 'jadwal']);

        Route::resource('pengumuman', AdminPengumumanController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['pengumuman' => 'pengumuman']);

        // berita & agenda yang tampil di situs publik
        Route::resource('berita', AdminBeritaController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['berita' => 'berita']);

        // dokumen unduhan publik (berkasnya di public/unduhan, daftarnya di config/sekolah.php)
        Route::get('dokumen', [AdminDokumenController::class, 'index'])->name('dokumen.index');
        Route::post('dokumen/{slot}/unggah', [AdminDokumenController::class, 'unggah'])
            ->whereNumber('slot')->name('dokumen.unggah');
        Route::delete('dokumen/{slot}', [AdminDokumenController::class, 'hapus'])
            ->whereNumber('slot')->name('dokumen.hapus');

        // manajemen tahun ajaran & kenaikan kelas massal
        Route::post('tahun-ajaran/kenaikan-kelas', [AdminTahunAjaranController::class, 'kenaikanKelas'])->name('tahun-ajaran.kenaikan');
        Route::post('tahun-ajaran/{tahunAjaran}/aktifkan', [AdminTahunAjaranController::class, 'aktifkan'])->name('tahun-ajaran.aktifkan');
        Route::resource('tahun-ajaran', AdminTahunAjaranController::class)
            ->except(['show'])
            ->parameters(['tahun-ajaran' => 'tahunAjaran']);

        // admin memantau rekap sekaligus mengisi absensi kehadiran semua guru per bulan
        Route::get('absensi-guru', [AbsensiGuruController::class, 'adminIndex'])->name('absensiguru.index');
        Route::post('absensi-guru', [AbsensiGuruController::class, 'adminSimpan'])->name('absensiguru.simpan');

        // admin bisa menghapus karya, tapi tidak ikut menyetujui karya murid
        Route::delete('karya/{karya}', [KaryaController::class, 'destroy'])->name('admin.karya.destroy');
    });

    // ===== Khusus murid =====
    Route::middleware(['isMurid'])->prefix('murid')->name('murid.')->group(function () {
        Route::get('tugas', [TugasController::class, 'muridIndex'])->name('tugas.index');
        // pake {id} biar bisa ambil 1 tugas
        Route::get('tugas/{id}', [TugasController::class, 'muridShow'])->name('tugas.show');
        // kalender tenggat tugas (tampilan bulanan)
        Route::get('kalender', [TugasController::class, 'kalender'])->name('kalender');
        // rekap nilai semua pengumpulan milik murid
        Route::get('nilai', [PengumpulanController::class, 'nilaiSaya'])->name('nilai.index');
        // bank materi dari guru-guru mapel di jadwal kelasnya
        Route::get('materi', [MateriController::class, 'muridIndex'])->name('materi.index');
        Route::get('materi/{materi}', [MateriController::class, 'muridShow'])->name('materi.show');
        // presensi: rekap kehadiran milik murid + check-in mandiri via kode sesi
        Route::get('presensi', [PresensiController::class, 'muridIndex'])->name('presensi.index');
        Route::post('presensi/check-in', [PresensiController::class, 'checkIn'])->name('presensi.checkin');
        // poin & peringkat kelas
        Route::get('poin', [PoinController::class, 'index'])->name('poin.index');
        // kumpul tugas
        Route::get('tugas/{tugas}/kumpul', [PengumpulanController::class, 'create'])->name('pengumpulan.create');
        Route::post('tugas/{tugas}/kumpul', [PengumpulanController::class, 'store'])->name('pengumpulan.store');

        // revisi pengumpulan: perbaiki link/berkas/catatan sebelum dinilai guru
        Route::get('pengumpulan/{pengumpulan}/edit', [PengumpulanController::class, 'edit'])->name('pengumpulan.edit');
        Route::put('pengumpulan/{pengumpulan}', [PengumpulanController::class, 'update'])->name('pengumpulan.update');

        Route::get('kelompok', [KelompokController::class, 'muridIndex'])->name('kelompok.index');
        Route::get('kelompok/{kelompok}', [KelompokController::class, 'muridShow'])->name('kelompok.show');
        Route::post('kelompok/{kelompok}/sub-tugas', [SubTugasKelompokController::class, 'store'])->name('kelompok.subtugas.store');
        Route::patch('kelompok/{kelompok}/sub-tugas/{subTugas}/status', [SubTugasKelompokController::class, 'updateStatus'])->name('kelompok.subtugas.status');
        Route::delete('kelompok/{kelompok}/sub-tugas/{subTugas}', [SubTugasKelompokController::class, 'destroy'])->name('kelompok.subtugas.destroy');

        Route::resource('karya', KaryaController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update'])
            ->parameters(['karya' => 'karya']);
        Route::post('karya/{karya}/kirim-ulang', [KaryaController::class, 'kirimUlang'])->name('karya.kirimulang');

        Route::resource('laporan', LaporanController::class)
            ->only(['create', 'store']);
    });
});
