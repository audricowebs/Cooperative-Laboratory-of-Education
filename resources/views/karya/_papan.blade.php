{{-- papan peringkat apresiasi: 3 karya dengan bintang terbanyak (hanya karya disetujui).
    $papanKarya = collection karya terurut, $ruteDetail = nama route detail --}}
@if ($papanKarya->isNotEmpty())
    <div class="cl-panel cl-papan mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h2 class="cl-h2 mb-0"><i class="fa-solid fa-trophy cl-pintasan-iko i-amber me-2"></i>Papan Peringkat Apresiasi</h2>
            <span class="cl-ket">karya dengan apresiasi terbanyak</span>
        </div>
        <div class="cl-papan-grid">
            @foreach ($papanKarya as $urutan => $karyaTop)
                @php
                    $rataTop = $karyaTop->apresiasi->avg('rating');
                    $jumlahTop = $karyaTop->apresiasi->count();
                    $ekstensiTop = $karyaTop->berkas ? strtolower(pathinfo(parse_url($karyaTop->berkas, PHP_URL_PATH), PATHINFO_EXTENSION)) : '';
                    $papanGambar = in_array($ekstensiTop, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                @endphp
                <a href="{{ route($ruteDetail, $karyaTop->id) }}" class="cl-papan-kartu {{ $urutan === 0 ? 'is-juara' : '' }}">
                    <span class="cl-podium-urut is-{{ $urutan + 1 }}">
                        @if ($urutan === 0)
                            <i class="fa-solid fa-trophy"></i>
                        @endif
                        {{ $urutan + 1 }}
                    </span>
                    <span class="cl-papan-sampul {{ $papanGambar ? '' : 'cl-sampul-' . ($karyaTop->id % 5) }}">
                        @if ($papanGambar)
                            <img src="{{ $karyaTop->berkasUrl() }}" alt="Sampul {{ $karyaTop->judul }}" loading="lazy">
                        @else
                            <i class="fa-solid fa-palette"></i>
                        @endif
                    </span>
                    <span class="cl-papan-isi">
                        <span class="cl-papan-judul">{{ $karyaTop->judul }}</span>
                        <span class="cl-papan-orang">{{ $karyaTop->user->nama_lengkap }}</span>
                    </span>
                    <span class="cl-papan-bintang">
                        <i class="fa-solid fa-star"></i>
                        <strong>{{ number_format((float) $rataTop, 1) }}</strong>
                        <small>({{ $jumlahTop }})</small>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
@endif
