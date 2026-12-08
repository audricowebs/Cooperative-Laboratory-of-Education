{{-- daftar pengumuman terbaru di beranda guru & murid --}}
@if ($pengumuman->isNotEmpty())
    <div class="cl-panel mb-4">
        <h2 class="cl-h2 mb-3"><i class="fa-solid fa-bullhorn me-2 cl-pintasan-iko i-amber"></i>Pengumuman</h2>
        @foreach ($pengumuman as $p)
            <div class="cl-pengumuman">
                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                    <strong>{{ $p->judul }}</strong>
                    <span class="cl-ket">{{ $p->created_at->translatedFormat('d F Y') }}</span>
                </div>
                <div class="cl-desc mt-1">{!! nl2br(e($p->isi)) !!}</div>
            </div>
        @endforeach
    </div>
@endif
