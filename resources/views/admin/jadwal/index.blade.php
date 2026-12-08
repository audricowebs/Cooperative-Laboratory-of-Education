@extends('layout.app')

@section('title', 'Jadwal Pelajaran')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Jadwal Pelajaran</h2>
            <p class="cl-sub mb-0">
                {{ $daftarJadwal->count() ? 'Ada ' . $daftarJadwal->count() . ' jadwal.' : 'Belum ada jadwal.' }}
                Jadwal tampil di beranda murid (sesuai kelasnya) dan guru (sesuai mapelnya).
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.jadwal.import') }}" class="cl-btn cl-btn-md">
                <i class="fa-solid fa-file-excel"></i>Import Excel
            </a>
            <a href="{{ route('admin.jadwal.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
                <i class="fa-solid fa-plus"></i>Tambah Jadwal
            </a>
        </div>
    </div>

    {{-- filter per kelas --}}
    <div class="cl-pills mb-4">
        <a href="{{ route('admin.jadwal.index') }}" class="cl-pill {{ $kelasId > 0 ? '' : 'active' }}">
            <i class="fa-solid fa-border-all"></i>Semua Kelas
        </a>
        @foreach ($daftarKelas as $kelas)
            <a href="{{ route('admin.jadwal.index', ['kelas' => $kelas->id]) }}"
                class="cl-pill {{ $kelasId == $kelas->id ? 'active' : '' }}">{{ $kelas->nama_kelas }}</a>
        @endforeach
    </div>

    {{-- tabel jadwal: diurutkan dari hari pertama lalu jam mulai --}}
    <div class="cl-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="cl-table">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Tahun Ajaran</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarJadwal as $jadwal)
                        <tr>
                            <td><span class="cl-tag cl-tag-mapel">{{ $jadwal->hari }}</span></td>
                            <td class="text-nowrap">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                            <td><div class="cl-tabel-judul">{{ $jadwal->mapel->nama_mapel }}</div></td>
                            <td>{{ $jadwal->kelas->nama_kelas }}</td>
                            <td>{{ $jadwal->tahunAjaran?->labelLengkap() ?? '-' }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                                        <i class="fa-solid fa-pen"></i>Edit
                                    </a>
                                    {{-- jadwal bebas dihapus karena tidak dipakai tabel lain --}}
                                    <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus jadwal {{ $jadwal->hari }}, {{ $jadwal->mapel->nama_mapel }} kelas {{ $jadwal->kelas->nama_kelas }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">
                                            <i class="fa-solid fa-trash"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="cl-tabel-kosong">
                                    <i class="fa-regular fa-calendar"></i>
                                    @if ($kelasId > 0)
                                        Belum ada jadwal untuk kelas ini.
                                    @else
                                        Belum ada jadwal. Klik tombol <strong>Tambah Jadwal</strong> untuk membuat yang pertama.
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
