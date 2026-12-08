@extends('layout.app')

@section('title', 'Akun Pengguna')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Akun Pengguna</h2>
            <p class="cl-sub mb-0">
                {{ $daftarAkun->total() ? 'Ada ' . $daftarAkun->total() . ' akun.' : 'Belum ada akun.' }}
                Akun guru &amp; murid dibuat di sini, akun admin dikelola lewat seeder.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.akun.import') }}" class="cl-btn cl-btn-gray cl-btn-md">
                <i class="fa-solid fa-file-import"></i>Import Excel
            </a>
            <a href="{{ route('admin.akun.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
                <i class="fa-solid fa-user-plus"></i>Tambah Akun
            </a>
        </div>
    </div>

    {{-- toolbar: pencarian nama + filter role --}}
    <div class="cl-panel p-0 overflow-hidden mb-4">
        <div class="cl-toolbar">
            <form action="{{ route('admin.akun.index') }}" method="GET" class="cl-search" style="flex: 1 1 280px; max-width: 420px;">
                @if (in_array($role, ['guru', 'murid']))
                    <input type="hidden" name="role" value="{{ $role }}">
                @endif
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" class="cl-input" aria-label="Cari"
                    placeholder="Cari nama..." value="{{ $search }}">
            </form>

            {{-- filter peran (pencarian tetap dibawa supaya tidak hilang) --}}
            <div class="cl-pills">
                <a href="{{ route('admin.akun.index', array_filter(['search' => $search])) }}"
                    class="cl-pill {{ ! in_array($role, ['guru', 'murid']) ? 'active' : '' }}">Semua</a>
                <a href="{{ route('admin.akun.index', array_filter(['search' => $search, 'role' => 'guru'])) }}"
                    class="cl-pill {{ $role == 'guru' ? 'active' : '' }}">Guru</a>
                <a href="{{ route('admin.akun.index', array_filter(['search' => $search, 'role' => 'murid'])) }}"
                    class="cl-pill {{ $role == 'murid' ? 'active' : '' }}">Murid</a>
            </div>
        </div>
    </div>

    <div class="cl-grid">
        @forelse ($daftarAkun as $akun)
            <div class="cl-task">
                <div class="cl-task-top">
                    <div class="cl-orang cl-orang-besar">
                        @include('karya._avatar', ['orang' => $akun])
                        <div>
                            <div class="cl-orang-nama">{{ $akun->nama_lengkap }}</div>
                            <div class="cl-ket">&#64;{{ $akun->username }}</div>
                        </div>
                    </div>
                    <span class="cl-tag {{ $akun->role == 'guru' ? 'cl-tag-mapel' : 'cl-tag-kelompok' }}">
                        {{ ucfirst($akun->role) }}
                    </span>
                </div>
                <div class="cl-task-meta">
                    <span class="cl-tag"><i class="fa-solid fa-envelope"></i>{{ $akun->email }}</span>
                </div>
                <div class="cl-desc mb-3">
                    @if ($akun->role == 'guru')
                        <div>Mengampu <strong>{{ $akun->mapelList->pluck('nama_mapel')->implode(', ') ?: '-' }}</strong></div>
                    @else
                        <div>Kelas <strong>{{ $akun->kelas->nama_kelas ?? 'Tanpa kelas' }}</strong></div>
                        <div>Rayon {{ $akun->rayon ?? '-' }}</div>
                    @endif
                </div>
                <div class="cl-card-footer">
                    <a href="{{ route('admin.akun.edit', $akun->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                        <i class="fa-solid fa-pen"></i>Edit
                    </a>
                    {{-- hapus diblokir lewat controller kalau akun masih dipakai data lain --}}
                    <form action="{{ route('admin.akun.destroy', $akun->id) }}" method="POST"
                        onsubmit="return confirm('Hapus akun {{ $akun->nama_lengkap }}? Tidak bisa dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">
                            <i class="fa-solid fa-trash"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="cl-empty" style="grid-column: 1 / -1;">
                @if ($search !== '')
                    Tidak ada akun yang cocok dengan pencarian "{{ $search }}".
                @else
                    Belum ada akun. Klik tombol <strong>Tambah Akun</strong> untuk membuat akun pertama.
                @endif
            </div>
        @endforelse
    </div>

    {{-- pagination daftar akun --}}
    @if ($daftarAkun->lastPage() > 1)
        <div class="mt-4">{{ $daftarAkun->links() }}</div>
    @endif
@endsection
