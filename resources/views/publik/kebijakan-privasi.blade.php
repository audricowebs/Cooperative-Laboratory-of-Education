@extends('layout.publik')

@section('title', 'Kebijakan Privasi')
@section('deskripsi', 'Cara ' . config('sekolah.nama') . ' mengumpulkan, memakai, dan melindungi data siswa, guru, dan pengunjung situs.')

@section('content')
    <div class="cl-pub-head">
        <span class="cl-pub-eyebrow">Kebijakan</span>
        <h1>Kebijakan Privasi</h1>
        <p>Halaman ini menjelaskan data apa yang dikumpulkan aplikasi sekolah, siapa yang bisa melihatnya, dan bagaimana data dilindungi.</p>
    </div>

    <section class="cl-pub-section" style="padding-top: 24px;">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cl-pub-panel">
                    <div class="cl-pub-prose">
                        <h2>1. Data yang dikumpulkan</h2>
                        <p>Aplikasi ini menyimpan data yang diperlukan untuk kegiatan belajar mengajar:</p>
                        <ul>
                            <li><strong>Data akun:</strong> nama lengkap, username, alamat email, peran (admin, guru, murid), foto profil, kelas, dan rayon.</li>
                            <li><strong>Data akademik:</strong> tugas, pengumpulan tugas dan berkasnya, nilai, catatan guru, kehadiran, serta karya yang diunggah.</li>
                            <li><strong>Laporan pribadi:</strong> jenis masalah, deskripsi, nomor telepon pelapor, dan bukti pendukung yang dikirim murid kepada guru.</li>
                            <li><strong>Data teknis:</strong> cookie sesi untuk menjaga status login dan alamat IP saat login untuk membatasi percobaan masuk.</li>
                        </ul>

                        <h2>2. Data yang tampil untuk publik</h2>
                        <p>Sebagian data sengaja dibuka agar sekolah dan hasil belajar dapat dilihat masyarakat:</p>
                        <ul>
                            <li>Portofolio siswa: nama, kelas/rayon, foto profil (jika diunggah), karya yang sudah disetujui wali kelas, poin, dan lencana.</li>
                            <li>Galeri karya: judul, deskripsi, dan berkas karya yang sudah disetujui.</li>
                            <li>Direktori guru: nama, mata pelajaran yang diampu, dan kelas yang diwalikan. Email, username, dan nomor telepon guru tidak ditampilkan.</li>
                            <li>Berita, agenda, profil sekolah, dan dokumen resmi sekolah.</li>
                        </ul>
                        <p>Data akademik seperti nilai, kehadiran, berkas tugas, dan laporan pribadi <strong>tidak</strong> terbuka untuk publik. Data tersebut hanya bisa diakses pemilik data, guru yang berwenang, dan admin sekolah setelah login.</p>

                        <h2>3. Tujuan penggunaan</h2>
                        <p>Data dipakai untuk menjalankan kegiatan belajar, menilai hasil belajar, mencatat kehadiran, menyampaikan pengumuman, serta menampilkan karya dan profil sekolah. Data tidak diperjualbelikan dan tidak dibagikan ke pihak ketiga untuk tujuan periklanan.</p>

                        <h2>4. Penyimpanan dan keamanan</h2>
                        <p>Kata sandi disimpan dalam bentuk terenkripsi (hash) dan tidak dapat dibaca oleh pengelola. Berkas sensitif seperti bukti laporan, berkas tugas, dan lampiran materi disimpan di penyimpanan privat dan hanya dapat diunduh lewat tautan yang diperiksa hak aksesnya. Percobaan login dibatasi untuk mencegah akses paksa.</p>

                        <h2>5. Hak siswa dan orang tua</h2>
                        <ul>
                            <li>Meminta pembaruan data yang tidak sesuai (nama, kelas, foto profil).</li>
                            <li>Meminta karyanya tidak ditampilkan di galeri atau portofolio publik.</li>
                            <li>Menanyakan data apa saja yang tersimpan dan siapa yang dapat mengaksesnya.</li>
                        </ul>
                        <p>Permintaan dapat disampaikan ke wali kelas atau admin sekolah melalui kontak di bawah.</p>

                        <h2>6. Perubahan kebijakan</h2>
                        <p>Kebijakan ini dapat diperbarui mengikuti perubahan layanan atau peraturan yang berlaku. Versi terbaru selalu tersedia di halaman ini.</p>

                        <h2>7. Kontak</h2>
                        <p>Pertanyaan tentang privasi dapat disampaikan ke {{ config('sekolah.nama') }} melalui email
                            <a href="mailto:{{ config('sekolah.email') }}">{{ config('sekolah.email') }}</a>
                            atau telepon {{ config('sekolah.telepon') }} pada jam operasional {{ config('sekolah.jam_operasional') }}.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cl-pub-panel">
                    <div class="cl-k mb-3">Ringkasan</div>
                    <p class="cl-desc mb-2"><i class="fa-solid fa-eye me-2"></i>Publik: karya, portofolio siswa, direktori guru, berita, agenda, dokumen.</p>
                    <p class="cl-desc mb-2"><i class="fa-solid fa-lock me-2"></i>Privat: nilai, kehadiran, berkas tugas, laporan pribadi.</p>
                    <p class="cl-desc mb-0"><i class="fa-solid fa-shield-halved me-2"></i>Kata sandi terenkripsi, berkas sensitif tidak dapat diakses langsung.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
