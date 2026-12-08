{{-- bintang statis. $nilai = banyak bintang yang terisi (0-5) --}}
@for ($i = 1; $i <= 5; $i++)
    <i class="fa-solid fa-star cl-star {{ $i <= $nilai ? 'on' : '' }}" aria-hidden="true"></i>
@endfor
