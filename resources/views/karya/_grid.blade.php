{{-- grid kartu karya + pencarian + urutan.
    $ruteDetail = nama route detail, $pesanKosong = tulisan saat tidak ada karya,
    $pembuat (opsional) = semua karya milik satu orang (halaman profil) --}}
@php
    $dataKartu = ['ruteDetail' => $ruteDetail];
    if (isset($pembuat)) {
        $dataKartu['pembuat'] = $pembuat;
    }
@endphp

<div class="cl-galeri-grid">
    @forelse ($daftarKarya as $karya)
        @include('karya._kartu', $dataKartu + ['urutan' => $loop->index])
    @empty
        <div class="cl-empty" style="grid-column: 1 / -1;">{{ $pesanKosong ?? 'Belum ada karya yang dipamerkan.' }}</div>
    @endforelse
    <div class="cl-empty d-none" id="karyaKosong" style="grid-column: 1 / -1;">
        <i class="fa-regular fa-face-meh cl-empty-ico"></i>Tidak ada karya yang cocok dengan pencarianmu.
    </div>
</div>

@push('scripts')
    <script>
        $(function() {
            // klik di area mana pun pada kartu = buka detail (kecuali klik link di dalam kartu)
            $(document).on('click', '.cl-karya[data-href]', function(e) {
                if ($(e.target).closest('a').length) return;
                window.location.href = $(this).attr('data-href');
            });

            // pencarian judul / nama pembuat / deskripsi
            var $cari = $('#cariKarya');
            if ($cari.length) {
                $cari.on('input', function() {
                    var kata = $cari.val().trim().toLowerCase();
                    var nampak = 0;
                    $('.karya-item').each(function() {
                        var cocok = $(this).attr('data-cari').indexOf(kata) > -1;
                        $(this).toggle(cocok);
                        if (cocok) nampak++;
                    });
                    $('#jumlahKarya').text(nampak + ' karya');
                    $('#karyaKosong').toggleClass('d-none', nampak > 0);
                });
            }

            // urutkan kartu: terbaru / rating tertinggi / terbanyak apresiasi
            $('#urutKarya').on('change', function() {
                var kunci = this.value;
                var urutkan = function(a, b) {
                    var selisih = kunci === 'rating'
                        ? $(b).data('rating') - $(a).data('rating')
                        : (kunci === 'jumlah' ? $(b).data('jumlah') - $(a).data('jumlah') : 0);
                    return selisih || $(a).data('urutan') - $(b).data('urutan');
                };
                $('.cl-galeri-grid').append($.makeArray($('.karya-item')).sort(urutkan));
            });
        });
    </script>
@endpush
