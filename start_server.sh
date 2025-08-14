#!/bin/bash

echo "========================================"
echo "   LABORATORIUM PEMERIKSAAN AIR"
echo "   Development Server Starter"
echo "========================================"
echo

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "ERROR: PHP tidak ditemukan!"
    echo "Pastikan PHP sudah terinstall dan ada di PATH"
    echo
    echo "Install PHP:"
    echo "Ubuntu/Debian: sudo apt install php"
    echo "CentOS/RHEL: sudo yum install php"
    echo "macOS: brew install php"
    echo
    exit 1
fi

echo "PHP ditemukan!"
php --version
echo

# Get current directory
CURRENT_DIR=$(pwd)
echo "Direktori aplikasi: $CURRENT_DIR"
echo

# Check if database.sql exists
if [ ! -f "database.sql" ]; then
    echo "WARNING: File database.sql tidak ditemukan!"
    echo "Pastikan Anda sudah setup database MySQL"
    echo
fi

# Check if config/conn.php exists
if [ ! -f "config/conn.php" ]; then
    echo "ERROR: File config/conn.php tidak ditemukan!"
    echo "Pastikan konfigurasi database sudah dibuat"
    exit 1
fi

echo "Konfigurasi database ditemukan!"
echo

# Create uploads directory if not exists
if [ ! -d "uploads" ]; then
    echo "Membuat direktori uploads..."
    mkdir -p uploads
    chmod 755 uploads
fi

# Check if uploads/.htaccess exists
if [ ! -f "uploads/.htaccess" ]; then
    echo "WARNING: File uploads/.htaccess tidak ditemukan!"
    echo "Upload security mungkin tidak optimal"
fi

echo
echo "========================================"
echo "   PILIHAN SERVER"
echo "========================================"
echo
echo "1. PHP Built-in Server (Port 8000)"
echo "2. PHP Built-in Server (Port 3000)"
echo "3. PHP Built-in Server (Port Custom)"
echo "4. Test Connection Only"
echo "5. Exit"
echo

read -p "Pilih opsi (1-5): " choice

case $choice in
    1)
        PORT=8000
        start_php_server
        ;;
    2)
        PORT=3000
        start_php_server
        ;;
    3)
        read -p "Masukkan port (contoh: 8080): " PORT
        start_php_server
        ;;
    4)
        test_connection
        ;;
    5)
        echo "Goodbye!"
        exit 0
        ;;
    *)
        echo "Pilihan tidak valid!"
        exit 1
        ;;
esac

start_php_server() {
    echo
    echo "========================================"
    echo "   STARTING PHP DEVELOPMENT SERVER"
    echo "========================================"
    echo
    echo "Server akan berjalan di: http://localhost:$PORT"
    echo
    echo "CTRL+C untuk menghentikan server"
    echo
    echo "URL Akses:"
    echo "- Form User: http://localhost:$PORT/index.php"
    echo "- Admin Login: http://localhost:$PORT/login.php"
    echo "- Dashboard: http://localhost:$PORT/dashboard.php"

    echo "- App Info: http://localhost:$PORT/app_info.php"
    echo "- Test Connection: http://localhost:$PORT/test_connection.php"
    echo
    echo "========================================"
    echo

    # Start PHP server
    php -S localhost:$PORT
}

test_connection() {
    echo
    echo "========================================"
    echo "   TESTING CONNECTION"
    echo "========================================"
    echo

    # Start temporary server for testing
    echo "Starting temporary server untuk testing..."
    php -S localhost:8001 &
    SERVER_PID=$!

    # Wait a moment for server to start
    sleep 2

    # Try to access test_connection.php
    echo "Testing connection..."
    if curl -s http://localhost:8001/test_connection.php > /dev/null 2>&1; then
        echo
        echo "SUCCESS: Server dapat diakses!"
        echo "Buka browser dan akses: http://localhost:8001/test_connection.php"
        echo
        
        # Try to open browser
        if command -v xdg-open &> /dev/null; then
            read -p "Tekan ENTER untuk membuka browser..."
            xdg-open http://localhost:8001/test_connection.php
        elif command -v open &> /dev/null; then
            read -p "Tekan ENTER untuk membuka browser..."
            open http://localhost:8001/test_connection.php
        else
            echo "Silakan buka browser manual dan akses URL di atas"
            read -p "Tekan ENTER untuk melanjutkan..."
        fi
    else
        echo
        echo "INFO: Curl tidak tersedia atau server belum siap"
        echo "Silakan test manual dengan akses: http://localhost:8001/test_connection.php"
        echo
        read -p "Tekan ENTER untuk melanjutkan..."
    fi

    # Kill the temporary server
    kill $SERVER_PID 2>/dev/null
}

echo
echo "========================================"
echo "   SERVER STOPPED"
echo "========================================"
echo
