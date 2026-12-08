{{-- halaman galeri karya, dipakai guru, murid, dan tamu. $ruteDetail = nama route halaman detail karya --}}
@php
    $tamu = ! Auth::check();
    $murid = ! $tamu && Auth::user()->role === 'murid';
    $jumlahSiswa = $daftarKarya->pluck('user_id')->unique()->count();
    $jumlahApresiasi = $daftarKarya->sum(fn ($k) => $k->apresiasi->count());
@endphp

<div class="cl-galeri-hero">
    <div class="cl-galeri-hero-isi">
        <div class="cl-galeri-hero-label"><i class="fa-solid fa-images"></i>Portofolio Siswa PPLG</div>
        <h1>Galeri Karya</h1>
        <p>
            {{ $tamu
                ? 'Jelajahi hasil karya siswa PPLG. Masuk untuk memberi bintang dan apresiasi.'
                : 'Lihat hasil karya teman-temanmu, lalu beri bintang dan apresiasi.' }}
        </p>
    </div>
    <div class="cl-galeri-hero-kanan">
        <div class="cl-galeri-hero-stat">
            <span><strong>{{ $daftarKarya->count() }}</strong>karya</span>
            <span><strong>{{ $jumlahSiswa }}</strong>siswa</span>
            <span><strong>{{ $jumlahApresiasi }}</strong>apresiasi</span>
        </div>
        @if ($tamu)
            <a href="{{ route('login') }}" class="cl-btn cl-btn-terang">
                <i class="fa-solid fa-right-to-bracket"></i>Masuk
            </a>
        @elseif ($murid)
            <a href="{{ route('murid.karya.create') }}" class="cl-btn">
                <i class="fa-solid fa-plus"></i>Tambah Karya
            </a>
        @endif
    </div>
</div>

{{-- papan peringkat apresiasi: podium 3 karya terpopuler (data dari controller) --}}
@if (isset($papanKarya))
    @include('karya._papan')
@endif

<div class="cl-galeri-toolbar">
    <div class="cl-search" style="flex: 1 1 300px; max-width: 480px;">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="cariKarya" class="cl-input" placeholder="Cari judul, nama pembuat, atau deskripsi..." autocomplete="off">
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="cl-galeri-hitung" id="jumlahKarya">{{ $daftarKarya->count() }} karya</span>
        <select id="urutKarya" class="cl-input cl-select-kecil" aria-label="Urutkan karya">
            <option value="terbaru">Terbaru</option>
            <option value="rating">Rating tertinggi</option>
            <option value="jumlah">Terbanyak apresiasi</option>
        </select>
    </div>
</div>

@include('karya._grid', ['ruteDetail' => $ruteDetail, 'pesanKosong' => $pesanKosong ?? 'Belum ada karya yang dipamerkan.'])
