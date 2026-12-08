{{-- panel Panduan Laporan Pribadi, dipakai halaman laporan guru & murid. $untukGuru = pakai teks untuk guru --}}
<div class="cl-panel cl-panduan cl-sticky-top">
    <div class="cl-panduan-kepala">
        <span class="cl-panduan-iko"><i class="fa-solid fa-shield-halved"></i></span>
        <div>
            <div class="cl-k">Panduan</div>
            <h2 class="cl-h2">Laporan Pribadi</h2>
        </div>
    </div>

    @if ($untukGuru)
        <p>
            Ini adalah tempat dimana murid membuat laporan secara pribadi, berupa laporan perundungan, pemerasan,
            indikasi kecurangan, atau perilaku tidak pantas oleh murid lainnya. Laporan harus ditindaklanjuti,
            sekecil apa pun. Guru perlu memahami perasaan murid dan pelaku, boleh menghubungi pelapor lewat
            nomor telepon yang diinput, dan perlu menegur pelapor jika laporannya palsu. Tindak lanjut dilakukan
            di luar aplikasi dengan menghubungi pelapor.
        </p>
    @else
        <p>
            Ini adalah tempat dimana kamu bisa membuat laporan secara pribadi ke Guru mata pelajaran/guru BK,
            berupa laporan perundungan, indikasi kecurangan, atau perilaku tidak pantas yang orang lain lakukan.
            Harus disertai bukti berupa jam, tanggal, dan tempat kejadian (dalam lingkungan sekolah atau luar sekolah),
            serta telepon anda dan pelaku (jika tahu). Jika terjadi di luar sekolah, harus disertai dengan hasil
            rekaman atau foto. Tolong jangan memberikan laporan palsu atau mengirim hal yang tidak pantas di sini.
        </p>
    @endif

    <div class="cl-panduan-catatan">
        <i class="fa-solid fa-lock"></i>Laporan bersifat privat, hanya guru penerima yang bisa membacanya.
    </div>
</div>
