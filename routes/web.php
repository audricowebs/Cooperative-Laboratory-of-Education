<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\PengumpulanController;
use App\Http\Controllers\KelompokController;
use App\Http\Controllers\KaryaController;
use App\Http\Controllers\ApresiasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\ProfilController;

// ===== Halaman awal: tamu ke Login, yang sudah login ke Beranda =====
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('beranda');
    }
    return redirect()->route('login');
});

// ===== Guest (hanya yang belum login) =====
Route::middleware(['isGuest'])->group(function () {
    Route::get('/login', function () {
        return view('login');
    })->name('login');

    Route::post('/login', [UserController::class, 'login'])->name('login.store');
});

// ===== Publik (tanpa login): galeri karya & profil siswa =====
Route::get('/karya', [KaryaController::class, 'publikIndex'])->name('karya.publik');
Route::get('/karya/{karya}', [KaryaController::class, 'publikShow'])->name('karya.publik.show');
Route::get('/profil/{user}', [ProfilController::class, 'show'])->name('profil.show');

// ===== Wajib login =====
Route::middleware(['isLoggedIn'])->group(function () {
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

    // ===== Khusus guru =====
    Route::middleware(['isGuru'])->prefix('guru')->name('guru.')->group(function () {
        // acak kelompok otomatis ditaruh di atas resource kelompok
        Route::post('kelompok/acak', [KelompokController::class, 'acakStore'])->name('kelompok.acak');

        // parameters() supaya {tugas} tidak berubah jadi {tuga} (singular bahasa Inggris)
        Route::resource('tugas', TugasController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'])
            ->parameters(['tugas' => 'tugas']);

        Route::resource('kelompok', KelompokController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['kelompok' => 'kelompok']);

        Route::resource('karya', KaryaController::class)
            ->only(['index', 'show'])
            ->parameters(['karya' => 'karya']);
        Route::post('karya/{karya}/apresiasi', [ApresiasiController::class, 'store'])->name('karya.apresiasi.store');

        Route::resource('laporan', LaporanController::class)
            ->only(['index', 'show'])
            ->parameters(['laporan' => 'laporan']);

        // rekap nilai (Excel) ditaruh di atas resource penilaian
        Route::get('penilaian/rekap', [PenilaianController::class, 'rekap'])->name('penilaian.rekap');
        Route::resource('penilaian', PenilaianController::class)
            ->only(['index', 'edit', 'update'])
            ->parameters(['penilaian' => 'pengumpulan']);
    });

    // ===== Khusus murid =====
    Route::middleware(['isMurid'])->prefix('murid')->name('murid.')->group(function () {
        Route::get('tugas', [TugasController::class, 'muridIndex'])->name('tugas.index');
        // pake {id} biar bisa ambil 1 tugas
        Route::get('tugas/{id}', [TugasController::class, 'muridShow'])->name('tugas.show');
        // kumpul tugas
        Route::get('tugas/{tugas}/kumpul', [PengumpulanController::class, 'create'])->name('pengumpulan.create');
        Route::post('tugas/{tugas}/kumpul', [PengumpulanController::class, 'store'])->name('pengumpulan.store');

        Route::get('kelompok', [KelompokController::class, 'muridIndex'])->name('kelompok.index');

        Route::resource('karya', KaryaController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['karya' => 'karya']);
        Route::post('karya/{karya}/apresiasi', [ApresiasiController::class, 'store'])->name('karya.apresiasi.store');

        Route::resource('laporan', LaporanController::class)
            ->only(['create', 'store']);

        Route::post('profil/foto', [ProfilController::class, 'updateFoto'])->name('profil.foto.update');
    });
});
