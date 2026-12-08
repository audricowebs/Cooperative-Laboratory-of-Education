@extends('layout.app')

@section('title', 'Form Penilaian')
@section('page-title', 'Penilaian')

@section('content')
    @php $nilaiLama = $pengumpulan->nilai !== null ? (float) $pengumpulan->nilai : null; @endphp

    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Form Penilaian</h2>
            <p class="cl-sub mb-0">Beri nilai, rating, dan saran untuk hasil kerja murid ini.</p>
        </div>
        <a href="{{ route('guru.penilaian.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    {{-- info siapa yang dinilai --}}
    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Nama Tugas</div>
        <h1 class="cl-heading">{{ $pengumpulan->tugas->judul }}</h1>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
            <div class="cl-orang cl-orang-besar">
                @include('karya._avatar', ['orang' => $pengumpulan->siswa])
                <div>
                    <div class="cl-k">Nama Pengumpul</div>
                    <div class="cl-orang-nama">{{ $pengumpulan->siswa->nama_lengkap }}</div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <span class="cl-tag"><i class="fa-solid fa-users"></i>Kelas {{ $pengumpulan->kelas->nama_kelas ?? '-' }}</span>
                <span class="cl-tag"><i class="fa-solid fa-location-dot"></i>Rayon {{ $pengumpulan->siswa->rayon ?? '-' }}</span>
                @if ($pengumpulan->kelompok)
                    <span class="cl-tag cl-tag-kelompok"><i class="fa-solid fa-people-group"></i>Kelompok {{ $pengumpulan->kelompok->nomor }}</span>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- kiri: hasil kerja murid (hanya dibaca) --}}
        <div class="col-lg-5">
            <div class="cl-panel cl-panel-abu h-100">
                <h2 class="cl-h2 mb-3">Hasil Kerja Murid</h2>

                <div class="cl-k">Link Tugas</div>
                <div class="mt-1 mb-3">
                    @if ($pengumpulan->link_tugas)
                        <a href="{{ $pengumpulan->link_tugas }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-sm cl-btn-gray">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>Buka Link
                        </a>
                    @else
                        <div class="cl-tidak-ada"><i class="fa-solid fa-link-slash"></i>Tidak ada link</div>
                    @endif
                </div>

                <div class="cl-k">Berkas Tugas</div>
                <div class="mt-1 mb-3">
                    @if ($pengumpulan->berkas)
                        <a href="{{ $pengumpulan->berkasUrl() }}" target="_blank" rel="noopener noreferrer" class="cl-btn cl-btn-sm cl-btn-gray">
                            <i class="fa-solid fa-paperclip"></i>Buka Berkas
                        </a>
                    @else
                        <div class="cl-tidak-ada"><i class="fa-solid fa-paperclip"></i>Tidak ada berkas</div>
                    @endif
                </div>

                <div class="cl-k mb-1">Komentar dari Murid</div>
                <div class="cl-box">{{ $pengumpulan->catatan_siswa ?: '-' }}</div>

                <div class="cl-k mt-3">Dikumpulkan {{ $pengumpulan->waktu_kumpul->translatedFormat('d F Y, H:i') }}</div>

                <div class="mt-2">
                    @if ($pengumpulan->status_pengumpulan === 'perlu_revisi')
                        <span class="cl-badge cl-badge-late"><i class="fa-solid fa-rotate-left me-1"></i>Perlu Revisi</span>
                    @elseif ($pengumpulan->status_pengumpulan === 'selesai')
                        <span class="cl-badge cl-badge-ok"><i class="fa-solid fa-circle-check me-1"></i>Selesai</span>
                    @elseif ($pengumpulan->status_pengumpulan === 'terlambat')
                        <span class="cl-badge cl-badge-late"><i class="fa-regular fa-clock me-1"></i>Terlambat</span>
                    @else
                        <span class="cl-badge cl-badge-wait"><i class="fa-regular fa-hourglass-half me-1"></i>Menunggu Nilai</span>
                    @endif
                </div>

                @if ($pengumpulan->riwayat->isNotEmpty())
                    <hr class="my-3">
                    <div class="cl-k mb-2">Riwayat Pengumpulan ({{ $pengumpulan->riwayat->count() }} versi)</div>
                    <div class="d-flex flex-column gap-2">
                        @foreach ($pengumpulan->riwayat as $versi)
                            <div class="cl-riwayat-card">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong>Versi {{ $versi->versi }}</strong>
                                    <span class="cl-ket">{{ $versi->waktu_unggah->translatedFormat('d M Y, H:i') }}</span>
                                </div>
                                @if ($versi->pengunggah)
                                    <div class="cl-ket mb-1">Oleh {{ $versi->pengunggah->nama_lengkap }}</div>
                                @endif
                                <div class="d-flex flex-wrap gap-2 mt-1">
                                    @if ($versi->link_tugas)
                                        <a href="{{ $versi->link_tugas }}" target="_blank" rel="noopener noreferrer" class="cl-link-aktif">
                                            <i class="fa-solid fa-link"></i> Link
                                        </a>
                                    @endif
                                    @if ($versi->berkas)
                                        <a href="{{ $versi->berkasUrl() }}" target="_blank" rel="noopener noreferrer" class="cl-link-aktif">
                                            <i class="fa-solid fa-paperclip"></i> Berkas
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- kanan: form penilaian --}}
        <div class="col-lg-7">
            <form action="{{ route('guru.penilaian.update', $pengumpulan->id) }}" method="POST" class="cl-form-card" novalidate>
                @csrf
                @method('PUT')

                <div class="cl-sub-header">
                    <span class="no">1</span>
                    <strong>Penilaian Akhir Tugas</strong>
                </div>

                <div class="cl-field">
                    <label for="nilai" class="cl-label">Nilai</label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="number" name="nilai" id="nilai" min="0" max="100" step="1" placeholder="0"
                            class="cl-input cl-input-nilai @error('nilai') is-invalid @enderror" value="{{ old('nilai', $nilaiLama) }}">
                        <span class="cl-nilai-satuan">/ 100</span>
                    </div>
                    <small class="cl-field-hint">Skala 0 sampai 100.</small>
                    @error('nilai')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-field">
                    <label class="cl-label">Rating Murid</label>
                    <div class="cl-star-picker" id="ratingPicker">
                        {{-- urutan 5 -> 1, ditampilkan terbalik lewat CSS supaya bintang menyala dari kiri --}}
                        @for ($bintang = 5; $bintang >= 1; $bintang--)
                            <input type="radio" name="rating_murid" value="{{ $bintang }}" id="ratingMurid{{ $bintang }}"
                                {{ old('rating_murid', $pengumpulan->rating_murid) == $bintang ? 'checked' : '' }}>
                            <label for="ratingMurid{{ $bintang }}" data-nilai="{{ $bintang }}" title="{{ $bintang }} bintang">
                                <i class="fa-solid fa-star"></i>
                            </label>
                        @endfor
                    </div>
                    <small class="cl-field-hint" id="ratingKeterangan">Klik bintang untuk menilai</small>
                    @error('rating_murid')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-field">
                    <label for="komentar_guru" class="cl-label">Saran/Kritik <small>opsional</small></label>
                    <textarea name="komentar_guru" id="komentar_guru" rows="3" class="cl-input @error('komentar_guru') is-invalid @enderror"
                        placeholder="Tulis apresiasi atau masukan untuk hasil kerja murid.">{{ old('komentar_guru', $pengumpulan->komentar_guru) }}</textarea>
                    @error('komentar_guru')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-end flex-wrap gap-2 mb-4">
                    <a href="{{ route('guru.penilaian.index') }}" class="cl-btn cl-btn-gray cl-btn-md">Batal</a>
                    <button type="submit" name="aksi" value="nilai" class="cl-btn cl-btn-md">
                        <i class="fa-solid fa-floppy-disk"></i>Simpan Nilai
                    </button>
                </div>

                <div class="cl-revisi-box">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="fa-solid fa-rotate-left" style="color: var(--cl-amber-dark);"></i>
                        <strong style="font-size: 14px; color: var(--cl-text);">Atau Kembalikan untuk Revisi</strong>
                    </div>
                    <p class="cl-sub mb-3">
                        Jika jawaban belum sesuai, tuliskan catatan perbaikan lalu kembalikan tugas ke murid. Versi pengumpulan sebelumnya tetap tersimpan di riwayat.
                    </p>
                    <div class="cl-field mb-3">
                        <label for="catatan_guru" class="cl-label">Catatan Revisi Guru <small>wajib jika dikembalikan</small></label>
                        <textarea name="catatan_guru" id="catatan_guru" rows="3" class="cl-input @error('catatan_guru') is-invalid @enderror"
                            placeholder="Contoh: Lampirkan tangkapan layar hasil uji coba dan perbaiki bagian kesimpulan.">{{ old('catatan_guru', $pengumpulan->catatan_guru) }}</textarea>
                        @error('catatan_guru')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" name="aksi" value="revisi" class="cl-btn cl-btn-amber cl-btn-md">
                            <i class="fa-solid fa-rotate-left"></i>Kembalikan untuk Revisi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            // bintang menyala sampai nilai yang dipilih / di-hover
            var $pilih = $('#ratingPicker');
            var keterangan = { 1: 'Perlu banyak perbaikan', 2: 'Kurang bagus', 3: 'Cukup bagus', 4: 'Bagus', 5: 'Keren sekali!' };
            var nilaiTerpilih = function() {
                var terpilih = $pilih.find('input:checked');
                return terpilih.length ? Number(terpilih.val()) : 0;
            };
            var nyalakan = function(nilai) {
                $pilih.find('label').each(function() {
                    $(this).toggleClass('on', Number($(this).data('nilai')) <= nilai);
                });
            };
            var perbaruiTeks = function(nilai) {
                $('#ratingKeterangan').text(nilai ? nilai + ' bintang · ' + keterangan[nilai] : 'Klik bintang untuk menilai');
            };
            nyalakan(nilaiTerpilih());
            perbaruiTeks(nilaiTerpilih());

            $pilih.on('mouseenter', 'label', function() { nyalakan(Number($(this).data('nilai'))); })
                .on('mouseleave', function() { nyalakan(nilaiTerpilih()); })
                .on('focusin', 'input', function() { nyalakan(Number($(this).val())); })
                .on('focusout', function() { nyalakan(nilaiTerpilih()); })
                .on('change', 'input', function() {
                    nyalakan(nilaiTerpilih());
                    perbaruiTeks(nilaiTerpilih());
                });
        });
    </script>
@endpush
