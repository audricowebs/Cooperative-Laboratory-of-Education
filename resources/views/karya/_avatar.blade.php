{{-- avatar orang: foto profil kalau ada, kalau tidak pakai inisial nama. $orang = user --}}
@if (! empty($orang->foto_profil))
    <img src="{{ $orang->foto_profil }}" alt="" class="cl-orang-foto">
@else
    <span class="cl-orang-foto">{{ strtoupper(substr($orang->nama_lengkap ?? '?', 0, 1)) }}</span>
@endif
