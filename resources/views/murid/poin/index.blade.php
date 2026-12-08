@extends('layout.app')

@section('title', 'Poin Saya')
@section('page-title', 'Tugas-Tugas')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('murid.tugas.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('siswa.publik', $user->username) }}" class="cl-btn cl-btn-sm cl-btn-blue">
                <i class="fa-solid fa-id-badge"></i>Portofolio Publik
            </a>
            <span class="cl-tag"><i class="fa-solid fa-medal"></i>Poin &amp; Peringkat</span>
        </div>
    </div>

    @if (! $user->kelas_id)
        <div class="cl-alert cl-alert-warn mb-4">
            <i class="fa-solid fa-triangle-exclamation"></i>
            Akunmu belum tergabung di kelas, jadi peringkat belum bisa dihitung. Hubungi admin untuk dimasukkan ke kelas.
        </div>
    @endif

    {{-- ringkasan poin & peringkat --}}
    <div class="cl-detail-head mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="cl-k mb-1">Gamifikasi Belajar</div>
                <h1 class="cl-heading">Poin Saya</h1>
            </div>
            <div class="text-end">
                <div class="cl-date" style="color: var(--cl-primary-hover);">{{ number_format($rincian['total']) }}</div>
                <div class="cl-k">total poin</div>
            </div>
        </div>
        <div class="cl-task-meta mt-3 mb-0">
            @if ($user->kelas_id)
                <span class="cl-tag" style="background: var(--cl-amber-soft); color: var(--cl-amber-dark); border-color: var(--cl-amber-border);">
                    <i class="fa-solid fa-ranking-star"></i>Peringkat {{ $peringkat['peringkat'] }} dari {{ $peringkat['total'] }} murid di {{ $user->kelas->nama_kelas }}
                </span>
            @endif
        </div>
    </div>

    {{-- rincian sumber poin --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Kumpul Tugas</div>
                    <span class="cl-stat-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                </div>
                <div class="cl-stat-value">{{ number_format($rincian['kumpul']) }}</div>
                <div class="cl-stat-note">tepat waktu +10 · terlambat +4</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Nilai Guru</div>
                    <span class="cl-stat-icon i-blue"><i class="fa-solid fa-graduation-cap"></i></span>
                </div>
                <div class="cl-stat-value">{{ number_format($rincian['nilai']) }}</div>
                <div class="cl-stat-note">semakin tinggi nilai, semakin besar poin</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Karya Disetujui</div>
                    <span class="cl-stat-icon i-green"><i class="fa-solid fa-images"></i></span>
                </div>
                <div class="cl-stat-value">{{ number_format($rincian['karya']) }}</div>
                <div class="cl-stat-note">+15 per karya yang di-ACC wali kelas</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Apresiasi Diterima</div>
                    <span class="cl-stat-icon i-amber"><i class="fa-solid fa-star"></i></span>
                </div>
                <div class="cl-stat-value">{{ number_format($rincian['apresiasi']) }}</div>
                <div class="cl-stat-note">+2 per bintang yang diterima</div>
            </div>
        </div>
    </div>

    {{-- lencana (badges) yang diraih --}}
    <div class="cl-panel mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="cl-h2 mb-0"><i class="fa-solid fa-award me-2 cl-pintasan-iko"></i>Lencana Saya</h2>
            <span class="cl-tag">{{ $user->badges->count() }} diraih</span>
        </div>
        @if ($user->badges->isEmpty())
            <div class="cl-belum">
                <i class="fa-solid fa-award"></i>
                <span>Kumpulkan poin dan kirim karya terbaikmu untuk membuka lencana pertama!</span>
            </div>
        @else
            <div class="row g-3">
                @foreach ($user->badges as $badge)
                    <div class="col-md-4">
                        <div class="cl-info-card h-100">
                            <span class="ic-ico i-{{ $badge->warna ?: 'amber' }}">
                                <i class="fa-solid {{ $badge->ikon ?: 'fa-award' }}"></i>
                            </span>
                            <div class="ic-text">
                                <div class="cl-v">{{ $badge->nama }}</div>
                                <div class="cl-desc">{{ $badge->deskripsi }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- papan peringkat kelas --}}
    @if ($user->kelas_id)
        <div class="cl-panel p-0 overflow-hidden">
            <div class="d-flex justify-content-between align-items-center" style="padding: 16px 20px; border-bottom: 1px solid var(--cl-line);">
                <h2 class="cl-h2" style="font-size: 16px;"><i class="fa-solid fa-ranking-star me-2 cl-pintasan-iko"></i>Peringkat {{ $user->kelas->nama_kelas }}</h2>
                <span class="cl-ket">poin tertinggi di atas</span>
            </div>
            <div class="table-responsive">
                <table class="cl-table">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Urutan</th>
                            <th>Nama</th>
                            <th class="text-end">Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peringkat['daftar'] as $baris)
                            @php $peringkatBaris = $baris['peringkat']; @endphp
                            <tr @class(['cl-row-highlight' => (int) $baris['user']->id === (int) $user->id])>
                                <td>
                                    @if ($peringkatBaris === 1)
                                        <span class="cl-podium-urut is-1"><i class="fa-solid fa-trophy"></i>1</span>
                                    @elseif ($peringkatBaris === 2)
                                        <span class="cl-podium-urut is-2">2</span>
                                    @elseif ($peringkatBaris === 3)
                                        <span class="cl-podium-urut is-3">3</span>
                                    @else
                                        <span class="cl-podium-urut">{{ $peringkatBaris }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="cl-orang-tabel">
                                        @if ($baris['user']->foto_profil)
                                            <img src="{{ $baris['user']->foto_profil }}" alt="{{ $baris['user']->nama_lengkap }}" class="cl-avatar-foto">
                                        @else
                                            <span class="cl-avatar">{{ strtoupper(substr($baris['user']->nama_lengkap, 0, 2)) }}</span>
                                        @endif
                                        <strong>{{ $baris['user']->nama_lengkap }}</strong>
                                        @if ((int) $baris['user']->id === (int) $user->id)
                                            <span class="cl-tag">Kamu</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-end"><strong>{{ number_format($baris['poin']) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
