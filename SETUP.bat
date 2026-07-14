@echo off
title HijabRN Setup - Pemrograman Web Lanjut
color 0A

echo.
echo  ======================================================
echo    HijabRN Mini E-Commerce - Setup Otomatis
echo    Laravel 10 + React Vite (All-In-One)
echo  ======================================================
echo.

where composer >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Composer tidak ditemukan!
    echo         Pastikan XAMPP sudah ON dan PHP ada di PATH
    echo         Atau jalankan lewat XAMPP Shell
    pause & exit /b 1
)
where php >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP tidak ditemukan!
    pause & exit /b 1
)

echo [1/8] Membuat proyek Laravel 10 baru (nama: hijabrn)...
echo       Proses ini butuh beberapa menit, mohon tunggu...
echo.
composer create-project laravel/laravel:^10 hijabrn --quiet
if %errorlevel% neq 0 (
    echo [ERROR] Gagal membuat proyek Laravel. Cek koneksi internet.
    pause & exit /b 1
)

echo.
echo [2/8] Menyalin file HijabRN ke proyek Laravel...
xcopy /E /Y /Q "hijabrn-files\app"      "hijabrn\app\"
xcopy /E /Y /Q "hijabrn-files\bootstrap" "hijabrn\bootstrap\"
xcopy /E /Y /Q "hijabrn-files\database"  "hijabrn\database\"
xcopy /E /Y /Q "hijabrn-files\resources" "hijabrn\resources\"
xcopy /E /Y /Q "hijabrn-files\routes"    "hijabrn\routes\"
xcopy /E /Y /Q "hijabrn-files\config"    "hijabrn\config\"
copy /Y "hijabrn-files\.env" "hijabrn\.env"

echo.
echo [3/8] Menyalin folder React frontend...
xcopy /E /Y /Q "frontend" "hijabrn\frontend\"

echo.
echo [4/8] Masuk ke folder hijabrn dan generate app key...
cd hijabrn
php artisan key:generate --quiet

echo.
echo [5/8] Install Laravel Sanctum...
composer require laravel/sanctum --quiet
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider" --quiet

echo.
echo  ======================================================
echo    LANGKAH MANUAL - Buat database dulu!
echo  ======================================================
echo.
echo    Buka phpMyAdmin atau HeidiSQL, buat database:
echo.
echo    Nama database : hijabrn
echo    (atau cek file .env -> DB_DATABASE)
echo.
echo    Lalu tekan Enter untuk lanjut...
echo  ======================================================
echo.
pause

echo.
echo [6/8] Menjalankan migration...
php artisan migrate --force
if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Migration gagal! Pastikan:
    echo   - MySQL XAMPP sudah ON
    echo   - Database 'hijabrn' sudah dibuat di phpMyAdmin
    echo   - Cek .env: DB_DATABASE=hijabrn, DB_USERNAME=root, DB_PASSWORD=
    pause & exit /b 1
)

echo.
echo [7/8] Menjalankan seeder (data produk + akun demo)...
php artisan db:seed --force

echo.
echo [8/8] Membuat symlink storage untuk foto produk...
php artisan storage:link

echo.
echo  ======================================================
echo    SETUP SELESAI!
echo  ======================================================
echo.
echo    Backend Laravel siap di: http://localhost:8000
echo.
echo    Sekarang buka terminal BARU, lalu jalankan React:
echo      cd hijabrn\frontend
echo      npm install
echo      npm run dev
echo.
echo    Buka browser: http://localhost:5173
echo.
echo  -- Akun Login --
echo    Admin : icharosyita@gmail.com / password123
echo    User  : ifana@gmail.com       / password123
echo  ======================================================
echo.
echo  Menjalankan php artisan serve...
echo  (tekan Ctrl+C untuk stop)
echo.
php artisan serve
