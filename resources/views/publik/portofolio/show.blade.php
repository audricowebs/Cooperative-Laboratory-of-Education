@extends('layout.app')

@section('title', 'Portofolio ' . $user->nama_lengkap)
@section('page-title', 'Portofolio Siswa')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('karya.publik') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Galeri Karya
        </a>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="cl-btn cl-btn-sm cl-btn-gray" id="salinLinkPortofolio"
                data-url="{{ route('siswa.publik', $user->username) }}">
                <i class="fa-solid fa-link"></i><span>Salin Tautan</span>
            </button>
            <span class="cl-tag"><i class="fa-solid fa-id-badge"></i>Portofolio Publik · &#64;{{ $user->username }}</span>
        </div>
    </div>

    {{-- Header portofolio siswa --}}
    <div class="cl-profil-head mb-4">
        <div class="cl-profil-banner"></div>

        <div class="cl-profil-foto">
            @if ($user->foto_profil)
                <img src="{{ $user->foto_profil }}" alt="Foto {{ $user->nama_lengkap }}">
            @else
                <div class="cl-profil-inisial">{{ strtoupper(substr($user->nama_lengkap, 0, 2)) }}</div>
            @endif
        </div>

        <div class="cl-profil-identitas">
            <div class="cl-k mb-1">Portofolio Siswa</div>
            <h1 class="cl-h2 mb-2">{{ $user->nama_lengkap }}</h1>
            <div class="d-flex flex-wrap gap-2">
                <span class="cl-tag"><i class="fa-solid fa-at me-1"></i>{{ $user->username }}</span>
                <span class="cl-tag"><i class="fa-solid fa-users me-1"></i>Rombel {{ $user->kelas->nama_kelas ?? '-' }}</span>
                <span class="cl-tag"><i class="fa-solid fa-location-dot me-1"></i>Rayon {{ $user->rayon ?? '-' }}</span>
                <span class="cl-tag cl-tag-hijau"><i class="fa-solid fa-award me-1"></i>{{ $user->badges->count() }} lencana</span>
            </div>
        </div>

        <div class="cl-profil-stat">
            <div class="cl-profil-stat-kartu">
                <i class="fa-solid fa-medal"></i>
                <strong>{{ number_format($rincianPoin['total']) }}</strong>
                <span>Total Poin</span>
            </div>
            <div class="cl-profil-stat-kartu">
                <i class="fa-solid fa-images"></i>
                <strong>{{ $daftarKarya->count() }}</strong>
                <span>Karya Disetujui</span>
            </div>
            <div class="cl-profil-stat-kartu">
                <i class="fa-solid fa-star"></i>
                <strong>{{ number_format((float) $rataRating, 1) }}</strong>
                <span>Rating ({{ $jumlahUlasan }} ulasan)</span>
            </div>
        </div>
    </div>

    {{-- Rincian poin & lencana (badges) yang diraih --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="cl-panel h-100">
                <h2 class="cl-h2 mb-3">Rincian Poin</h2>
                <div class="cl-info-list">
                    <div>
                        <i class="fa-solid fa-clipboard-check"></i>
                        <div><span>Kumpul Tugas</span><strong>{{ number_format($rincianPoin['kumpul']) }} poin</strong></div>
                    </div>
                    <div>
                        <i class="fa-solid fa-graduation-cap"></i>
                        <div><span>Nilai Guru</span><strong>{{ number_format($rincianPoin['nilai']) }} poin</strong></div>
                    </div>
                    <div>
                        <i class="fa-solid fa-palette"></i>
                        <div><span>Karya Disetujui</span><strong>{{ number_format($rincianPoin['karya']) }} poin</strong></div>
                    </div>
                    <div>
                        <i class="fa-solid fa-star"></i>
                        <div><span>Apresiasi ({{ $totalBintang }} bintang)</span><strong>{{ number_format($rincianPoin['apresiasi']) }} poin</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="cl-panel h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="cl-h2 mb-0">Lencana Prestasi (Badges)</h2>
                    <span class="cl-tag">{{ $user->badges->count() }} diraih</span>
                </div>

                @if ($user->badges->isEmpty())
                    <div class="cl-belum">
                        <i class="fa-solid fa-award"></i>
                        <span>Belum ada lencana yang diraih saat ini.</span>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach ($user->badges as $badge)
                            <div class="col-sm-6">
                                <div class="cl-info-card h-100">
                                    <span class="ic-ico i-{{ $badge->warna ?: 'amber' }}">
                                        <i class="fa-solid {{ $badge->ikon ?: 'fa-award' }}"></i>
                                    </span>
                                    <div class="ic-text">
                                        <div class="cl-v">{{ $badge->nama }}</div>
                                        <div class="cl-desc">{{ $badge->deskripsi }}</div>
                                        @if ($badge->pivot?->diperoleh_pada)
                                            <div class="cl-ket mt-1">
                                                Diraih {{ \Illuminate\Support\Carbon::parse($badge->pivot->diperoleh_pada)->translatedFormat('d M Y') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Daftar karya yang sudah disetujui --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="cl-h2 mb-0">Karya Unggulan {{ $user->nama_lengkap }}</h2>
        <span class="cl-k">{{ $daftarKarya->count() }} karya disetujui</span>
    </div>
    @include('karya._grid', [
        'ruteDetail' => 'karya.publik.show',
        'pesanKosong' => 'Siswa ini belum memiliki karya yang disetujui.',
        'pembuat' => $user,
    ])
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#salinLinkPortofolio').on('click', function () {
                var $btn = $(this);
                var url = $btn.data('url');
                if (! url || ! navigator.clipboard) return;
                navigator.clipboard.writeText(String(url)).then(function () {
                    var $span = $btn.find('span');
                    var asli = $span.text();
                    $span.text('Tautan Tersalin!');
                    setTimeout(function () { $span.text(asli); }, 1800);
                });
            });
        });
    </script>
@endpush
