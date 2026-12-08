@extends('layout.app')

@section('title', 'Absensi Guru')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Absensi Guru</h2>
            <p class="cl-sub mb-0">Rekap kehadiran mengajar semua guru per bulan. Hari kerja dihitung Senin-Jumat; bulan berjalan dihitung sampai hari ini.</p>
        </div>
        {{-- navigasi bulan --}}
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.absensiguru.index', ['bulan' => $bulan->copy()->subMonth()->format('Y-m')]) }}"
                class="cl-btn cl-btn-sm cl-btn-gray" title="Bulan sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
            <span class="cl-tag" style="min-width: 150px; justify-content: center;">{{ $bulan->translatedFormat('F Y') }}</span>
            @unless ($bulanIni)
                <a href="{{ route('admin.absensiguru.index') }}" class="cl-btn cl-btn-sm cl-btn-gray">Bulan Ini</a>
            @endunless
            @if ($bulan->copy()->addMonth()->lte(now()->startOfMonth()))
                <a href="{{ route('admin.absensiguru.index', ['bulan' => $bulan->copy()->addMonth()->format('Y-m')]) }}"
                    class="cl-btn cl-btn-sm cl-btn-gray" title="Bulan berikutnya"><i class="fa-solid fa-chevron-right"></i></a>
            @endif
        </div>
    </div>

    {{-- ringkasan bulan --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Hari Kerja</div>
                    <span class="cl-stat-icon i-blue"><i class="fa-regular fa-calendar"></i></span>
                </div>
                <div class="cl-stat-value">{{ $jumlahHariKerja }}</div>
                <div class="cl-stat-note">sampai {{ $bulanIni ? 'hari ini' : 'akhir bulan' }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Total Hadir</div>
                    <span class="cl-stat-icon i-green"><i class="fa-solid fa-circle-check"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rekap->sum(fn ($baris) => $baris['total']['Hadir'] + $baris['total']['Terlambat']) }}</div>
                <div class="cl-stat-note">guru-hari (termasuk terlambat)</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Izin / Sakit</div>
                    <span class="cl-stat-icon i-slate"><i class="fa-solid fa-envelope-open"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rekap->sum(fn ($baris) => $baris['total']['Izin'] + $baris['total']['Sakit']) }}</div>
                <div class="cl-stat-note">guru-hari</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="cl-stat">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="cl-stat-label">Belum Diabsen</div>
                    <span class="cl-stat-icon {{ $rekap->sum('belum') > 0 ? 'i-danger' : 'i-slate' }}"><i class="fa-regular fa-hourglass-half"></i></span>
                </div>
                <div class="cl-stat-value">{{ $rekap->sum('belum') }}</div>
                <div class="cl-stat-note">guru-hari tanpa catatan</div>
            </div>
        </div>
    </div>

    {{-- form input absensi oleh admin --}}
    <div class="cl-panel mb-4">
        <h2 class="cl-h2 mb-1">Catat Absensi Guru</h2>
        <p class="cl-sub mb-0">Absensi kehadiran guru diisi oleh admin. Pilih guru dan tanggal hari kerja, lalu tentukan statusnya.</p>

        <form action="{{ route('admin.absensiguru.simpan') }}" method="POST" novalidate>
            @csrf
            <div class="row g-3 mt-1">
                <div class="col-lg-4">
                    <div class="cl-field mb-0">
                        <label class="cl-label" for="user_id">Guru <small>wajib</small></label>
                        <select name="user_id" id="user_id" class="cl-input" required>
                            <option value="" disabled {{ old('user_id', $guruTerpilih->id ?? '') ? '' : 'selected' }}>Pilih guru…</option>
                            @foreach ($daftarGuru as $guru)
                                <option value="{{ $guru->id }}" {{ (string) old('user_id', $guruTerpilih->id ?? '') === (string) $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')<small class="cl-error">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cl-field mb-0">
                        <label class="cl-label" for="tanggal">Tanggal <small>hari kerja bulan ini</small></label>
                        <select name="tanggal" id="tanggal" class="cl-input" required>
                            @foreach ($hariKerja->reverse() as $hari)
                                <option value="{{ $hari->format('Y-m-d') }}" {{ $hari->isToday() ? 'selected' : '' }}>
                                    {{ $hari->translatedFormat('d M Y') }} ({{ $hari->translatedFormat('l') }})
                                </option>
                            @endforeach
                        </select>
                        @error('tanggal')<small class="cl-error">{{ $message }}</small>@enderror
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cl-field mb-0">
                        <label class="cl-label" for="keterangan">Keterangan <small>wajib kalau Izin / Sakit</small></label>
                        <input type="text" name="keterangan" id="keterangan" class="cl-input" maxlength="255"
                            value="{{ old('keterangan') }}" placeholder="misal: surat izin, sakit pilek">
                        @error('keterangan')<small class="cl-error">{{ $message }}</small>@enderror
                    </div>
                </div>
            </div>

            <div class="cl-field mt-3 mb-0">
                <span class="cl-label">Status Kehadiran <small>wajib</small></span>
                <div class="cl-radio-status" role="radiogroup" aria-label="Status kehadiran">
                    @foreach (\App\Models\AbsensiGuru::STATUS as $status)
                        @php $terpilih = old('status') ? old('status') === $status : $status === 'Hadir'; @endphp
                        <label class="cl-status-radio {{ $status }} {{ $terpilih ? 'checked' : '' }}">
                            <input type="radio" name="status" value="{{ $status }}" {{ $terpilih ? 'checked' : '' }}>
                            {{ $status }}
                        </label>
                    @endforeach
                </div>
                @error('status')<small class="cl-error">{{ $message }}</small>@enderror
            </div>

            <button type="submit" class="cl-btn cl-btn-blue mt-4">
                <i class="fa-solid fa-floppy-disk"></i>Simpan Absensi
            </button>
        </form>
    </div>

    {{-- tabel rekap per guru --}}
    <div class="cl-panel p-0 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Guru</th>
                        <th class="text-center">Hadir</th>
                        <th class="text-center">Terlambat</th>
                        <th class="text-center">Izin</th>
                        <th class="text-center">Sakit</th>
                        <th class="text-center">Belum Absen</th>
                        <th class="text-center">% Tepat Hadir</th>
                        <th class="text-end">Rincian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekap as $urutan => $baris)
                        <tr @if ($guruTerpilih && (int) $guruTerpilih->id === (int) $baris['guru']->id)
                                style="background: var(--cl-primary-soft);"
                            @endif>
                            <td>{{ $urutan + 1 }}</td>
                            <td>
                                <div class="cl-orang-tabel">
                                    @if ($baris['guru']->foto_profil)
                                        <img src="{{ $baris['guru']->foto_profil }}" alt="{{ $baris['guru']->nama_lengkap }}" class="cl-avatar-foto">
                                    @else
                                        <span class="cl-avatar">{{ strtoupper(substr($baris['guru']->nama_lengkap, 0, 2)) }}</span>
                                    @endif
                                    <span>
                                        <strong>{{ $baris['guru']->nama_lengkap }}</strong>
                                        <span class="cl-ket d-block">{{ $baris['guru']->mapelList->pluck('nama_mapel')->implode(', ') ?: '-' }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">{{ $baris['total']['Hadir'] }}</td>
                            <td class="text-center">{{ $baris['total']['Terlambat'] }}</td>
                            <td class="text-center">{{ $baris['total']['Izin'] }}</td>
                            <td class="text-center">{{ $baris['total']['Sakit'] }}</td>
                            <td class="text-center">
                                @if ($baris['belum'] > 0)
                                    <span class="cl-badge cl-badge-late">{{ $baris['belum'] }} hari</span>
                                @else
                                    <span class="cl-ket">0</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <strong>{{ $baris['persen'] !== null ? $baris['persen'] . '%' : '-' }}</strong>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.absensiguru.index', array_filter(['bulan' => $bulanIni ? null : $bulan->format('Y-m'), 'guru' => $baris['guru']->id])) }}"
                                    class="cl-btn cl-btn-sm cl-btn-gray">
                                    <i class="fa-solid fa-list"></i>Lihat Hari
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="cl-tabel-kosong">
                                    <i class="fa-solid fa-user-slash"></i>
                                    Belum ada akun guru.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- rincian per hari kerja untuk satu guru --}}
    @if ($guruTerpilih)
        <div class="cl-panel p-0 overflow-hidden">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="padding: 16px 20px; border-bottom: 1px solid var(--cl-line);">
                <h2 class="cl-h2" style="font-size: 16px;">
                    <i class="fa-solid fa-list-check me-2 cl-pintasan-iko"></i>{{ $guruTerpilih->nama_lengkap }}
                    <span class="cl-ket" style="text-transform: none; letter-spacing: 0;">· {{ $bulan->translatedFormat('F Y') }}</span>
                </h2>
                <a href="{{ route('admin.absensiguru.index', ['bulan' => $bulan->format('Y-m')]) }}" class="cl-btn cl-btn-sm cl-btn-gray">Tutup</a>
            </div>
            @if ($detail->isEmpty())
                <div class="cl-tabel-kosong">
                    <i class="fa-regular fa-calendar"></i>
                    Belum ada hari kerja yang terlewat pada bulan ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="cl-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Diisi Pukul</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detail as $hari)
                                @php $catatan = $hari['catatan']; @endphp
                                <tr>
                                    <td class="text-nowrap">{{ $hari['tanggal']->translatedFormat('d M Y') }}</td>
                                    <td>{{ $hari['tanggal']->translatedFormat('l') }}</td>
                                    <td>
                                        @if ($catatan)
                                            <span class="cl-status-absen is-{{ strtolower($catatan->status) }}">{{ $catatan->status }}</span>
                                        @else
                                            <span class="cl-badge cl-badge-late"><i class="fa-regular fa-hourglass-half"></i>Belum diabsen</span>
                                        @endif
                                    </td>
                                    <td>{{ $catatan?->keterangan ?: '-' }}</td>
                                    <td class="text-nowrap">{{ $catatan?->waktu_isi ? $catatan->waktu_isi->translatedFormat('H:i') : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        $(function () {
            // pil status: kelas .checked mengikuti radio yang dipilih
            $('.cl-radio-status input').on('change', function () {
                var $grup = $(this).closest('.cl-radio-status');
                $grup.find('.cl-status-radio').removeClass('checked');
                $grup.find('.cl-status-radio').has(this).addClass('checked');
            });
        });
    </script>
@endpush
