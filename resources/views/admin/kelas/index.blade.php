@extends('layout.app')

@section('title', 'Kelas')
@section('page-title', 'Panel Admin')

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Kelas</h2>
            <p class="cl-sub mb-0">
                {{ $daftarKelas->count() ? 'Ada ' . $daftarKelas->count() . ' kelas.' : 'Belum ada kelas.' }}
                Klik kartunya untuk melihat wali kelas dan daftar muridnya.
            </p>
        </div>
        <a href="{{ route('admin.kelas.create') }}" class="cl-btn cl-btn-blue cl-btn-md">
            <i class="fa-solid fa-plus"></i>Tambah Kelas
        </a>
    </div>

    @if (! empty($daftarTahunAjaran) && $daftarTahunAjaran->isNotEmpty())
        <div class="cl-pills mb-4">
            <a href="{{ route('admin.kelas.index') }}" class="cl-pill {{ ($tahunAjaranId ?? 0) > 0 ? '' : 'active' }}">
                <i class="fa-solid fa-border-all"></i>Semua Tahun Ajaran
            </a>
            @foreach ($daftarTahunAjaran as $ta)
                <a href="{{ route('admin.kelas.index', ['tahun_ajaran' => $ta->id]) }}"
                    class="cl-pill {{ ($tahunAjaranId ?? 0) == $ta->id ? 'active' : '' }}">
                    {{ $ta->labelLengkap() }}{{ $ta->is_active ? ' (Aktif)' : '' }}
                </a>
            @endforeach
        </div>
    @endif

    <div class="cl-grid">
        @forelse ($daftarKelas as $kelas)
            {{-- kartu bisa diklik kecuali tombol di dalamnya (Edit/Hapus) --}}
            <div class="cl-task cl-kelas-kartu" data-href="{{ route('admin.kelas.show', $kelas->id) }}" style="cursor: pointer;">
                <div class="cl-task-top">
                    <h3 class="cl-h-card"><i class="fa-solid fa-school me-2 cl-pintasan-iko i-blue"></i>{{ $kelas->nama_kelas }}</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                            <i class="fa-solid fa-pen"></i>Edit
                        </a>
                        {{-- hapus diblokir lewat controller kalau kelas masih dipakai --}}
                        <form action="{{ route('admin.kelas.destroy', $kelas->id) }}" method="POST"
                            onsubmit="return confirm('Hapus kelas {{ $kelas->nama_kelas }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">
                                <i class="fa-solid fa-trash"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
                <div class="cl-task-meta">
                    @if ($kelas->tahunAjaran)
                        <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-calendar-check"></i>{{ $kelas->tahunAjaran->labelLengkap() }}</span>
                    @endif
                    <span class="cl-tag"><i class="fa-solid fa-user-graduate"></i>{{ $kelas->murid_count }} murid</span>
                    <span class="cl-tag"><i class="fa-solid fa-calendar-days"></i>{{ $kelas->jadwal_count }} jadwal</span>
                    <span class="cl-tag"><i class="fa-solid fa-clipboard-list"></i>{{ $kelas->tugas_kelas_count }} tugas</span>
                </div>
                <div class="cl-card-footer">
                    @if ($kelas->wali)
                        <span class="cl-orang">
                            @include('karya._avatar', ['orang' => $kelas->wali])
                            <span class="cl-ket">Wali: <strong style="color: var(--cl-text);">{{ $kelas->wali->nama_lengkap }}</strong></span>
                        </span>
                    @else
                        <span class="cl-ket">Belum ada wali kelas</span>
                    @endif
                    <span class="cl-btn cl-btn-sm cl-btn-blue ms-auto">Lihat Detail<i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </div>
        @empty
            <div class="cl-empty" style="grid-column: 1 / -1;">
                Belum ada kelas. Klik tombol <strong>Tambah Kelas</strong> untuk membuat yang pertama.
            </div>
        @endforelse
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            // klik di area mana pun pada kartu = buka detail kelas (kecuali klik tombol/form di dalam kartu)
            $(document).on('click', '.cl-kelas-kartu[data-href]', function(e) {
                if ($(e.target).closest('a, button, form').length) return;
                window.location.href = $(this).attr('data-href');
            });
        });
    </script>
@endpush
