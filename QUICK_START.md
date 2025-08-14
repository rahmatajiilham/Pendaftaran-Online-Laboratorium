# 🚀 QUICK START GUIDE
## Laboratorium Pemeriksaan Air - Web Application

### ⚡ CARA TERCEPAT MENJALANKAN APLIKASI

#### 1. **Windows (Recommended)**
```bash
# Double-click file ini:
start_server.bat

# Atau via Command Prompt:
cd "c:\xampp\htdocs\PERMINTAAN PEMERIKSAAN PENDAFTARAN ONLINE LABORATORIUM"
start_server.bat
```

#### 2. **Linux/Mac**
```bash
# Beri permission dan jalankan:
chmod +x start_server.sh
./start_server.sh

# Atau langsung:
php -S localhost:8000
```

#### 3. **Via NPM (Optional)**
```bash
# Install dependencies (optional):
npm install

# Start server:
npm start
# atau
npm run dev
```

### 🌐 **SERVER BERHASIL BERJALAN!**

**Output yang akan muncul:**
```
PHP 8.0.30 Development Server (http://localhost:8000) started
```

### 📱 **URL AKSES APLIKASI**

#### **User Area:**
- **Form Pendaftaran:** `http://localhost:8000/index.php`
- **App Info:** `http://localhost:8000/app_info.php`

#### **Admin Area:**
- **Login Admin:** `http://localhost:8000/login.php`
- **Dashboard Classic:** `http://localhost:8000/dashboard.php`

- **Statistik:** `http://localhost:8000/statistics.php`
- **Reset Password:** `http://localhost:8000/reset_password.php`

#### **Testing Tools:**
- **Test Connection:** `http://localhost:8000/test_connection.php`
- **Add Sample Data:** `http://localhost:8000/add_sample_data.php`
- **Cleanup System:** `http://localhost:8000/cleanup.php`

### 🔐 **LOGIN ADMIN DEFAULT**
```
Username: admin
Password: admin123
```

### 🧪 **TESTING FLOW**

#### **1. Setup Database (Pertama Kali)**
1. Buka `http://localhost:8000/test_connection.php`
2. Jika ada error database, setup MySQL dan import `database.sql`
3. Edit `config/conn.php` sesuai konfigurasi database Anda

#### **2. Test User Form**
1. Buka `http://localhost:8000/index.php`
2. Isi form lengkap
3. Upload file KTP (PDF/JPG/PNG)
4. Submit dan lihat notifikasi

#### **3. Test Admin Panel**
1. Buka `http://localhost:8000/login.php`
2. Login dengan admin/admin123
3. Lihat dashboard dan statistik
4. Test semua fitur

#### **4. Test React Features**
1. Buka `http://localhost:8000/test_react.html`
2. Test notification system dengan tombol demo
3. Lihat logout menu dengan real-time clock

### 🔧 **TROUBLESHOOTING**

#### **Error: "Database connection failed"**
```bash
# 1. Pastikan MySQL berjalan
# 2. Edit config/conn.php:
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'permintaan_lab';

# 3. Import database:
mysql -u root -p permintaan_lab < database.sql
```

#### **Error: "Port already in use"**
```bash
# Gunakan port lain:
php -S localhost:3000
# atau
php -S localhost:8080
```

#### **Error: "Permission denied" (Linux/Mac)**
```bash
# Set permission:
chmod 755 uploads/
chmod +x start_server.sh
```

### 🎯 **FITUR YANG BISA DITEST**

#### **✅ User Features:**
- [x] Form pendaftaran responsif
- [x] Upload file dengan validasi
- [x] Email konfirmasi (jika email dikonfigurasi)
- [x] Validasi real-time
- [x] Date picker

#### **✅ Admin Features:**
- [x] Login sistem
- [x] Dashboard dengan statistik
- [x] Filter dan pencarian
- [x] Export ke Excel
- [x] Grafik dengan Chart.js
- [x] Manajemen status
- [x] Reset password

#### **✅ React Features:**
- [x] Logout menu dengan dropdown
- [x] Real-time clock
- [x] Notification system
- [x] Interactive components

### 📊 **DEMO DATA**

Untuk testing yang lebih mudah:
1. Buka `http://localhost:8000/add_sample_data.php`
2. Klik "Tambahkan Sample Data"
3. Lihat hasilnya di dashboard

### 🚀 **PRODUCTION DEPLOYMENT**

#### **Sebelum Production:**
1. Ubah password admin default
2. Konfigurasi email SMTP
3. Set permission file yang benar
4. Hapus file testing dengan `cleanup.php`
5. Backup database secara berkala

#### **Deploy ke Hosting:**
1. Upload semua file ke web server
2. Import database.sql
3. Edit config/conn.php sesuai hosting
4. Set permission folder uploads/
5. Test semua fitur

### 📞 **SUPPORT**

Jika ada masalah:
1. Cek `test_connection.php` untuk diagnosis
2. Lihat error log PHP
3. Pastikan semua file ter-upload dengan benar
4. Cek permission folder dan file

---

## 🎉 **APLIKASI SIAP DIGUNAKAN!**

**Server berjalan di:** `http://localhost:8000`

**Selamat menggunakan aplikasi Laboratorium Pemeriksaan Air! 🧪**
