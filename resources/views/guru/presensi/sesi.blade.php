@extends('layout.app')

@section('title', 'Sesi Presensi Mandiri')
@section('page-title', 'Presensi Murid')

@section('content')
    @php $aktif = $pertemuan->sesiAktif(); @endphp

    <div class="cl-page-head">
        <a href="{{ route('guru.presensi.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('guru.presensi.isi', $pertemuan->id) }}" class="cl-btn cl-btn-gray">
                <i class="fa-solid fa-user-check"></i>Isi Manual
            </a>
        </div>
    </div>

    <div class="cl-detail-head mb-4">
        <div class="cl-k mb-1">Presensi Mandiri di Kelas</div>
        <h1 class="cl-heading">{{ $pertemuan->mapel->nama_mapel }} — {{ $pertemuan->kelas->nama_kelas }}</h1>
        <div class="cl-task-meta mt-3 mb-0">
            <span class="cl-tag"><i class="fa-regular fa-calendar"></i>{{ $pertemuan->tanggal->translatedFormat('l, d M Y') }}</span>
            @if ($pertemuan->topik)
                <span class="cl-badge cl-badge-deadline"><i class="fa-solid fa-lightbulb me-1"></i>{{ $pertemuan->topik }}</span>
            @endif
            @if ($aktif)
                <span class="cl-badge cl-badge-ok"><i class="fa-solid fa-signal me-1"></i>Sesi Aktif</span>
            @else
                <span class="cl-badge cl-badge-wait"><i class="fa-regular fa-clock me-1"></i>Sesi Belum Aktif / Kedaluwarsa</span>
            @endif
        </div>
    </div>

    <div class="row g-3">
        {{-- kiri: QR dinamis & token besar untuk diproyeksikan di depan kelas --}}
        <div class="col-lg-7">
            <div class="cl-panel text-center h-100">
                <h2 class="cl-h2 mb-2">Token &amp; QR Presensi Dinamis</h2>
                <p class="cl-sub mb-4">Tampilkan layar ini di depan kelas. Murid melakukan check-in dari menu <strong>Presensi Saya</strong>.</p>

                @if ($aktif && $urlCheckIn)
                    <div class="d-inline-block p-3 bg-white rounded-4 border shadow-sm mb-3">
                        <div id="qrPresensi"></div>
                    </div>

                    <div class="my-3">
                        <div class="cl-k mb-2">Kode Sesi</div>
                        <div class="cl-code-box">
                            <span class="cl-code-text" id="teksKodeSesi">{{ $pertemuan->kode_sesi }}</span>
                            <button type="button" class="cl-btn cl-btn-sm cl-btn-gray" id="salinKodeSesi"
                                data-salin="{{ $pertemuan->kode_sesi }}" title="Salin kode sesi">
                                <i class="fa-solid fa-copy"></i><span>Salin</span>
                            </button>
                        </div>
                    </div>

                    <div class="cl-alert cl-alert-warn justify-content-center mb-3" id="boxCountdown">
                        <i class="fa-regular fa-clock"></i>
                        <span>Berlaku sampai <strong>{{ $pertemuan->batas_waktu_kode->translatedFormat('H:i:s') }}</strong>
                            (<span id="sisaWaktu">--:--</span>)</span>
                    </div>

                    <div class="d-flex justify-content-center flex-wrap gap-2">
                        <button type="button" class="cl-btn cl-btn-gray" id="salinLinkCheckIn" data-salin="{{ $urlCheckIn }}">
                            <i class="fa-solid fa-link"></i><span>Salin Tautan Check-In</span>
                        </button>
                        <form action="{{ route('guru.presensi.sesi.tutup', $pertemuan->id) }}" method="POST"
                            onsubmit="return confirm('Tutup sesi presensi ini sekarang?');">
                            @csrf
                            <button type="submit" class="cl-btn cl-btn-top">
                                <i class="fa-solid fa-lock"></i>Tutup Sesi Sekarang
                            </button>
                        </form>
                    </div>
                @else
                    <div class="cl-empty py-4">
                        <i class="fa-solid fa-qrcode cl-empty-ico"></i>
                        <h3 class="cl-h2 mb-2">Belum Ada Token Aktif</h3>
                        <p class="cl-sub mb-0">Buka sesi presensi di panel sebelah kanan untuk menghasilkan kode sesi dan QR dinamis.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- kanan: kontrol buka/perbarui sesi + daftar murid yang sudah check-in --}}
        <div class="col-lg-5">
            <form action="{{ route('guru.presensi.sesi.buka', $pertemuan->id) }}" method="POST" class="cl-form-card mb-3" novalidate>
                @csrf
                <h2 class="cl-h2 mb-3">{{ $aktif ? 'Perbarui Token Sesi' : 'Buka Sesi Presensi' }}</h2>

                <div class="cl-field mb-0">
                    <label for="durasi_menit" class="cl-label">Durasi Berlaku (menit)</label>
                    <select name="durasi_menit" id="durasi_menit" class="cl-input @error('durasi_menit') is-invalid @enderror">
                        <option value="5">5 Menit</option>
                        <option value="10">10 Menit</option>
                        <option value="15" selected>15 Menit</option>
                        <option value="30">30 Menit</option>
                        <option value="60">60 Menit</option>
                    </select>
                    @error('durasi_menit')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-form-aksi">
                    <button type="submit" class="cl-btn cl-btn-blue cl-btn-md">
                        <i class="fa-solid fa-qrcode"></i>{{ $aktif ? 'Buat Token Baru' : 'Buka Sesi & Generate QR' }}
                    </button>
                </div>
            </form>

            <div class="cl-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="cl-h2 mb-0">Tercatat Hadir</h2>
                    <span class="cl-tag cl-tag-hijau">{{ $pertemuan->absensi->where('status', 'Hadir')->count() }} murid</span>
                </div>
                @forelse ($pertemuan->absensi->where('status', 'Hadir') as $hadir)
                    <div class="cl-baris-orang mb-2">
                        @include('karya._avatar', ['orang' => $hadir->user])
                        <div class="flex-grow-1" style="min-width: 0;">
                            <div>{{ $hadir->user->nama_lengkap ?? '-' }}</div>
                            @if ($hadir->keterangan)
                                <div class="cl-ket">{{ $hadir->keterangan }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="cl-ket">Belum ada murid yang melakukan check-in.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@if ($aktif && $urlCheckIn)
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
        <script>
            $(function () {
                var targetEl = document.getElementById('qrPresensi');
                if (targetEl && typeof QRCode !== 'undefined') {
                    new QRCode(targetEl, {
                        text: @json($urlCheckIn),
                        width: 220,
                        height: 220,
                        correctLevel: QRCode.CorrectLevel.M
                    });
                }

                var batasMs = {{ $pertemuan->batas_waktu_kode->getTimestamp() * 1000 }};
                var $sisa = $('#sisaWaktu');

                function perbaruiHitungMundur() {
                    var selisih = Math.max(0, Math.floor((batasMs - Date.now()) / 1000));
                    var menit = String(Math.floor(selisih / 60)).padStart(2, '0');
                    var detik = String(selisih % 60).padStart(2, '0');
                    $sisa.text(selisih > 0 ? (menit + ':' + detik) : 'Waktu habis');
                }

                perbaruiHitungMundur();
                setInterval(perbaruiHitungMundur, 1000);

                $('#salinKodeSesi, #salinLinkCheckIn').on('click', function () {
                    var $btn = $(this);
                    var teks = $btn.data('salin');
                    if (! teks || ! navigator.clipboard) return;
                    navigator.clipboard.writeText(String(teks)).then(function () {
                        var $span = $btn.find('span');
                        var asli = $span.text();
                        $span.text('Tersalin!');
                        setTimeout(function () { $span.text(asli); }, 1800);
                    });
                });
            });
        </script>
    @endpush
@endif
