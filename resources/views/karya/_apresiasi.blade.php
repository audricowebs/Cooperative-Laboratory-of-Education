{{-- kotak Beri Apresiasi: tamu diminta login, karya sendiri tidak bisa, yang sudah memberi tidak bisa lagi.
    $karya & $apresiasiSaya sudah ada di halaman pemanggil --}}
@php
    $karyaSendiri = Auth::check() && (int) $karya->user_id === (int) Auth::user()->id;
    $sapaan = (Auth::check() && Auth::user()->role === 'guru') ? 'Anda' : 'Kamu';
@endphp

<div class="cl-panel">
    <h2 class="cl-h2 mb-2"><i class="fa-solid fa-heart cl-apresiasi-judul-iko"></i>Beri Apresiasi</h2>

    @guest
        <p class="cl-sub mb-3">Masuk untuk memberi bintang pada karya ini.</p>
        <a href="{{ route('login') }}" class="cl-btn cl-btn-blue cl-apresiasi-kirim">
            <i class="fa-solid fa-right-to-bracket"></i>Masuk
        </a>
    @elseif ($karyaSendiri)
        <div class="cl-tidak-ada">
            <i class="fa-solid fa-circle-info"></i>{{ $sapaan }} tidak bisa memberi apresiasi pada karya sendiri.
        </div>
    @elseif ($apresiasiSaya)
        <div class="cl-apresiasi-sudah">
            <div class="cl-bintang">@include('karya._bintang', ['nilai' => $apresiasiSaya->rating])</div>
        </div>
        <p class="cl-sub mt-3 mb-0">{{ $sapaan }} sudah memberi apresiasi pada karya ini.</p>
    @else
        {{-- satu route apresiasi untuk semua role (otorisasi di KaryaPolicy) --}}
        <form action="{{ route('karya.apresiasi.store', $karya->id) }}" method="POST" novalidate>
            @csrf
            <label class="cl-label">Beri Bintang</label>
            <div class="cl-star-picker" id="bintangPicker">
                {{-- urutan 5 -> 1, ditampilkan terbalik lewat CSS supaya bintang menyala dari kiri --}}
                @for ($bintang = 5; $bintang >= 1; $bintang--)
                    <input type="radio" name="rating" value="{{ $bintang }}" id="bintang{{ $bintang }}"
                        {{ old('rating') == $bintang ? 'checked' : '' }}>
                    <label for="bintang{{ $bintang }}" data-nilai="{{ $bintang }}" title="{{ $bintang }} bintang">
                        <i class="fa-solid fa-star"></i>
                    </label>
                @endfor
            </div>
            <small class="cl-field-hint" id="bintangKeterangan">Klik bintang untuk menilai</small>
            @error('rating')
                <small class="cl-error">{{ $message }}</small>
            @enderror

            <button type="submit" class="cl-btn cl-apresiasi-kirim mt-3">
                <i class="fa-solid fa-paper-plane"></i>Kirim Apresiasi
            </button>
        </form>
    @endif
</div>

@push('scripts')
    <script>
        $(function() {
            // bintang menyala sampai nilai yang dipilih / di-hover
            $('.cl-star-picker').each(function() {
                var $pilih = $(this);
                var keterangan = { 1: 'Perlu banyak perbaikan', 2: 'Kurang bagus', 3: 'Cukup bagus', 4: 'Bagus', 5: 'Keren sekali!' };
                var nilaiTerpilih = function() {
                    var terpilih = $pilih.find('input:checked');
                    return terpilih.length ? Number(terpilih.val()) : 0;
                };
                var nyalakan = function(nilai) {
                    $pilih.find('label').each(function() {
                        $(this).toggleClass('on', Number($(this).data('nilai')) <= nilai);
                    });
                };
                var perbaruiTeks = function(nilai) {
                    $('#bintangKeterangan').text(nilai ? nilai + ' bintang · ' + keterangan[nilai] : 'Klik bintang untuk menilai');
                };
                nyalakan(nilaiTerpilih());
                perbaruiTeks(nilaiTerpilih());

                $pilih.on('mouseenter', 'label', function() { nyalakan(Number($(this).data('nilai'))); })
                    .on('mouseleave', function() { nyalakan(nilaiTerpilih()); })
                    .on('focusin', 'input', function() { nyalakan(Number($(this).val())); })
                    .on('focusout', function() { nyalakan(nilaiTerpilih()); })
                    .on('change', 'input', function() {
                        nyalakan(nilaiTerpilih());
                        perbaruiTeks(nilaiTerpilih());
                    });
            });
        });
    </script>
@endpush
