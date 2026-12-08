@extends('layout.app')

@section('title', 'Rekap Presensi')
@section('page-title', 'Presensi Murid')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Rekap Presensi per Kelas</h2>
            <p class="cl-sub mb-0">Rekapitulasi kehadiran murid dari semua pertemuan yang kamu buat. Bisa diunduh sebagai Excel.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if ($kelasDipilih && $pertemuan->isNotEmpty())
                <a href="{{ route('guru.presensi.rekap.export', ['kelas' => $kelasDipilih->id]) }}" class="cl-btn cl-btn-blue cl-btn-md">
                    <i class="fa-solid fa-file-excel"></i>Unduh Excel
                </a>
            @endif
            <a href="{{ route('guru.presensi.index') }}" class="cl-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>Kembali
            </a>
        </div>
    </div>

    {{-- pilihan kelas: hanya kelas yang pernah dibuatkan pertemuan --}}
    <div class="cl-pills mb-4">
        @forelse ($daftarKelas as $kelas)
            <a href="{{ route('guru.presensi.rekap', ['kelas' => $kelas->id]) }}"
                class="cl-pill {{ $kelasDipilih?->id == $kelas->id ? 'active' : '' }}">{{ $kelas->nama_kelas }}</a>
        @empty
            <span class="cl-sub">Belum ada pertemuan. Buat pertemuan dulu di menu Presensi Murid.</span>
        @endforelse
    </div>

    @if (! $kelasDipilih)
        <div class="cl-panel">
            <div class="cl-empty">
                <i class="fa-solid fa-table cl-empty-ico"></i>
                Pilih kelas di atas untuk melihat rekap kehadirannya.
            </div>
        </div>
    @elseif ($matriks->isEmpty())
        <div class="cl-panel">
            <div class="cl-empty">
                <i class="fa-solid fa-user-slash cl-empty-ico"></i>
                Belum ada murid di kelas {{ $kelasDipilih->nama_kelas }}.
            </div>
        </div>
    @else
        <div class="cl-panel p-0 overflow-hidden">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="padding: 16px 20px; border-bottom: 1px solid var(--cl-line);">
                <h2 class="cl-h2" style="font-size: 16px;">
                    <i class="fa-solid fa-users me-2 cl-pintasan-iko"></i>Kelas {{ $kelasDipilih->nama_kelas }}
                </h2>
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <span class="cl-tag">{{ $matriks->count() }} murid</span>
                    <span class="cl-tag">{{ $pertemuan->count() }} pertemuan</span>
                    {{-- keterangan singkatan --}}
                    <span class="cl-ket ms-1">H Hadir</span>
                    <span class="cl-ket">I Izin</span>
                    <span class="cl-ket">S Sakit</span>
                    <span class="cl-ket">A Alfa</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="cl-table">
                    <thead>
                        <tr>
                            <th rowspan="2" class="align-middle">No</th>
                            <th rowspan="2" class="align-middle">Murid</th>
                            @foreach ($pertemuan as $item)
                                <th class="text-center" style="min-width: 72px;">
                                    <div class="text-nowrap">{{ $item->tanggal->translatedFormat('d/m') }}</div>
                                    <div class="cl-ket" style="text-transform: none; letter-spacing: 0; font-weight: 500;">
                                        {{ \Illuminate\Support\Str::limit($item->mapel->nama_mapel, 16, '…') }}
                                    </div>
                                </th>
                            @endforeach
                            <th colspan="4" class="text-center">Jumlah</th>
                            <th rowspan="2" class="text-center align-middle">% Hadir</th>
                        </tr>
                        <tr>
                            <th class="text-center">H</th>
                            <th class="text-center">I</th>
                            <th class="text-center">S</th>
                            <th class="text-center">A</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($matriks as $urutan => $baris)
                            <tr>
                                <td>{{ $urutan + 1 }}</td>
                                <td>
                                    <div class="cl-tabel-judul">{{ $baris['murid']->nama_lengkap }}</div>
                                    <div class="cl-ket">{{ $baris['murid']->username }}</div>
                                </td>
                                @foreach ($baris['status'] as $status)
                                    <td class="text-center">
                                        @if ($status)
                                            <span class="cl-absen is-{{ strtolower($status) }}" title="{{ $status }}">{{ substr($status, 0, 1) }}</span>
                                        @else
                                            <span class="cl-ket">-</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-center">{{ $baris['total']['Hadir'] }}</td>
                                <td class="text-center">{{ $baris['total']['Izin'] }}</td>
                                <td class="text-center">{{ $baris['total']['Sakit'] }}</td>
                                <td class="text-center">{{ $baris['total']['Alfa'] }}</td>
                                <td class="text-center">
                                    <strong>{{ $baris['persen'] !== null ? $baris['persen'] . '%' : '-' }}</strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="cl-ket">Murid hadir di pertemuan itu</td>
                            @foreach ($pertemuan as $indeks => $item)
                                @php
                                    $hadirDiPertemuan = $matriks->filter(fn ($barisHadir) => ($barisHadir['status'][$indeks] ?? null) === 'Hadir')->count();
                                @endphp
                                <td class="text-center cl-ket">{{ $hadirDiPertemuan }}/{{ $matriks->count() }}</td>
                            @endforeach
                            <td colspan="5"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @endif
@endsection
