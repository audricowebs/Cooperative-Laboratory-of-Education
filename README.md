# CoLab-Edu

CoLab-Edu adalah aplikasi sekolah untuk mengelola tugas, pengumpulan individu dan kelompok, materi, karya/portofolio murid, penilaian, presensi, laporan, dan pengumuman.

## Teknologi

- PHP 8.3+
- Laravel 13
- MySQL/MariaDB
- Laravel Excel untuk impor dan ekspor XLSX

## Fitur utama

- **Publik:** situs sekolah, berita, dokumen, dan galeri karya yang sudah disetujui.
- **Admin:** akun, kelas, mata pelajaran, jadwal, tahun ajaran, berita, pengumuman, dan dokumen.
- **Guru:** tugas, kelompok, materi, penilaian, persetujuan karya, serta presensi.
- **Murid:** tugas, pengumpulan/revisi, karya, materi, nilai, poin, kelompok, dan presensi.
- **Semua akun:** notifikasi dan pengaturan akun masing-masing.

## Menjalankan secara lokal

Pastikan PHP 8.3+, Composer 2, MySQL/MariaDB, dan ekstensi PHP yang diminta oleh `composer.lock` sudah tersedia.

Di PowerShell dari folder project:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`, lalu buat skema dan data demo:

```powershell
php artisan migrate
php artisan db:seed
php artisan serve
```

Buka `http://localhost:8000`. Data akun demo dari seeder memakai password `password`; gunakan hanya di lingkungan lokal dan jangan jalankan seeder demo di production. File `.env.example` berisi nilai development, bukan konfigurasi production.

## Akun sekolah

Admin sekolah dapat mengimpor roster guru dan murid lewat **Admin → Akun → Import Excel**. Unduh template, isi data akun tanpa kolom password, lalu unggah. Aplikasi membuat password sementara unik dan mengunduh file kredensial satu kali. Simpan serta bagikan file itu melalui jalur aman; pengguna wajib mengganti password saat login pertama. Jika file hilang, admin dapat mengatur password baru lewat Edit Akun.

Untuk membuat admin pertama pada deployment production, gunakan command berikut setelah environment dan migration siap:

```bash
php artisan admin:bootstrap --username=<username-admin> --email=<email-admin> --name="<nama-admin>"
```

Command hanya berjalan saat `APP_ENV=production`, menolak jika admin sudah ada, dan menampilkan password sementara satu kali. Simpan output dengan aman. Lihat [prosedur deploy](docs/prosedur-deploy.md) sebelum menjalankan command tersebut.

## Test dan pemeriksaan

```bash
vendor/bin/phpunit
composer validate --strict --no-check-publish
composer check-platform-reqs --lock
composer audit --locked
```

Workflow CI menjalankan pemeriksaan Composer, audit dependency, dan test suite pada PHP 8.3.

## Status deploy

Perbaikan kesiapan dasar dan audit lokal sudah dilakukan, tetapi project **belum dinyatakan siap untuk production**. Sebelum rilis, konfigurasi hosting dan HTTPS harus ditetapkan, CI harus lulus, backup database serta file harus diuji pemulihannya, dan aplikasi harus berhasil diuji di staging.

Lihat [audit kesiapan deploy](docs/audit-kesiapan-deploy.md) untuk status dan daftar yang tersisa, serta [prosedur deploy](docs/prosedur-deploy.md) untuk langkah rilis.

## Lisensi

MIT
