@extends('layout.app')

@section('title', 'Presensi Murid')
@section('page-title', 'Presensi Murid')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Presensi Murid</h2>
            <p class="cl-sub mb-0">Catat kehadiran murid per pertemuan. Murid melihat rekapnya di menu Presensi Saya.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('guru.presensi.rekap') }}" class="cl-btn cl-btn-md">
                <i class="fa-solid fa-table"></i>Rekap per Kelas
            </a>
            <a href="{{ route('guru.presensi.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
                <i class="fa-solid fa-plus"></i>Buat Pertemuan
            </a>
        </div>
    </div>

    <div class="cl-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Topik</th>
                        <th>Kehadiran</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPertemuan as $pertemuan)
                        @php $sudahDiisi = $pertemuan->absensi->count() > 0; @endphp
                        <tr>
                            <td class="text-nowrap">
                                <div class="cl-tabel-judul">{{ $pertemuan->tanggal->translatedFormat('d M Y') }}</div>
                                <div class="cl-ket">{{ $pertemuan->tanggal->translatedFormat('l') }}</div>
                            </td>
                            <td><span class="cl-tag cl-tag-mapel">{{ $pertemuan->mapel->nama_mapel }}</span></td>
                            <td>{{ $pertemuan->kelas->nama_kelas }}</td>
                            <td>{{ $pertemuan->topik ?: '-' }}</td>
                            <td>
                                @if ($sudahDiisi)
                                    @php $jumlahHadir = $pertemuan->absensi->where('status', 'Hadir')->count(); @endphp
                                    <span class="cl-tag cl-tag-hijau"><i class="fa-solid fa-circle-check"></i>{{ $jumlahHadir }}/{{ $pertemuan->absensi->count() }} hadir</span>
                                @else
                                    <span class="cl-badge cl-badge-wait"><i class="fa-regular fa-hourglass-half"></i>Belum diisi</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('guru.presensi.sesi', $pertemuan->id) }}"
                                        class="cl-btn cl-btn-sm {{ $pertemuan->sesiAktif() ? 'cl-btn-amber' : 'cl-btn-gray' }}"
                                        title="Token Sesi / QR Dinamis">
                                        <i class="fa-solid fa-qrcode"></i>{{ $pertemuan->sesiAktif() ? 'QR Aktif' : 'QR Sesi' }}
                                    </a>
                                    <a href="{{ route('guru.presensi.isi', $pertemuan->id) }}" class="cl-btn cl-btn-sm cl-btn-blue">
                                        <i class="fa-solid fa-user-check"></i>{{ $sudahDiisi ? 'Lihat/Edit' : 'Isi Absensi' }}
                                    </a>
                                    {{-- ubah tanggal / kelas / mapel / topik pertemuan --}}
                                    <a href="{{ route('guru.presensi.edit', $pertemuan->id) }}" class="cl-btn cl-btn-sm cl-btn-gray" title="Edit pertemuan">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form action="{{ route('guru.presensi.destroy', $pertemuan->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus pertemuan ini? Absensi muridnya juga ikut terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cl-btn cl-btn-sm cl-btn-top" title="Hapus pertemuan">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="cl-tabel-kosong">
                                    <i class="fa-solid fa-user-check"></i>
                                    Belum ada pertemuan. Klik tombol <strong>Buat Pertemuan</strong> untuk mencatat kehadiran pertama.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
