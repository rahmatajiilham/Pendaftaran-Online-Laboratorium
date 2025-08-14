# 🧪 PANDUAN INSTALASI LENGKAP
## PERMINTAAN PEMERIKSAAN – PENDAFTARAN ONLINE LABORATORIUM

### 📋 PERSYARATAN SISTEM

**Server Requirements:**
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi  
- Apache/Nginx Web Server
- Extension PHP yang diperlukan:
  - mysqli
  - fileinfo
  - gd (opsional untuk manipulasi gambar)

**Browser Support:**
- Chrome 70+
- Firefox 65+
- Safari 12+
- Edge 79+

### 🚀 LANGKAH INSTALASI

#### 1. Persiapan File
```bash
# Download atau clone project
git clone [repository-url]
# atau extract file ZIP ke folder web server
```

#### 2. Setup Database
```sql
-- Buat database baru
CREATE DATABASE permintaan_lab;

-- Import struktur database
mysql -u root -p permintaan_lab < database.sql

-- Atau jalankan query manual:
USE permintaan_lab;

-- Tabel permintaan_lab
CREATE TABLE permintaan_lab (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    tanggal DATE NOT NULL,
    nama_pelanggan VARCHAR(255) NOT NULL,
    alamat TEXT NOT NULL,
    penanggungjawab VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    file_ktp VARCHAR(255) NOT NULL,
    alamat_sampling TEXT NOT NULL,
    jenis_sampel VARCHAR(100) NOT NULL,
    jenis_sampel_lainnya VARCHAR(255) NULL,
    parameter_fisik TEXT NULL,
    parameter_mikro TEXT NULL,
    parameter_kimia TEXT NULL,
    catatan TEXT NULL,
    status ENUM('Pending', 'Diterima', 'Ditolak') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel admin_user
CREATE TABLE admin_user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert admin default
INSERT INTO admin_user (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
```

#### 3. Konfigurasi Database
Edit file `config/conn.php`:
```php
$db_host = 'localhost';        // Host database
$db_username = 'root';         // Username database
$db_password = '';             // Password database  
$db_name = 'permintaan_lab';   // Nama database
```

#### 4. Set Permissions
```bash
# Set permission untuk folder uploads
chmod 755 uploads/
chmod 644 uploads/.htaccess
chmod 644 uploads/index.php

# Pastikan web server dapat menulis ke folder uploads
chown -R www-data:www-data uploads/  # Ubuntu/Debian
# atau
chown -R apache:apache uploads/      # CentOS/RHEL
```

#### 5. Konfigurasi Email (Opsional)
Edit file `config/email.php`:
```php
$email_config = [
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_username' => 'your-email@gmail.com',
    'smtp_password' => 'your-app-password',
    'from_email' => 'noreply@laboratorium.com',
    'from_name' => 'Laboratorium Pemeriksaan Air',
    'use_smtp' => false // Set true untuk SMTP
];
```

### 🔐 LOGIN ADMIN DEFAULT

**Username:** `admin`  
**Password:** `admin123`

> ⚠️ **PENTING:** Segera ubah password default setelah login pertama!

### 🌐 AKSES APLIKASI

- **Form User:** `http://localhost/[folder-name]/index.php`
- **Login Admin:** `http://localhost/[folder-name]/login.php`
- **Dashboard Admin:** `http://localhost/[folder-name]/dashboard.php`
- **Statistik:** `http://localhost/[folder-name]/statistics.php`

### 🧪 TESTING APLIKASI

#### Test User Form:
1. Buka `index.php`
2. Isi semua field yang required
3. Upload file KTP (PDF/JPG/PNG, max 10MB)
4. Pilih minimal 1 parameter pemeriksaan
5. Submit form
6. Cek email konfirmasi

#### Test Admin Panel:
1. Login dengan admin/admin123
2. Lihat data di dashboard
3. Test filter dan pencarian
4. Test ubah status
5. Test export Excel
6. Test statistik dengan chart
7. Test reset password

### 🔧 TROUBLESHOOTING

#### File Upload Error
```bash
# Cek php.ini settings
upload_max_filesize = 10M
post_max_size = 12M
max_execution_time = 300
```

#### Database Connection Error
- Periksa kredensial database di `config/conn.php`
- Pastikan MySQL service berjalan
- Cek firewall dan port 3306

#### Email Tidak Terkirim
- Cek konfigurasi SMTP di `config/email.php`
- Pastikan fungsi mail() aktif di PHP
- Untuk Gmail, gunakan App Password

#### Permission Error
```bash
# Fix permission issues
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod 755 uploads/
```

### 📊 FITUR YANG TERSEDIA

#### ✅ Fitur User:
- [x] Form pendaftaran lengkap
- [x] Upload file KTP dengan validasi
- [x] Email konfirmasi otomatis
- [x] Validasi form real-time
- [x] Responsive design

#### ✅ Fitur Admin:
- [x] Login sistem dengan session
- [x] Dashboard dengan statistik
- [x] Manajemen data permintaan
- [x] Filter dan pencarian
- [x] Export ke Excel
- [x] Grafik statistik
- [x] Reset password
- [x] Email notifikasi status

#### ✅ Fitur Keamanan:
- [x] Password hashing
- [x] SQL injection protection
- [x] File upload validation
- [x] Session management
- [x] .htaccess protection

### 🎨 KUSTOMISASI

#### Mengubah Logo/Branding:
Edit file `index.php`, `dashboard.php`, dll:
```html
<h1>NAMA LABORATORIUM ANDA</h1>
```

#### Mengubah Warna Tema:
Edit file `css/style.css`:
```css
.bg-primary {
    background: linear-gradient(135deg, #your-color1, #your-color2) !important;
}
```

#### Menambah Parameter Pemeriksaan:
1. Edit form di `index.php`
2. Update validasi di `js/script.js`
3. Sesuaikan proses di `submit.php`

### 📞 SUPPORT

Jika mengalami masalah:
1. Cek error log server
2. Periksa console browser untuk JavaScript error
3. Pastikan semua file ter-upload dengan benar
4. Cek permission folder dan file

### 🔄 UPDATE APLIKASI

Untuk update aplikasi:
1. Backup database dan file
2. Replace file aplikasi (kecuali config/)
3. Jalankan script update database jika ada
4. Clear browser cache

---

**Selamat menggunakan aplikasi Permintaan Pemeriksaan Laboratorium! 🧪**
