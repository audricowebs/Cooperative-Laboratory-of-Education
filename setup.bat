@echo off
setlocal
title Setup CoLab-Edu
cd /d "%~dp0"

echo ==========================================
echo   SETUP COLAB-EDU (Tahap 1)
echo ==========================================
echo.

where php >nul 2>nul
if errorlevel 1 (
  echo [ERROR] PHP tidak ditemukan. Install Laragon atau tambahkan PHP 8.3+ ke PATH.
  pause
  exit /b 1
)

where composer >nul 2>nul
if errorlevel 1 (
  echo [ERROR] Composer tidak ditemukan. Install Composer atau pakai terminal Laragon.
  pause
  exit /b 1
)

echo [1/5] composer install ...
call composer install --no-interaction
if errorlevel 1 (
  echo [ERROR] composer install gagal. Cek koneksi internet.
  pause
  exit /b 1
)

echo.
echo [2/5] Menyiapkan file .env ...
if not exist ".env" (
  copy ".env.example" ".env" >nul
  echo .env dibuat dari .env.example
) else (
  echo .env sudah ada, tidak ditimpa
)

echo.
echo [3/5] Membuat APP_KEY ...
call php artisan key:generate --force
if errorlevel 1 (
  echo [ERROR] key:generate gagal.
  pause
  exit /b 1
)

echo.
echo [4/5] Migrasi database + isi data contoh ...
echo Pastikan MySQL di Laragon sudah menyala dan DB_PORT di .env sudah benar.
echo Jika ditanya "create database?" jawab yes.
call php artisan migrate --seed --force
if errorlevel 1 (
  echo [ERROR] migrate gagal. Cek DB_PORT / DB_PASSWORD di file .env lalu jalankan setup.bat lagi.
  pause
  exit /b 1
)

echo.
echo Membuat link storage (supaya berkas upload bisa dibuka) ...
call php artisan storage:link

echo [5/5] Selesai! Menjalankan server di http://127.0.0.1:8000
echo Login contoh: guru1 / password   atau   murid1 / password
echo Tekan CTRL+C untuk menghentikan server.
echo.
call php artisan serve
pause
