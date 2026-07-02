@echo off
title DesignFlow Server
echo ===================================================
echo       Memulai Server DesignFlow...
echo ===================================================
echo.

:: Menambahkan PHP dan Node.js Laragon ke PATH sementara
set PATH=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;C:\laragon\bin\nodejs\node-v22;%PATH%

echo [1/2] Mengecek PHP...
php -v >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] PHP tidak ditemukan di C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64
    pause
    exit /b
)
echo PHP OK.
echo.

echo [2/2] Menjalankan Server Laravel...
echo Server dapat diakses dari HP dengan IP Lokal kamu pada port 8000.
echo Tekan Ctrl+C untuk menghentikan server.
echo.

php artisan serve --host=0.0.0.0 --port=8000

pause
