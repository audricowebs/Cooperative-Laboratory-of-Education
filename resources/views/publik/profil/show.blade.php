@extends('layout.app')

@section('title', 'Profil Siswa')
@section('page-title', 'Profil Siswa')

@section('content')
    <div class="d-flex justify-content-start mb-3">
        <a href="javascript:history.back()" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    {{-- header profil: foto, identitas, statistik bintang --}}
    <div class="cl-profil-head">
        <div class="cl-profil-foto">
            {{-- foto profil bulat; kalau kosong tampilkan avatar inisial nama --}}
            @if ($user->foto_profil)
                <img src="{{ $user->foto_profil }}" alt="Foto {{ $user->nama_lengkap }}">
            @else
                <div class="cl-profil-inisial">{{ strtoupper(substr($user->nama_lengkap, 0, 2)) }}</div>
            @endif
        </div>

        <div class="cl-profil-identitas">
            <div class="cl-k">Profil Siswa</div>
            <h2 class="cl-h2 mb-2">{{ $user->nama_lengkap }}</h2>
            <div class="d-flex flex-wrap gap-2">
                <span class="cl-tag"><i class="fa-solid fa-users me-1"></i>Rombel {{ $user->kelas->nama_kelas ?? '-' }}</span>
                <span class="cl-tag"><i class="fa-solid fa-location-dot me-1"></i>Rayon {{ $user->rayon ?? '-' }}</span>
                <span class="cl-tag"><i class="fa-solid fa-image me-1"></i>{{ $daftarKarya->count() }} karya</span>
            </div>

            {{-- hanya pemilik akun yang bisa mengubah foto profilnya --}}
            @if (Auth::check() && (int) Auth::id() === (int) $user->id)
                <form action="{{ route('murid.profil.foto.update') }}" method="POST" enctype="multipart/form-data"
                    class="cl-profil-foto-form mt-3">
                    @csrf
                    <input type="file" name="foto_profil" id="foto_profil" accept=".jpg,.jpeg,.png,.webp" hidden required>
                    <label for="foto_profil" class="cl-btn cl-btn-sm cl-btn-blue" style="cursor: pointer;">
                        <i class="fa-solid fa-camera me-1"></i>Ubah Foto Profil
                    </label>
                    <span class="cl-k" id="namaFoto">Pilih foto (jpg/png/webp, maks 5 MB)</span>
                    <button type="submit" class="cl-btn cl-btn-sm" id="tombolFoto" disabled>Simpan Foto</button>
                    @error('foto_profil')
                        <small class="cl-error d-block">{{ $message }}</small>
                    @enderror
                </form>
            @endif
        </div>

        <div class="cl-profil-stat">
            <div class="cl-profil-stat-kartu">
                <i class="fa-solid fa-star"></i>
                <strong>{{ number_format((float) $rataRating, 1) }}</strong>
                <span>Rata-rata Rating</span>
            </div>
            <div class="cl-profil-stat-kartu">
                <i class="fa-solid fa-medal"></i>
                <strong>{{ $totalBintang }}</strong>
                <span>Total Bintang Diperoleh</span>
            </div>
            <div class="cl-profil-stat-kartu">
                <i class="fa-solid fa-comment-dots"></i>
                <strong>{{ $jumlahUlasan }}</strong>
                <span>Apresiasi Diterima</span>
            </div>
        </div>
    </div>

    {{-- semua karya milik siswa ini dalam grid kartu --}}
    <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
        <h3 class="cl-h2 mb-0">Karya {{ $user->nama_lengkap }}</h3>
        <span class="cl-k">Urutan terbaru</span>
    </div>
    <div class="cl-grid">
        @forelse ($daftarKarya as $karya)
            @php $rataKarya = $karya->apresiasi->avg('rating'); @endphp
            <a href="{{ route('karya.publik.show', $karya->id) }}" class="cl-task cl-profil-karya">
                <div class="cl-task-top">
                    <h3 class="cl-h-card">{{ $karya->judul }}</h3>
                    <div class="cl-profil-bintang">
                        <i class="fa-solid fa-star"></i>
                        {{ $rataKarya !== null ? number_format((float) $rataKarya, 1) : '-' }}
                    </div>
                </div>
                <div class="cl-desc">
                    <div class="cl-clamp">{{ $karya->deskripsi }}</div>
                </div>
                <div class="cl-task-meta">
                    @if ($karya->tautan)
                        <span class="cl-tag"><i class="fa-solid fa-link me-1"></i>Tautan</span>
                    @endif
                    @if ($karya->berkas)
                        <span class="cl-tag"><i class="fa-solid fa-paperclip me-1"></i>Berkas</span>
                    @endif
                    <span class="cl-k">{{ $karya->apresiasi->count() }} apresiasi</span>
                </div>
                <div class="mt-auto">
                    <span class="cl-btn cl-btn-sm cl-btn-blue">Lihat Karya</span>
                </div>
            </a>
        @empty
            <div class="cl-empty" style="grid-column: 1 / -1;">Siswa ini belum memamerkan karya.</div>
        @endforelse
    </div>
@endsection

@push('scripts')
    <script>
        // tombol simpan foto aktif setelah file dipilih
        $('#foto_profil').on('change', function() {
            var nama = this.files[0] ? this.files[0].name : '';
            $('#namaFoto').text(nama || 'Pilih foto (jpg/png/webp, maks 5 MB)');
            $('#tombolFoto').prop('disabled', ! nama);
        });
    </script>
@endpush
