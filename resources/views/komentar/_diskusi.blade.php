{{-- Forum diskusi polymorphic untuk Materi dan Karya. Parameter: $model, $jenis ('materi' | 'karya') --}}
<div class="cl-panel mt-4" id="forum-diskusi">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="cl-h2 mb-0"><i class="fa-regular fa-comments me-2"></i>Forum Diskusi</h2>
        </div>
        <span class="cl-tag">{{ $model->komentars->count() }} komentar</span>
    </div>

    @auth
        <form action="{{ route('komentar.store') }}" method="POST" class="mb-4" novalidate>
            @csrf
            <input type="hidden" name="komentarable_type" value="{{ $jenis }}">
            <input type="hidden" name="komentarable_id" value="{{ $model->id }}">

            <div class="cl-field mb-2">
                <label for="isi_komentar" class="cl-label">Tulis Komentar atau Pertanyaan</label>
                <textarea name="isi_komentar" id="isi_komentar" rows="3"
                    class="cl-input @error('isi_komentar') is-invalid @enderror"
                    placeholder="Bagikan pertanyaan, masukan, atau tanggapan Anda di sini..." required>{{ old('isi_komentar') }}</textarea>
                @error('isi_komentar')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="cl-btn cl-btn-blue cl-btn-md">
                    <i class="fa-solid fa-paper-plane"></i>Kirim Komentar
                </button>
            </div>
        </form>
    @else
        <div class="cl-alert cl-alert-warn mb-4">
            <i class="fa-solid fa-right-to-bracket"></i>
            <span><a href="{{ route('login') }}" class="cl-link-aktif">Masuk</a> terlebih dahulu untuk ikut berdiskusi di forum ini.</span>
        </div>
    @endauth

    @forelse ($model->komentars as $komentar)
        @php
            $pengirim = $komentar->user;
            $bisaHapus = Auth::check() && (
                (int) $komentar->user_id === (int) Auth::id()
                || Auth::user()->role === 'admin'
                || ($jenis === 'karya' && Auth::user()->role === 'guru')
                || ($jenis === 'materi' && Auth::user()->role === 'guru' && (int) ($model->guru_id ?? 0) === (int) Auth::id())
            );
        @endphp
        <div class="cl-ulasan">
            @include('karya._avatar', ['orang' => $pengirim])
            <div class="cl-ulasan-isi">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="cl-ulasan-nama">{{ $pengirim->nama_lengkap ?? 'Pengguna' }}</span>
                        @if ($pengirim)
                            <span class="cl-tag" style="font-size: 11px; padding: 2px 8px;">{{ ucfirst($pengirim->role) }}</span>
                        @endif
                        <span class="cl-ket">{{ $komentar->created_at?->diffForHumans() }}</span>
                    </div>

                    @if ($bisaHapus)
                        <form action="{{ route('komentar.destroy', $komentar->id) }}" method="POST"
                            onsubmit="return confirm('Hapus komentar ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link btn-sm text-danger p-0 text-decoration-none" title="Hapus komentar">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    @endif
                </div>
                <div class="cl-desc mt-1">{!! nl2br(e($komentar->isi_komentar)) !!}</div>
            </div>
        </div>
    @empty
        <div class="cl-belum">
            <i class="fa-regular fa-comment-dots"></i>
            <span>Belum ada komentar di forum ini. Mulailah diskusi pertama!</span>
        </div>
    @endforelse
</div>
