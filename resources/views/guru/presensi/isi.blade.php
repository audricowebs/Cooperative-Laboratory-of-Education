@extends('layout.app')

@section('title', 'Isi Absensi')
@section('page-title', 'Presensi')

@section('content')
    <div class="cl-form-wrap">
        <div class="cl-page-head">
            <a href="{{ route('guru.presensi.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('guru.presensi.sesi', $pertemuan->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                    <i class="fa-solid fa-qrcode"></i>Token / QR Sesi
                </a>
                <span class="cl-tag"><i class="fa-solid fa-user-check"></i>Isi Absensi</span>
            </div>
        </div>

        <div class="cl-detail-head mb-4">
            <div class="cl-k mb-1">Pertemuan</div>
            <h1 class="cl-heading">{{ $pertemuan->tanggal->translatedFormat('d M Y') }}</h1>
            <div class="cl-task-meta mt-3 mb-0">
                <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-book-open"></i>{{ $pertemuan->mapel->nama_mapel }}</span>
                <span class="cl-tag"><i class="fa-solid fa-school"></i>{{ $pertemuan->kelas->nama_kelas }}</span>
                @if ($pertemuan->topik)
                    <span class="cl-badge cl-badge-deadline"><i class="fa-solid fa-lightbulb me-1"></i>{{ $pertemuan->topik }}</span>
                @endif
            </div>
        </div>

        <form action="{{ route('guru.presensi.simpan', $pertemuan->id) }}" method="POST" novalidate>
            @csrf

            <div class="cl-form-card p-0 overflow-hidden">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="padding: 16px 20px; border-bottom: 1px solid var(--cl-line);">
                    <h2 class="cl-h2" style="font-size: 16px;">Kehadiran Murid ({{ $daftarMurid->count() }})</h2>
                    {{-- tombol cepat: tandai semua jadi hadir, tinggal koreksi yang lain --}}
                    <button type="button" class="cl-btn cl-btn-sm cl-btn-gray" id="tandaiSemuaHadir">
                        <i class="fa-solid fa-check-double"></i>Tandai Semua Hadir
                    </button>
                </div>

                @forelse ($daftarMurid as $murid)
                    @php $terisi = $absensiTersimpan->get($murid->id); @endphp
                    <div class="cl-isi-absensi">
                        <div class="cl-orang" style="flex: 0 0 220px;">
                            @if ($murid->foto_profil)
                                <img src="{{ $murid->foto_profil }}" alt="{{ $murid->nama_lengkap }}" class="cl-avatar-foto">
                            @else
                                <span class="cl-avatar">{{ strtoupper(substr($murid->nama_lengkap, 0, 2)) }}</span>
                            @endif
                            <span class="cl-orang-nama" style="font-size: 13.5px;">{{ $murid->nama_lengkap }}</span>
                        </div>
                        <div class="cl-radio-status" role="radiogroup" aria-label="Status kehadiran {{ $murid->nama_lengkap }}">
                            @foreach (\App\Models\Absensi::STATUS as $status)
                                @php
                                    $terpilih = old('absensi.' . $murid->id . '.status', $terisi->status ?? 'Hadir') === $status;
                                @endphp
                                <label class="cl-status-radio {{ $status }} {{ $terpilih ? 'checked' : '' }}">
                                    <input type="radio" name="absensi[{{ $murid->id }}][status]" value="{{ $status }}" {{ $terpilih ? 'checked' : '' }}>
                                    {{ $status }}
                                </label>
                            @endforeach
                        </div>
                        <input type="text" class="cl-input cl-input-kecil" style="min-width: 150px;" placeholder="Keterangan (opsional)"
                            name="absensi[{{ $murid->id }}][keterangan]"
                            value="{{ old('absensi.' . $murid->id . '.keterangan', $terisi->keterangan ?? '') }}">
                    </div>
                @empty
                    <div style="padding: 30px 20px;">
                        <div class="cl-tidak-ada">
                            <i class="fa-solid fa-user-slash"></i>
                            Belum ada murid di kelas {{ $pertemuan->kelas->nama_kelas }}.
                        </div>
                    </div>
                @endforelse

                <div class="cl-form-aksi" style="margin: 0; padding: 16px 20px; border-top: 1px solid var(--cl-line);">
                    <button type="submit" class="cl-btn cl-btn-blue">
                        <i class="fa-solid fa-floppy-disk"></i>Simpan Absensi
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            // pil status: kelas .checked ikut radio yang dipilih di baris yang sama
            function segarkanBaris($radio) {
                var $baris = $radio.closest('.cl-isi-absensi');
                $baris.find('.cl-status-radio').removeClass('checked');
                $baris.find('.cl-status-radio').has($radio).addClass('checked');
            }

            $('.cl-status-radio input').on('change', function () {
                segarkanBaris($(this));
            });

            // tandai semua murid jadi hadir sekaligus
            $('#tandaiSemuaHadir').on('click', function () {
                $('.cl-isi-absensi').each(function () {
                    var $radio = $(this).find('.cl-status-radio.Hadir input');
                    $radio.prop('checked', true);
                    segarkanBaris($radio);
                });
            });
        });
    </script>
@endpush
