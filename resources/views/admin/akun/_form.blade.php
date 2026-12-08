{{-- form tambah & edit akun (dipakai bersama). $akun bernilai null saat menambah akun baru --}}
@php
    $sedangEdit = ! empty($akun->id);
    $roleTerpilih = old('role', $akun->role ?? 'murid');
    // mapel guru yang sudah terpilih (setelah gagal validasi pakai isian lama)
    $mapelTerpilih = session()->hasOldInput() ? (array) old('mapel', []) : ($akun ? $akun->mapelList->pluck('id')->all() : []);
@endphp

<div class="cl-form-wrap">
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">{{ $sedangEdit ? 'Edit Akun' : 'Tambah Akun' }}</h2>
            <p class="cl-sub mb-0">Akun dipakai untuk login; password bisa diganti kapan saja.</p>
        </div>
        <a href="{{ route('admin.akun.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    <form action="{{ $sedangEdit ? route('admin.akun.update', $akun->id) : route('admin.akun.store') }}" method="POST"
        class="cl-form-card" novalidate>
        @csrf
        @if ($sedangEdit)
            @method('PUT')
        @endif

        {{-- 1. Data akun --}}
        <div class="cl-sub-header">
            <span class="no">1</span><strong>Data Akun</strong>
        </div>

        <div class="cl-field">
            <label for="nama_lengkap" class="cl-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" class="cl-input @error('nama_lengkap') is-invalid @enderror"
                value="{{ old('nama_lengkap', $akun->nama_lengkap ?? '') }}" maxlength="255" required
                placeholder="Contoh: Budi Hartono">
            @error('nama_lengkap')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="cl-field">
                    <label for="username" class="cl-label">Username</label>
                    <div class="cl-input-ico">
                        <i class="fa-solid fa-at"></i>
                        <input type="text" name="username" id="username" class="cl-input @error('username') is-invalid @enderror"
                            value="{{ old('username', $akun->username ?? '') }}" maxlength="50" required
                            placeholder="dipakai untuk login">
                    </div>
                    @error('username')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="cl-field">
                    <label for="email" class="cl-label">Email</label>
                    <div class="cl-input-ico">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" id="email" class="cl-input @error('email') is-invalid @enderror"
                            value="{{ old('email', $akun->email ?? '') }}" maxlength="255" required
                            placeholder="nama@contoh.com">
                    </div>
                    @error('email')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>

        <div class="cl-field">
            <label for="password" class="cl-label">
                {{ $sedangEdit ? 'Password Baru' : 'Password' }} <small>{{ $sedangEdit ? 'kosongkan bila tidak diganti' : 'minimal 6 karakter' }}</small>
            </label>
            <div class="cl-input-ico">
                <i class="fa-solid fa-key"></i>
                <input type="text" name="password" id="password" class="cl-input @error('password') is-invalid @enderror"
                    minlength="6" {{ $sedangEdit ? '' : 'required' }}
                    placeholder="{{ $sedangEdit ? 'isi hanya kalau ingin mengganti password' : 'password untuk login' }}">
            </div>
            @error('password')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- 2. Peran & detail tambahan --}}
        <div class="cl-sub-header">
            <span class="no">2</span><strong>Peran &amp; Detail Tambahan</strong>
        </div>

        <div class="cl-field">
            <label class="cl-label">Peran Akun</label>
            <div class="cl-radio-row">
                <label class="cl-radio-card" data-role="murid">
                    <input type="radio" name="role" value="murid" {{ $roleTerpilih == 'murid' ? 'checked' : '' }}>
                    <span class="rc-ico"><i class="fa-solid fa-user-graduate"></i></span>
                    <span class="rc-text">
                        <strong>Murid</strong>
                        <small>mengerjakan tugas &amp; memamerkan karya</small>
                    </span>
                </label>
                <label class="cl-radio-card" data-role="guru">
                    <input type="radio" name="role" value="guru" {{ $roleTerpilih == 'guru' ? 'checked' : '' }}>
                    <span class="rc-ico"><i class="fa-solid fa-chalkboard-user"></i></span>
                    <span class="rc-text">
                        <strong>Guru</strong>
                        <small>membuat tugas &amp; menilai hasil kerja</small>
                    </span>
                </label>
            </div>
            @error('role')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- detail khusus murid --}}
        <div id="bagianMurid" class="d-none">
            <div class="row">
                <div class="col-md-7">
                    <div class="cl-field">
                        <label for="kelas_id" class="cl-label">Kelas</label>
                        <select name="kelas_id" id="kelas_id" class="cl-input @error('kelas_id') is-invalid @enderror">
                            <option value="">Tanpa kelas</option>
                            @foreach ($daftarKelas as $kelas)
                                <option value="{{ $kelas->id }}" {{ old('kelas_id', $akun->kelas_id ?? '') == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="cl-field">
                        <label for="rayon" class="cl-label">Rayon</label>
                        <input type="text" name="rayon" id="rayon" class="cl-input @error('rayon') is-invalid @enderror"
                            value="{{ old('rayon', $akun->rayon ?? '') }}" maxlength="50"
                            placeholder="Contoh: Cicurug 1">
                        @error('rayon')
                            <small class="cl-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- detail khusus guru --}}
        <div id="bagianGuru" class="d-none">
            <div class="cl-field mb-0">
                <label class="cl-label">Mata Pelajaran yang Diampu <small>boleh lebih dari satu</small></label>
                <div class="cl-chips">
                    @forelse ($daftarMapel as $mapel)
                        <label class="cl-chip">
                            <input type="checkbox" name="mapel[]" value="{{ $mapel->id }}"
                                {{ in_array($mapel->id, $mapelTerpilih) ? 'checked' : '' }}>
                            <span>{{ $mapel->nama_mapel }}</span>
                        </label>
                    @empty
                        <span class="cl-sub">Belum ada mapel, buat dulu di menu Mata Pelajaran.</span>
                    @endforelse
                </div>
                <small class="cl-field-hint">Guru tanpa mapel belum bisa membuat tugas.</small>
                @error('mapel.*')
                    <small class="cl-error">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="cl-form-aksi">
            <a href="{{ route('admin.akun.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
            <button type="submit" class="cl-btn cl-btn-lg">
                <i class="fa-solid fa-floppy-disk"></i>{{ $sedangEdit ? 'Simpan Perubahan' : 'Simpan Akun' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(function() {
            // tampilkan bagian detail sesuai peran yang dipilih (murid: kelas & rayon, guru: mapel)
            function terapkanRole() {
                var role = $('input[name="role"]:checked').val();
                $('#bagianMurid').toggleClass('d-none', role !== 'murid');
                $('#bagianGuru').toggleClass('d-none', role !== 'guru');
            }
            $('input[name="role"]').on('change', terapkanRole);
            terapkanRole();
        });
    </script>
@endpush
