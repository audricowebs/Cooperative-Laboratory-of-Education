@extends('layout.app')

@section('title', 'Buat Password Baru')
@section('page-title', 'Keamanan Akun')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <form action="{{ route('akun.password-awal.update') }}" method="POST" class="cl-form-card" novalidate>
                @csrf
                @method('PUT')

                <h1 class="cl-h2 mb-2">Buat Password Baru</h1>
                <p class="cl-sub mb-4">Password sementara hanya untuk login pertama. Buat password pribadi minimal 12 karakter untuk melanjutkan.</p>

                <div class="cl-field">
                    <label for="password_baru" class="cl-label">Password Baru</label>
                    <input type="password" name="password_baru" id="password_baru"
                        class="cl-input @error('password_baru') is-invalid @enderror"
                        autocomplete="new-password" minlength="12" required autofocus>
                    @error('password_baru')
                        <small class="cl-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="cl-field">
                    <label for="password_baru_confirmation" class="cl-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_baru_confirmation" id="password_baru_confirmation"
                        class="cl-input" autocomplete="new-password" minlength="12" required>
                </div>

                <div class="cl-form-aksi">
                    <button type="submit" class="cl-btn cl-btn-lg">
                        <i class="fa-solid fa-shield-halved"></i>Simpan Password dan Lanjutkan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
