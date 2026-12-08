<?php

namespace App\Providers;

use App\Models\Karya;
use App\Models\Kelompok;
use App\Models\Tugas;
use App\Policies\KaryaPolicy;
use App\Policies\KelompokPolicy;
use App\Policies\TugasPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Nama hari/bulan di tanggal (translatedFormat) mengikuti APP_LOCALE=id
        Carbon::setLocale(config('app.locale'));

        // tampilan pagination (daftar akun admin) mengikuti Bootstrap yang dipakai tema
        Paginator::useBootstrapFive();

        // Registrasi eksplisit Policy untuk mencegah IDOR dan menjaga otorisasi granular
        Gate::policy(Tugas::class, TugasPolicy::class);
        Gate::policy(Karya::class, KaryaPolicy::class);
        Gate::policy(Kelompok::class, KelompokPolicy::class);
    }
}
