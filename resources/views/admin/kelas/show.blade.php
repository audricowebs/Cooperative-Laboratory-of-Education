@extends('layout.app')

@section('title', 'Detail Kelas')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <a href="{{ route('admin.kelas.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="cl-btn cl-btn-gray">
            <i class="fa-solid fa-pen"></i>Edit Kelas
        </a>
    </div>

    {{-- banner judul + info ringkas --}}
    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Detail Kelas</div>
        <h1 class="cl-heading">{{ $kelas->nama_kelas }}</h1>
        <div class="cl-task-meta mt-3 mb-0">
            <span class="cl-tag"><i class="fa-solid fa-user-graduate"></i>{{ $daftarMurid->count() }} murid</span>
            <span class="cl-tag"><i class="fa-solid fa-calendar-days"></i>{{ $kelas->jadwal()->count() }} jadwal</span>
            @if ($kelas->wali)
                <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-user-shield"></i>Wali: {{ $kelas->wali->nama_lengkap }}</span>
            @else
                <span class="cl-tag"><i class="fa-solid fa-user-shield"></i>Wali belum ditentukan</span>
            @endif
        </div>
    </div>

    <div class="row g-3">
        {{-- kiri: daftar murid kelas ini --}}
        <div class="col-lg-7">
            <div class="cl-panel h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="cl-h2 mb-0">Daftar Murid</h2>
                    <a href="{{ route('admin.akun.create') }}" class="cl-btn cl-btn-sm cl-btn-blue">
                        <i class="fa-solid fa-user-plus"></i>Tambah Akun
                    </a>
                </div>
                @forelse ($daftarMurid as $murid)
                    <div class="cl-baris-orang">
                        @include('karya._avatar', ['orang' => $murid])
                        <div class="flex-grow-1" style="min-width: 0;">
                            <a href="{{ route('admin.akun.edit', $murid->id) }}" class="cl-orang-nama cl-link-aktif" title="Edit akun {{ $murid->nama_lengkap }}">
                                {{ $murid->nama_lengkap }}
                            </a>
                            <div class="cl-ket">&#64;{{ $murid->username }} · Rayon {{ $murid->rayon ?? '-' }}</div>
                        </div>
                        <a href="{{ route('admin.akun.edit', $murid->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                            <i class="fa-solid fa-pen"></i>Edit
                        </a>
                    </div>
                @empty
                    <div class="cl-bukti-kosong">
                        <i class="fa-solid fa-user-graduate"></i>
                        Belum ada murid di kelas ini. Set kelasnya saat membuat atau mengedit akun murid.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- kanan: wali kelas --}}
        <div class="col-lg-5">
            <div class="cl-panel">
                <h2 class="cl-h2 mb-3">Wali Kelas</h2>
                @if ($kelas->wali)
                    <div class="cl-orang cl-orang-besar">
                        @include('karya._avatar', ['orang' => $kelas->wali])
                        <div>
                            <div class="cl-orang-nama">{{ $kelas->wali->nama_lengkap }}</div>
                            <div class="cl-ket">&#64;{{ $kelas->wali->username }}</div>
                        </div>
                    </div>
                    <div class="cl-info-list mt-3">
                        <div>
                            <i class="fa-solid fa-book"></i>
                            <div><span>Mapel yang Diampu</span><strong>{{ $kelas->wali->mapelList->pluck('nama_mapel')->implode(', ') ?: '-' }}</strong></div>
                        </div>
                        <div>
                            <i class="fa-solid fa-envelope"></i>
                            <div><span>Email</span><strong>{{ $kelas->wali->email }}</strong></div>
                        </div>
                    </div>
                    <a href="{{ route('admin.akun.edit', $kelas->wali->id) }}" class="cl-btn cl-btn-sm cl-btn-gray mt-3">
                        <i class="fa-solid fa-pen"></i>Edit Akun Wali
                    </a>
                @else
                    <div class="cl-bukti-kosong">
                        <i class="fa-solid fa-user-shield"></i>
                        Belum ada wali kelas untuk kelas ini.
                    </div>
                    <small class="cl-field-hint mt-2">Tentukan wali kelas lewat tombol <strong>Edit Kelas</strong> di atas.</small>
                @endif
            </div>
        </div>
    </div>
@endsection
