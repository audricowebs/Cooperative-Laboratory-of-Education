@extends('layout.app')

@section('title', 'Detail Karya')
@section('page-title', 'Galeri Karya')

@section('content')
    @php
        $rataRata = $karya->apresiasi->avg('rating');
        $karyaSendiri = Auth::check() && (int) $karya->user_id === (int) Auth::user()->id;
    @endphp

    <div class="cl-panel cl-panel-detail">
        <div class="d-flex justify-content-start mb-2">
            <a href="{{ route('karya.publik') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
        </div>

        {{-- judul, pembuat (link profil siswa), dan nilai apresiasi saat ini --}}
        <div class="text-center mb-4">
            <h2 class="cl-h2" style="font-size: 20px;">{{ $karya->judul }}</h2>
            <div class="cl-k mt-1">
                Oleh <a href="{{ route('profil.show', $karya->user_id) }}" class="text-decoration-none">{{ $karya->user->nama_lengkap }}</a>
                <a href="{{ route('profil.show', $karya->user_id) }}" class="cl-btn cl-btn-sm ms-2">Profil Siswa</a>
            </div>
            <div class="mt-1">
                <i class="fa-solid fa-star me-1" style="color: #f5b301;"></i>
                <strong>{{ $rataRata !== null ? number_format((float) $rataRata, 1) : '-' }}</strong>
                <span class="cl-k">({{ $karya->apresiasi->count() }} apresiasi)</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-5">
                <div class="cl-box cl-box-link">
                    <div>Buka Tautan Karya</div>
                    @if ($karya->tautan)
                        <a href="{{ $karya->tautan }}" target="_blank">{{ $karya->tautan }}</a>
                    @else
                        <div class="cl-k">Tidak ada tautan.</div>
                    @endif
                    <div class="mt-2">Buka Berkas Karya</div>
                    @if ($karya->berkas)
                        <a href="{{ $karya->berkas }}" target="_blank">Buka berkas</a>
                    @else
                        <div class="cl-k">Tidak ada berkas.</div>
                    @endif
                </div>

                {{-- kotak beri apresiasi: tamu diminta login, yang login tetap bisa memberi --}}
                <div class="cl-box cl-box-link mt-3">
                    <div style="font-family: var(--cl-font-ui); font-weight: 500;">Beri Apresiasi</div>

                    @guest
                        <div class="cl-k mt-2">Masuk untuk memberi bintang &amp; apresiasi.</div>
                        <div class="mt-2">
                            <a href="{{ route('login') }}" class="cl-btn cl-btn-blue cl-btn-md">Masuk</a>
                        </div>
                    @elseif ($karyaSendiri)
                        <div class="cl-k mt-2">Kamu tidak bisa memberi apresiasi pada karya sendiri.</div>
                    @elseif ($apresiasiSaya)
                        <div class="mt-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star" style="color: {{ $i <= $apresiasiSaya->rating ? '#f5b301' : '#d9d9d9' }};"></i>
                            @endfor
                        </div>
                        <div class="cl-k">{{ $apresiasiSaya->komentar ?? 'Tanpa komentar.' }}</div>
                        <div class="cl-k mt-1">Kamu sudah memberi apresiasi pada karya ini.</div>
                    @else
                        {{-- route apresiasi mengikuti role yang sedang login --}}
                        <form action="{{ route(Auth::user()->role . '.karya.apresiasi.store', $karya->id) }}" method="POST" novalidate>
                            @csrf
                            <label class="cl-label mt-2">Beri Bintang Apresiasi</label>
                            <div class="cl-chips">
                                @for ($bintang = 1; $bintang <= 5; $bintang++)
                                    <label class="cl-chip">
                                        <input type="radio" name="rating" value="{{ $bintang }}" {{ old('rating') == $bintang ? 'checked' : '' }}>
                                        <span><i class="fa-solid fa-star me-1"></i>{{ $bintang }}</span>
                                    </label>
                                @endfor
                            </div>
                            @error('rating')
                                <small class="cl-error">{{ $message }}</small>
                            @enderror

                            <label for="komentar" class="cl-label mt-3">Komentar Anda <span style="color: #777;">(opsional)</span></label>
                            <textarea name="komentar" id="komentar" rows="3"
                                class="cl-input @error('komentar') is-invalid @enderror">{{ old('komentar') }}</textarea>
                            @error('komentar')
                                <small class="cl-error">{{ $message }}</small>
                            @enderror

                            <div class="text-center mt-3">
                                <button type="submit" class="cl-btn">Kirim</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
            <div class="col-md-7">
                <label class="cl-label">Deskripsi Karya</label>
                <div class="cl-box" style="min-height: 380px;">{!! nl2br(e($karya->deskripsi)) !!}</div>
            </div>
        </div>
    </div>

    {{-- daftar apresiasi: nama, bintang, dan komentar --}}
    <div class="mt-4" style="max-width: 720px; margin: 0 auto;">
        <h3 class="cl-h2 mb-3">Apresiasi</h3>
        <div class="d-flex flex-column gap-3">
            @forelse ($karya->apresiasi as $apresiasi)
                <div class="cl-task">
                    <div class="mb-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="fa-solid fa-star" style="color: {{ $i <= $apresiasi->rating ? '#f5b301' : '#d9d9d9' }};"></i>
                        @endfor
                    </div>
                    <div class="cl-v">{{ $apresiasi->user->nama_lengkap }}</div>
                    @if ($apresiasi->komentar)
                        <div class="cl-desc mt-1">{{ $apresiasi->komentar }}</div>
                    @endif
                </div>
            @empty
                <div class="cl-empty">Belum ada apresiasi.</div>
            @endforelse
        </div>
    </div>
@endsection
