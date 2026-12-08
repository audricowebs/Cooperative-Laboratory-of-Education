{{-- form tambah & edit jadwal. $jadwal bernilai null saat menambah baru --}}
@php
    $sedangEdit = ! empty($jadwal->id);
    $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
@endphp

<div class="cl-form-wrap">
    <div class="cl-page-head">
        <div>
            <h2 class="cl-h2">{{ $sedangEdit ? 'Edit Jadwal' : 'Tambah Jadwal' }}</h2>
            <p class="cl-sub mb-0">Jadwal pelajaran per kelas, tampil di beranda murid dan guru.</p>
        </div>
        <a href="{{ route('admin.jadwal.index') }}" class="cl-btn-outline">
            <i class="fa-solid fa-arrow-left"></i>Kembali
        </a>
    </div>

    <form action="{{ $sedangEdit ? route('admin.jadwal.update', $jadwal->id) : route('admin.jadwal.store') }}" method="POST"
        class="cl-form-card" novalidate>
        @csrf
        @if ($sedangEdit)
            @method('PUT')
        @endif

        <div class="cl-field">
            <label for="tahun_ajaran_id" class="cl-label">Tahun Ajaran <small>opsional (otomatis tahun aktif)</small></label>
            <select name="tahun_ajaran_id" id="tahun_ajaran_id" class="cl-input @error('tahun_ajaran_id') is-invalid @enderror">
                <option value="">Gunakan Tahun Ajaran Aktif</option>
                @foreach ($daftarTahunAjaran ?? [] as $ta)
                    <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id', $jadwal->tahun_ajaran_id ?? '') == $ta->id ? 'selected' : '' }}>
                        {{ $ta->labelLengkap() }}{{ $ta->is_active ? ' — Aktif' : '' }}
                    </option>
                @endforeach
            </select>
            @error('tahun_ajaran_id')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="cl-field">
                    <label for="kelas_id" class="cl-label">Kelas</label>
                    <select name="kelas_id" id="kelas_id" class="cl-input @error('kelas_id') is-invalid @enderror" required>
                        <option value="">Pilih Kelas...</option>
                        @foreach ($daftarKelas as $kelas)
                            <option value="{{ $kelas->id }}" {{ old('kelas_id', $jadwal->kelas_id ?? '') == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="cl-field">
                    <label for="mapel_id" class="cl-label">Mata Pelajaran</label>
                    <select name="mapel_id" id="mapel_id" class="cl-input @error('mapel_id') is-invalid @enderror" required>
                        <option value="">Pilih Mapel...</option>
                        @foreach ($daftarMapel as $mapel)
                            <option value="{{ $mapel->id }}" {{ old('mapel_id', $jadwal->mapel_id ?? '') == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                    @error('mapel_id')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>

        <div class="cl-field">
            <label for="tahun_ajaran_id" class="cl-label">Tahun Ajaran <small>opsional (otomatis tahun aktif)</small></label>
            <select name="tahun_ajaran_id" id="tahun_ajaran_id" class="cl-input @error('tahun_ajaran_id') is-invalid @enderror">
                <option value="">Gunakan Tahun Ajaran Aktif</option>
                @foreach ($daftarTahunAjaran ?? [] as $ta)
                    <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id', $jadwal->tahun_ajaran_id ?? '') == $ta->id ? 'selected' : '' }}>
                        {{ $ta->labelLengkap() }}{{ $ta->is_active ? ' — Aktif' : '' }}
                    </option>
                @endforeach
            </select>
            @error('tahun_ajaran_id')
                <small class="cl-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="cl-field">
                    <label for="hari" class="cl-label">Hari</label>
                    <select name="hari" id="hari" class="cl-input @error('hari') is-invalid @enderror" required>
                        <option value="">Pilih Hari...</option>
                        @foreach ($daftarHari as $hari)
                            <option value="{{ $hari }}" {{ old('hari', $jadwal->hari ?? '') == $hari ? 'selected' : '' }}>
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>
                    @error('hari')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="cl-field">
                    <label for="jam_mulai" class="cl-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="jam_mulai" class="cl-input @error('jam_mulai') is-invalid @enderror" required
                        value="{{ old('jam_mulai', $sedangEdit ? substr($jadwal->jam_mulai, 0, 5) : '') }}">
                    @error('jam_mulai')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="cl-field">
                    <label for="jam_selesai" class="cl-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="jam_selesai" class="cl-input @error('jam_selesai') is-invalid @enderror" required
                        value="{{ old('jam_selesai', $sedangEdit ? substr($jadwal->jam_selesai, 0, 5) : '') }}">
                    <small class="cl-field-hint">Harus setelah jam mulai.</small>
                    @error('jam_selesai')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>

        <div class="cl-form-aksi">
            <a href="{{ route('admin.jadwal.index') }}" class="cl-btn cl-btn-gray cl-btn-lg">Batal</a>
            <button type="submit" class="cl-btn cl-btn-lg">
                <i class="fa-solid fa-floppy-disk"></i>{{ $sedangEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
            </button>
        </div>
    </form>
</div>
