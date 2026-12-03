@extends('layout.app')

@section('title', 'Form Penilaian')
@section('page-title', 'Penilaian')

@section('content')
    @php
        $nilaiLama = $pengumpulan->nilai !== null ? (float) $pengumpulan->nilai : null;
    @endphp

    <div class="cl-panel cl-panel-detail cl-panel-abu" style="max-width: 860px;">
        <div class="d-flex justify-content-start mb-3">
            <a href="{{ route('guru.penilaian.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
        </div>

        {{-- info pengumpulan: tugas, pengumpul, kelas, rayon --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="cl-k">Nama Tugas</div>
                <div class="cl-v">{{ $pengumpulan->tugas->judul }}</div>
            </div>
            <div class="col-md-3">
                <div class="cl-k">Nama Pengumpul</div>
                <div class="cl-v">{{ $pengumpulan->siswa->nama_lengkap }}</div>
            </div>
            <div class="col-md-3">
                <div class="cl-k">Kelas</div>
                <div class="cl-v">{{ $pengumpulan->kelas->nama_kelas ?? '-' }}</div>
            </div>
            <div class="col-md-3">
                <div class="cl-k">Rayon</div>
                <div class="cl-v">{{ $pengumpulan->siswa->rayon ?? '-' }}</div>
            </div>
        </div>

        <form action="{{ route('guru.penilaian.update', $pengumpulan->id) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-4">
                {{-- kiri: hasil kerja murid --}}
                <div class="col-md-6">
                    <div class="cl-box cl-box-link">
                        <div>Link Tugas / Berkas Tugas</div>
                        @if ($pengumpulan->link_tugas)
                            <a href="{{ $pengumpulan->link_tugas }}" target="_blank">Menuju link</a>
                        @else
                            <div class="cl-k">-</div>
                        @endif
                        <div class="mt-2">Berkas Tugas</div>
                        @if ($pengumpulan->berkas)
                            <a href="{{ $pengumpulan->berkas }}" target="_blank">Buka berkas</a>
                        @else
                            <div class="cl-k">-</div>
                        @endif
                    </div>

                    <label class="cl-label mt-3">Komentar Dari Murid</label>
                    <div class="cl-box" style="min-height: 150px;">{{ $pengumpulan->catatan_siswa ?: '-' }}</div>
                </div>

                {{-- kanan: form penilaian --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nilai" class="cl-label">Nilai</label>
                        <input type="number" name="nilai" id="nilai" min="0" max="100" step="1" placeholder="0 - 100"
                            class="cl-input @error('nilai') is-invalid @enderror" value="{{ old('nilai', $nilaiLama) }}">
                        @error('nilai')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="cl-label">Rating Murid</label>
                        <div class="cl-chips">
                            @for ($bintang = 1; $bintang <= 5; $bintang++)
                                <label class="cl-chip">
                                    <input type="radio" name="rating_murid" value="{{ $bintang }}"
                                        {{ old('rating_murid', $pengumpulan->rating_murid) == $bintang ? 'checked' : '' }}>
                                    <span>{{ $bintang }}</span>
                                </label>
                            @endfor
                        </div>
                        @error('rating_murid')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="komentar_guru" class="cl-label">Saran/Kritik</label>
                        <textarea name="komentar_guru" id="komentar_guru" rows="5"
                            class="cl-input @error('komentar_guru') is-invalid @enderror">{{ old('komentar_guru', $pengumpulan->komentar_guru) }}</textarea>
                        @error('komentar_guru')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="cl-btn cl-btn-lg">Simpan</button>
            </div>
        </form>
    </div>
@endsection
