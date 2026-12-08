{{-- kartu kelompok, dipakai halaman kelompok guru & murid. $bisaKelola = tampilkan tombol Edit/Hapus (khusus guru) --}}
@php
    $anggota = $kelompok->anggotaKelompok;
    $ditampilkan = $anggota->take(6);
    $sisanya = $anggota->count() - $ditampilkan->count();
    $rasioSub = $kelompok->rasioPenyelesaianSubTugas();
    $ruteDetail = $bisaKelola ? route('guru.kelompok.show', $kelompok->id) : route('murid.kelompok.show', $kelompok->id);
@endphp

<article class="cl-task cl-kelompok">
    <div class="cl-kelompok-head">
        <span class="cl-kelompok-nomor">{{ $kelompok->nomor }}</span>
        <div class="cl-kelompok-judul">
            <h3 class="cl-h-card">Kelompok {{ $kelompok->nomor }}</h3>
            <div class="cl-k">{{ $anggota->count() }} anggota</div>
        </div>
        @if ($bisaKelola)
            <div class="d-flex gap-2 ms-auto">
                <a href="{{ route('guru.kelompok.edit', $kelompok->id) }}" class="cl-btn cl-btn-sm cl-btn-gray">
                    <i class="fa-solid fa-pen"></i>Edit
                </a>
                {{-- hapus dengan konfirmasi; anggota kelompok ikut terhapus --}}
                <form action="{{ route('guru.kelompok.destroy', $kelompok->id) }}" method="POST"
                    onsubmit="return confirm('Hapus Kelompok {{ $kelompok->nomor }}? Anggota kelompok juga akan terhapus.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="cl-btn cl-btn-sm cl-btn-top">
                        <i class="fa-solid fa-trash"></i>Hapus
                    </button>
                </form>
            </div>
        @endif
    </div>

    <div class="cl-task-meta">
        <span class="cl-tag cl-tag-mapel"><i class="fa-solid fa-book-open"></i>{{ $kelompok->mapel->nama_mapel ?? '-' }}</span>
        <span class="cl-tag"><i class="fa-solid fa-location-dot"></i>{{ $kelompok->kelas->nama_kelas ?? '-' }}</span>
        @if ($rasioSub['total'] > 0)
            <span class="cl-tag cl-tag-hijau" title="Progres Sub-Tugas">
                <i class="fa-solid fa-list-check"></i>{{ $rasioSub['selesai'] }}/{{ $rasioSub['total'] }} ({{ $rasioSub['persen'] }}%)
            </span>
        @endif
    </div>
    <div class="cl-kelompok-tugas">
        <i class="fa-solid fa-clipboard-list"></i>
        <span>Tugas: {{ $kelompok->tugas->judul }}</span>
    </div>
    <div class="cl-desc mb-3">
        <div class="cl-clamp">{{ $kelompok->deskripsi }}</div>
    </div>

    <div class="cl-kelompok-anggota">
        <div class="cl-k">Anggota Kelompok</div>
        <div class="cl-anggota-list">
            @forelse ($ditampilkan as $anggota)
                <div class="cl-orang">
                    @include('karya._avatar', ['orang' => $anggota->user])
                    <span class="cl-orang-nama">{{ $anggota->user->nama_lengkap }}</span>
                </div>
            @empty
                <span class="cl-sub">Belum ada anggota.</span>
            @endforelse
        </div>
        @if ($sisanya > 0)
            <span class="cl-tag mt-2">+ {{ $sisanya }} anggota lainnya</span>
        @endif
    </div>

    <div class="cl-card-footer mt-3 pt-3">
        <span class="cl-ket">
            @if ($kelompok->sudahMengumpulkan())
                <i class="fa-solid fa-circle-check text-success me-1"></i>Tugas sudah dikumpulkan
            @else
                <i class="fa-regular fa-clock me-1"></i>Tugas belum dikumpulkan
            @endif
        </span>
        <a href="{{ $ruteDetail }}" class="cl-btn cl-btn-sm cl-btn-blue ms-auto">
            <i class="fa-solid fa-table-columns"></i>{{ $bisaKelola ? 'Pantau Kontribusi' : 'Task Board' }}
        </a>
    </div>
</article>
