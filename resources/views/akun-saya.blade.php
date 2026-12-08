@extends('layout.app')

@section('title', 'Kelola Akun')
@section('page-title', 'Kelola Akun')

@php $role = ['admin' => 'Admin', 'guru' => 'Guru', 'murid' => 'Murid']; @endphp

@section('content')
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">Kelola Akun</h2>
            <p class="cl-sub mb-0">Ubah profil dan password akunmu sendiri. Username, kelas, rayon, dan mapel hanya bisa diubah admin.</p>
        </div>
    </div>

    <div class="row g-3">
        {{-- kiri: profil --}}
        <div class="col-lg-5">
            <div class="cl-panel h-100">
                <h2 class="cl-h2 mb-3">Profil Saya</h2>

                <div class="cl-orang cl-orang-besar mb-3">
                    @if ($user->foto_profil)
                        <img src="{{ $user->foto_profil }}" alt="Foto {{ $user->nama_lengkap }}" class="cl-orang-foto" style="width: 64px; height: 64px;">
                    @else
                        <span class="cl-orang-foto" style="width: 64px; height: 64px; font-size: 24px;">{{ strtoupper(substr($user->nama_lengkap, 0, 2)) }}</span>
                    @endif
                    <div>
                        <div class="cl-orang-nama" style="font-size: 18px;">{{ $user->nama_lengkap }}</div>
                        <div class="cl-ket">&#64;{{ $user->username }} · <span class="cl-tag cl-tag-mapel" style="padding: 3px 9px;">{{ $role[$user->role] ?? $user->role }}</span></div>
                    </div>
                </div>

                <div class="cl-info-list">
                    @if ($user->role === 'murid')
                        <div>
                            <i class="fa-solid fa-users"></i>
                            <div><span>Kelas</span><strong>{{ $user->kelas->nama_kelas ?? 'Tanpa kelas' }}</strong></div>
                        </div>
                        <div>
                            <i class="fa-solid fa-location-dot"></i>
                            <div><span>Rayon</span><strong>{{ $user->rayon ?? '-' }}</strong></div>
                        </div>
                    @elseif ($user->role === 'guru')
                        <div>
                            <i class="fa-solid fa-book-open"></i>
                            <div><span>Mapel yang Diampu</span><strong>{{ $user->mapelList->pluck('nama_mapel')->implode(', ') ?: 'Belum ada' }}</strong></div>
                        </div>
                    @endif
                    <div>
                        <i class="fa-solid fa-envelope"></i>
                        <div><span>Email</span><strong>{{ $user->email }}</strong></div>
                    </div>
                </div>

                {{-- ganti foto profil (fitur ini untuk akun murid) --}}
                @if ($user->role === 'murid')
                    <hr class="my-4" style="border-color: var(--cl-line); opacity: 1;">
                    <h3 class="cl-h2 mb-3" style="font-size: 15px;">Foto Profil</h3>
                    <form action="{{ route('akun.saya.foto') }}" method="POST" enctype="multipart/form-data" class="cl-profil-foto-form">
                        @csrf
                        <input type="file" name="foto_profil" id="foto_profil" accept=".jpg,.jpeg,.png,.webp" hidden required>
                        <label for="foto_profil" class="cl-btn cl-btn-sm cl-btn-gray" style="cursor: pointer;">
                            <i class="fa-solid fa-camera me-1"></i>Pilih Foto
                        </label>
                        <span class="cl-ket" id="namaFoto">jpg/png/webp, maks 5 MB</span>
                        <button type="submit" class="cl-btn cl-btn-sm" id="tombolFoto" disabled>Simpan Foto</button>
                        @error('foto_profil')
                            <small class="cl-error d-block">{{ $message }}</small>
                        @enderror
                    </form>
                @endif
            </div>
        </div>

        <div class="col-lg-7">
            {{-- ubah profil: nama & email --}}
            <form action="{{ route('akun.saya.update') }}" method="POST" class="cl-form-card mb-3" novalidate>
                @csrf
                @method('PUT')

                <h2 class="cl-h2 mb-4">Ubah Profil</h2>

                <div class="cl-field">
                    <label for="nama_lengkap" class="cl-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" class="cl-input @error('nama_lengkap') is-invalid @enderror"
                        value="{{ old('nama_lengkap', $user->nama_lengkap) }}" maxlength="255" required>
                    @error('nama_lengkap')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-field mb-0">
                    <label for="email" class="cl-label">Email</label>
                    <div class="cl-input-ico">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" id="email" class="cl-input @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}" maxlength="255" required>
                    </div>
                    @error('email')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-form-aksi">
                    <button type="submit" class="cl-btn cl-btn-lg">
                        <i class="fa-solid fa-floppy-disk"></i>Simpan Profil
                    </button>
                </div>
            </form>

            {{-- ganti password: wajib isi password lama --}}
            <form action="{{ route('akun.saya.password') }}" method="POST" class="cl-form-card" novalidate>
                @csrf
                @method('PUT')

                <h2 class="cl-h2 mb-4"><i class="fa-solid fa-key me-2 cl-pintasan-iko"></i>Ganti Password</h2>

                <div class="cl-field">
                    <label for="password_lama" class="cl-label">Password Lama</label>
                    <div class="cl-search cl-pass-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password_lama" id="password_lama" class="cl-input @error('password_lama') is-invalid @enderror"
                            autocomplete="current-password" required>
                        <button type="button" class="cl-pass-toggle" data-target="#password_lama" aria-label="Tampilkan password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password_lama')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="cl-field">
                            <label for="password_baru" class="cl-label">Password Baru</label>
                            <div class="cl-search cl-pass-wrap">
                                <i class="fa-solid fa-lock"></i>
                                <input type="password" name="password_baru" id="password_baru" class="cl-input @error('password_baru') is-invalid @enderror"
                                    autocomplete="new-password" minlength="6" required>
                                <button type="button" class="cl-pass-toggle" data-target="#password_baru" aria-label="Tampilkan password">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                            <small class="cl-field-hint">Minimal 6 karakter.</small>
                            @error('password_baru')
                                <small class="cl-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="cl-field">
                            <label for="password_baru_confirmation" class="cl-label">Ulangi Password Baru</label>
                            <div class="cl-search cl-pass-wrap">
                                <i class="fa-solid fa-lock"></i>
                                <input type="password" name="password_baru_confirmation" id="password_baru_confirmation" class="cl-input @error('password_baru') is-invalid @enderror"
                                    autocomplete="new-password" minlength="6" required>
                                <button type="button" class="cl-pass-toggle" data-target="#password_baru_confirmation" aria-label="Tampilkan password">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cl-form-aksi">
                    <button type="submit" class="cl-btn cl-btn-lg">
                        <i class="fa-solid fa-shield-halved"></i>Ganti Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // tampilkan / sembunyikan password
        $('.cl-pass-toggle').on('click', function () {
            var $input = $($(this).data('target'));
            var tampil = $input.attr('type') === 'password';
            $input.attr('type', tampil ? 'text' : 'password');
            $(this).find('i').toggleClass('fa-eye', tampil).toggleClass('fa-eye-slash', ! tampil);
        });

        // tombol simpan foto aktif setelah file dipilih
        $('#foto_profil').on('change', function() {
            var nama = this.files[0] ? this.files[0].name : '';
            $('#namaFoto').text(nama || 'jpg/png/webp, maks 5 MB');
            $('#tombolFoto').prop('disabled', ! nama);
        });
    </script>
@endpush
