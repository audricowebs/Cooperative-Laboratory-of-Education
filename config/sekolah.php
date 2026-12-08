<?php

// =====================================================================
// IDENTITAS SEKOLAH (TEMPLATE)
// Semua halaman publik membaca nilai di sini: beranda, profil sekolah,
// kebijakan privasi, dan dokumen. Saat aplikasi dipakai satu sekolah,
// cukup ganti isi file ini tanpa menyentuh view.
// =====================================================================

return [
    'nama' => 'Sekolah Contoh Nusantara',
    'jenis' => 'SMK',
    'tagline' => 'Belajar kolaboratif, berkarya nyata.',
    'deskripsi' => 'Sekolah menengah kejuruan yang menyiapkan lulusan siap kerja melalui pembelajaran berbasis proyek. Siswa belajar dalam kelompok, mengerjakan tugas nyata, dan memamerkan karyanya secara terbuka.',

    // kontak & lokasi
    'alamat' => 'Jl. Pendidikan No. 1, Kota Contoh, Provinsi Contoh 12345',
    'telepon' => '(021) 1234-5678',
    'whatsapp' => '0812-0000-0000',
    'email' => 'info@sekolahcontoh.sch.id',
    'jam_operasional' => 'Senin–Jumat, 07.00–15.00 WIB',
    'maps_url' => 'https://maps.google.com/?q=Jl.+Pendidikan+No.+1',
    'sosial' => [
        'instagram' => '',
        'youtube' => '',
        'facebook' => '',
    ],

    // profil
    'visi' => 'Menjadi sekolah rujukan yang menghasilkan lulusan kompeten, berkarakter, dan mampu berkolaborasi di dunia kerja.',
    'misi' => [
        'Menyelenggarakan pembelajaran berbasis proyek yang dekat dengan kebutuhan industri.',
        'Membiasakan siswa bekerja dalam kelompok dan menyelesaikan masalah nyata.',
        'Mengembangkan budaya berkarya, menghargai proses, dan menerima masukan.',
        'Menjalin kerja sama dengan dunia usaha, dunia industri, dan masyarakat.',
    ],
    'sejarah' => [
        'Sekolah Contoh Nusantara berdiri sebagai sekolah kejuruan yang berfokus pada pembelajaran praktik. Sejak awal, sekolah menempatkan karya siswa sebagai bukti belajar, bukan sekadar nilai di atas kertas.',
        'Seiring waktu, sekolah mengembangkan pembelajaran berbasis proyek: tugas dikerjakan dalam kelompok, hasilnya dipamerkan, dan mendapat masukan dari guru serta teman sebaya. Halaman ini adalah versi ringkas dari identitas sekolah untuk publik.',
    ],
    'kepala_sekolah' => [
        'nama' => 'Nama Kepala Sekolah, S.Pd., M.Pd.',
        'sambutan' => 'Selamat datang di situs resmi sekolah kami. Kami percaya bahwa belajar paling bermakna ketika siswa mengerjakan sesuatu yang nyata, bekerja bersama, dan berani menunjukkan hasil karyanya. Situs ini kami buka agar orang tua, mitra industri, dan masyarakat dapat mengikuti kegiatan serta perkembangan sekolah.',
    ],

    // dokumen yang bisa diunduh publik.
    // Berkasnya disimpan di folder public/unduhan/ dengan nama file yang sama.
    // Unggah/ganti/hapus berkas lewat menu admin "Dokumen Unduhan".
    // Selama berkas belum ada, halaman akan menampilkan tanda "Belum tersedia".
    'dokumen' => [
        [
            'file' => 'kalender-akademik.pdf',
            'judul' => 'Kalender Akademik',
            'deskripsi' => 'Jadwal kegiatan belajar, ujian, dan libur dalam satu tahun ajaran.',
        ],
        [
            'file' => 'tata-tertib-siswa.pdf',
            'judul' => 'Tata Tertib Siswa',
            'deskripsi' => 'Aturan, hak, dan kewajiban siswa selama menempuh pendidikan.',
        ],
        [
            'file' => 'formulir-pendaftaran.pdf',
            'judul' => 'Formulir Pendaftaran',
            'deskripsi' => 'Formulir pendaftaran siswa baru yang dapat diisi dan diserahkan ke sekolah.',
        ],
        [
            'file' => 'profil-sekolah.pdf',
            'judul' => 'Profil Sekolah',
            'deskripsi' => 'Ringkasan profil, program keahlian, dan fasilitas sekolah.',
        ],
    ],
];
