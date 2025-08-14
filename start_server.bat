@echo off
echo ========================================
echo   LABORATORIUM PEMERIKSAAN AIR
echo   Development Server Starter
echo ========================================
echo.

REM Check if PHP is installed
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP tidak ditemukan!
    echo Pastikan PHP sudah terinstall dan ada di PATH
    echo.
    echo Alternatif:
    echo 1. Install XAMPP dan gunakan Apache
    echo 2. Install PHP standalone
    echo.
    pause
    exit /b 1
)

echo PHP ditemukan!
php --version
echo.

REM Get current directory
set CURRENT_DIR=%cd%

echo Direktori aplikasi: %CURRENT_DIR%
echo.

REM Check if database.sql exists
if not exist "database.sql" (
    echo WARNING: File database.sql tidak ditemukan!
    echo Pastikan Anda sudah setup database MySQL
    echo.
)

REM Check if config/conn.php exists
if not exist "config\conn.php" (
    echo ERROR: File config/conn.php tidak ditemukan!
    echo Pastikan konfigurasi database sudah dibuat
    pause
    exit /b 1
)

echo Konfigurasi database ditemukan!
echo.

REM Create uploads directory if not exists
if not exist "uploads" (
    echo Membuat direktori uploads...
    mkdir uploads
)

REM Check if uploads/.htaccess exists
if not exist "uploads\.htaccess" (
    echo WARNING: File uploads/.htaccess tidak ditemukan!
    echo Upload security mungkin tidak optimal
)

echo.
echo ========================================
echo   PILIHAN SERVER
echo ========================================
echo.
echo 1. PHP Built-in Server (Port 8000)
echo 2. PHP Built-in Server (Port 3000)  
echo 3. PHP Built-in Server (Port Custom)
echo 4. Buka dengan XAMPP (localhost)
echo 5. Test Connection Only
echo 6. Exit
echo.

set /p choice="Pilih opsi (1-6): "

if "%choice%"=="1" (
    set PORT=8000
    goto :start_php_server
)

if "%choice%"=="2" (
    set PORT=3000
    goto :start_php_server
)

if "%choice%"=="3" (
    set /p PORT="Masukkan port (contoh: 8080): "
    goto :start_php_server
)

if "%choice%"=="4" (
    goto :open_xampp
)

if "%choice%"=="5" (
    goto :test_connection
)

if "%choice%"=="6" (
    echo Goodbye!
    exit /b 0
)

echo Pilihan tidak valid!
pause
exit /b 1

:start_php_server
echo.
echo ========================================
echo   STARTING PHP DEVELOPMENT SERVER
echo ========================================
echo.
echo Server akan berjalan di: http://localhost:%PORT%
echo.
echo CTRL+C untuk menghentikan server
echo.
echo URL Akses:
echo - Form User: http://localhost:%PORT%/index.php
echo - Admin Login: http://localhost:%PORT%/login.php  
echo - Dashboard: http://localhost:%PORT%/dashboard.php

echo - App Info: http://localhost:%PORT%/app_info.php
echo - Test Connection: http://localhost:%PORT%/test_connection.php
echo.
echo ========================================

REM Start PHP server
php -S localhost:%PORT%

goto :end

:open_xampp
echo.
echo ========================================
echo   XAMPP INSTRUCTIONS
echo ========================================
echo.
echo 1. Pastikan XAMPP sudah terinstall
echo 2. Start Apache dan MySQL dari XAMPP Control Panel
echo 3. Copy folder aplikasi ke C:\xampp\htdocs\
echo 4. Akses melalui browser:
echo.
echo URL XAMPP:
echo http://localhost/PERMINTAAN%%20PEMERIKSAAN%%20PENDAFTARAN%%20ONLINE%%20LABORATORIUM/
echo.
echo Atau jika folder sudah direname:
echo http://localhost/lab-pendaftaran/
echo.

REM Try to open XAMPP Control Panel
if exist "C:\xampp\xampp-control.exe" (
    echo Membuka XAMPP Control Panel...
    start "" "C:\xampp\xampp-control.exe"
) else (
    echo XAMPP Control Panel tidak ditemukan di lokasi default
    echo Silakan buka manual dari Start Menu
)

echo.
pause
goto :end

:test_connection
echo.
echo ========================================
echo   TESTING CONNECTION
echo ========================================
echo.

REM Start temporary server for testing
echo Starting temporary server untuk testing...
start /b php -S localhost:8001

REM Wait a moment for server to start
timeout /t 2 /nobreak >nul

REM Try to access test_connection.php
echo Testing connection...
curl -s http://localhost:8001/test_connection.php >nul 2>&1

if %errorlevel% equ 0 (
    echo.
    echo SUCCESS: Server dapat diakses!
    echo Buka browser dan akses: http://localhost:8001/test_connection.php
    echo.
    echo Tekan ENTER untuk membuka browser...
    pause >nul
    start http://localhost:8001/test_connection.php
) else (
    echo.
    echo INFO: Curl tidak tersedia, silakan test manual
    echo Akses: http://localhost:8001/test_connection.php
    echo.
    pause
)

REM Kill the temporary server
taskkill /f /im php.exe >nul 2>&1

goto :end

:end
echo.
echo ========================================
echo   SERVER STOPPED
echo ========================================
echo.
pause
