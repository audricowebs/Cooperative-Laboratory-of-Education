@extends('layout.app')

@section('title', 'Laporan Pribadi')
@section('page-title', 'Laporan Pribadi')

@section('content')
    <div class="row g-4">
        {{-- kiri: form laporan --}}
        <div class="col-lg-7">
            {{-- pake enctype supaya bisa mengupload gambar bukti --}}
            <form action="{{ route('murid.laporan.store') }}" method="POST" enctype="multipart/form-data"
                class="cl-panel h-100" novalidate>
                @csrf

                {{-- peringatan huruf kapital sesuai Figma --}}
                <p class="fw-bold text-center mb-4" style="font-family: var(--cl-font-ui); font-size: 13px;">
                    TOLONG BACA PANDUAN YANG ADA DI SEBELAH KANAN SEBELUM MENGISI LAPORAN
                </p>

                {{-- guru penerima: chips mata pelajaran (Figma: MTK, B.InDo, ..., BK) --}}
                <div class="mb-3">
                    <label class="cl-label">Pilih Guru Penerima</label>
                    <div class="cl-chips">
                        @foreach ($daftarGuru as $guru)
                            <label class="cl-chip">
                                <input type="radio" name="guru_id" value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'checked' : '' }}>
                                <span>{{ $guru->mapel->nama_mapel ?? $guru->nama_lengkap }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('guru_id')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- jenis masalah: teks bebas sesuai Figma --}}
                <div class="mb-3">
                    <label for="jenis_masalah" class="cl-label">Jenis masalah</label>
                    <input type="text" name="jenis_masalah" id="jenis_masalah" class="cl-input @error('jenis_masalah') is-invalid @enderror"
                        placeholder="Masalah apa yang ingin kamu laporkan?" value="{{ old('jenis_masalah') }}" maxlength="255">
                    @error('jenis_masalah')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="bukti_png" class="cl-label">Bukti <span style="color: #777;">(opsional, berupa gambar)</span></label>
                    <input type="file" name="bukti_png" id="bukti_png" class="cl-input @error('bukti_png') is-invalid @enderror">
                    <small class="cl-k">PNG, JPG, JPEG, atau WEBP (maksimal 20 MB).</small>
                    @error('bukti_png')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="telp_pelapor" class="cl-label">Masukan Nomor Telephone Anda</label>
                    <input type="text" name="telp_pelapor" id="telp_pelapor" class="cl-input @error('telp_pelapor') is-invalid @enderror"
                        placeholder="0xx-xxxx-xxxx" value="{{ old('telp_pelapor') }}" maxlength="25">
                    @error('telp_pelapor')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="telp_pelaku" class="cl-label">Masukan Nomor Telephone Pelaku (opsional)</label>
                    <input type="text" name="telp_pelaku" id="telp_pelaku" class="cl-input @error('telp_pelaku') is-invalid @enderror"
                        placeholder="0xx-xxxx-xxxx" value="{{ old('telp_pelaku') }}" maxlength="25">
                    @error('telp_pelaku')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <textarea name="deskripsi" id="deskripsi" rows="6" placeholder="Deskripsi Laporan"
                        class="cl-input @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- tombol Kirim oranye + ikon pesawat sesuai Figma, di kanan bawah --}}
                <div class="text-end">
                    <button type="submit" class="cl-btn" style="background: #f5a623;">
                        <i class="fa-solid fa-paper-plane me-1"></i>Kirim
                    </button>
                </div>
            </form>
        </div>

        {{-- kanan: Panduan Laporan Pribadi --}}
        <div class="col-lg-5">
            <div class="cl-panel h-40">
                <h2 class="cl-h2 text-center mb-3">Panduan<br>Laporan Pribadi</h2>
                <p class="mb-4" style="font-size: 12.5px;">
                    Ini adalah tempat dimana kamu bisa membuat laporan secara pribadi ke Guru mata pelajaran/guru BK,
                    berupa laporan perundungan, indikasi kecurangan, atau perilaku tidak pantas yang orang lain lakukan.
                    Harus disertai bukti berupa jam, tanggal, dan tempat kejadian (dalam lingkungan sekolah atau luar sekolah),
                    serta telepon anda dan pelaku (jika tahu). Jika terjadi di luar sekolah, harus disertai dengan hasil
                    rekaman atau foto. Tolong jangan memberikan laporan palsu atau mengirim hal yang tidak pantas di sini.
                </p>
            </div>
        </div>
    </div>
@endsection
