# PERMINTAAN PEMERIKSAAN – PENDAFTARAN ONLINE LABORATORIUM

Aplikasi web untuk permintaan pemeriksaan laboratorium air dengan sistem admin dan user yang terpisah.

## 🚀 Fitur Utama

### 👤 Fitur User
- Formulir permintaan pemeriksaan lengkap
- Upload file KTP (PDF/JPG/PNG, max 10MB)
- Pilihan jenis sampel dan parameter pemeriksaan
- Email konfirmasi otomatis
- Validasi form real-time

### 🔐 Fitur Admin
- Login sistem dengan session management
- Dashboard dengan statistik
- Manajemen data permintaan
- Filter dan pencarian data
- Ubah status permintaan
- Download file KTP
- Hapus data permintaan

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP Native (tanpa framework)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Icons**: Font Awesome 6
- **File Upload**: PHP $_FILES
- **Email**: PHP mail() function
- **Security**: Password hashing, SQL prepared statements

## 📋 Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache/Nginx web server
- Extension PHP: mysqli, fileinfo

## 🔧 Instalasi

### 1. Clone atau Download Project
```bash
git clone [repository-url]
# atau download dan extract file ZIP
```

### 2. Setup Database
1. Buat database MySQL dengan nama `permintaan_lab`
2. Import file `database.sql`:
```sql
mysql -u root -p permintaan_lab < database.sql
```

### 3. Konfigurasi Database
Edit file `config/conn.php` sesuai dengan konfigurasi database Anda:
```php
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'permintaan_lab';
```

### 4. Set Permissions
Pastikan folder `uploads/` memiliki permission write:
```bash
chmod 755 uploads/
```

### 5. Akses Aplikasi
- **User Form**: `http://localhost/[folder-name]/index.php`
- **Admin Login**: `http://localhost/[folder-name]/login.php`

## 👨‍💼 Login Admin Default

- **Username**: `admin`
- **Password**: `admin123`

> ⚠️ **Penting**: Ubah password default setelah instalasi pertama!

## 📁 Struktur Folder

```
/
├── index.php              # Form pendaftaran user
├── submit.php             # Proses form submission
├── login.php              # Login admin
├── dashboard.php          # Dashboard admin
├── detail.php             # Detail permintaan
├── logout.php             # Logout admin
├── database.sql           # Struktur database
├── README.md              # Dokumentasi
├── config/
│   └── conn.php          # Konfigurasi database
├── css/
│   └── style.css         # Custom CSS
├── js/
│   └── script.js         # Custom JavaScript
└── uploads/              # Folder upload KTP
    ├── .htaccess         # Security settings
    └── index.php         # Prevent directory access
```

## 🗃️ Struktur Database

### Tabel: `permintaan_lab`
- `id` - Primary key
- `email` - Email pemohon
- `tanggal` - Tanggal pemeriksaan
- `nama_pelanggan` - Nama pelanggan
- `alamat` - Alamat pelanggan
- `penanggungjawab` - Nama penanggung jawab
- `no_hp` - Nomor HP
- `file_ktp` - Nama file KTP
- `alamat_sampling` - Alamat tempat sampling
- `jenis_sampel` - Jenis sampel
- `jenis_sampel_lainnya` - Jenis sampel lainnya
- `parameter_fisik` - Parameter fisik
- `parameter_mikro` - Parameter mikrobiologi
- `parameter_kimia` - Parameter kimia
- `catatan` - Catatan/konsultasi
- `status` - Status (Pending/Diterima/Ditolak)
- `created_at` - Tanggal dibuat
- `updated_at` - Tanggal diupdate

### Tabel: `admin_user`
- `id` - Primary key
- `username` - Username admin
- `password` - Password (hashed)
- `created_at` - Tanggal dibuat

## 🔒 Keamanan

- Password admin di-hash menggunakan `password_hash()`
- SQL injection protection dengan prepared statements
- File upload validation (type & size)
- Session management untuk admin
- .htaccess protection untuk folder uploads
- Input sanitization dan validation

## 📧 Konfigurasi Email

Untuk mengaktifkan email konfirmasi, pastikan:
1. PHP mail() function aktif di server
2. SMTP server dikonfigurasi dengan benar
3. Edit fungsi `send_confirmation_email()` di `submit.php` jika perlu

## 🎨 Kustomisasi

### Mengubah Tema Warna
Edit file `css/style.css` pada bagian:
```css
.bg-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}
```

### Menambah Parameter Pemeriksaan
1. Edit form di `index.php`
2. Update validasi di `js/script.js`
3. Sesuaikan proses di `submit.php`

## 🐛 Troubleshooting

### File Upload Error
- Periksa permission folder `uploads/`
- Cek `upload_max_filesize` di php.ini
- Pastikan `post_max_size` cukup besar

### Database Connection Error
- Periksa konfigurasi di `config/conn.php`
- Pastikan MySQL service berjalan
- Cek username/password database

### Email Tidak Terkirim
- Periksa konfigurasi SMTP server
- Cek fungsi mail() di PHP
- Lihat error log server

## 🧪 Testing & Development

### File Testing Tersedia:
- `test_connection.php` - Test koneksi database dan konfigurasi sistem
- `add_sample_data.php` - Menambahkan data sample untuk testing
- `cleanup.php` - Membersihkan data testing dan persiapan production

### Cara Testing:
1. Jalankan `test_connection.php` untuk memastikan semua konfigurasi OK
2. Gunakan `add_sample_data.php` untuk menambah data testing
3. Test semua fitur aplikasi
4. Gunakan `cleanup.php` untuk membersihkan sebelum production

## 🚀 Quick Start

### Instalasi Cepat:
```bash
# 1. Extract file ke web server
# 2. Import database.sql ke MySQL
# 3. Edit config/conn.php sesuai database Anda
# 4. Akses test_connection.php untuk validasi
# 5. Login admin dengan admin/admin123
```

### File Structure Lengkap:
```
/
├── index.php              # Form pendaftaran user
├── submit.php             # Proses form submission
├── login.php              # Login admin
├── dashboard.php          # Dashboard admin
├── detail.php             # Detail permintaan
├── logout.php             # Logout admin
├── statistics.php         # Statistik & grafik
├── export_excel.php       # Export data ke Excel
├── reset_password.php     # Reset password admin
├── test_connection.php    # Testing koneksi (hapus di production)
├── add_sample_data.php    # Add data sample (hapus di production)
├── cleanup.php            # Cleanup system (hapus di production)
├── database.sql           # Struktur database
├── README.md              # Dokumentasi
├── INSTALLATION_GUIDE.md  # Panduan instalasi lengkap
├── config/
│   ├── conn.php          # Konfigurasi database
│   └── email.php         # Konfigurasi email
├── css/
│   └── style.css         # Custom CSS
├── js/
│   └── script.js         # Custom JavaScript
└── uploads/              # Folder upload KTP
    ├── .htaccess         # Security settings
    └── index.php         # Prevent directory access
```

## 📊 Fitur Lengkap

### ✅ User Features:
- [x] Form pendaftaran responsif dengan Bootstrap 5
- [x] Validasi form real-time dengan JavaScript
- [x] Upload file KTP (PDF/JPG/PNG, max 10MB)
- [x] Email konfirmasi otomatis dengan template HTML
- [x] Date picker untuk tanggal pemeriksaan
- [x] Dynamic form (jenis sampel "lainnya")
- [x] Parameter pemeriksaan dengan checkbox
- [x] Mobile-friendly design

### ✅ Admin Features:
- [x] Login sistem dengan session management
- [x] Dashboard dengan statistik real-time
- [x] Tabel data dengan pagination
- [x] Filter dan pencarian advanced
- [x] Export data ke Excel/CSV
- [x] Grafik statistik dengan Chart.js
- [x] Manajemen status permintaan
- [x] Download file KTP
- [x] Reset password admin
- [x] Email notifikasi perubahan status

### ✅ Security Features:
- [x] Password hashing dengan PHP password_hash()
- [x] SQL injection protection dengan prepared statements
- [x] File upload validation (type, size, extension)
- [x] Session management untuk admin
- [x] .htaccess protection untuk folder uploads
- [x] Input sanitization dan validation
- [x] CSRF protection pada form

### ✅ Technical Features:
- [x] Responsive design dengan Bootstrap 5
- [x] Modern JavaScript (ES6+)
- [x] Chart.js untuk visualisasi data
- [x] Font Awesome icons
- [x] Custom CSS dengan gradient dan animations
- [x] Email templates dengan HTML
- [x] Database dengan foreign key constraints
- [x] Error handling dan logging

## 📝 Changelog

### Version 1.0.0 (Latest)
- ✅ Complete application with all requested features
- ✅ User registration form with file upload
- ✅ Admin dashboard with statistics
- ✅ Login/logout system with session management
- ✅ Email confirmation system
- ✅ Filter and search functionality
- ✅ Export to Excel feature
- ✅ Statistics with charts and graphs
- ✅ Password reset functionality
- ✅ Comprehensive testing tools
- ✅ Security implementations
- ✅ Mobile responsive design
- ✅ Complete documentation

## 🤝 Kontribusi

Untuk berkontribusi pada project ini:
1. Fork repository
2. Buat branch feature (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 Lisensi

Project ini menggunakan lisensi MIT. Lihat file `LICENSE` untuk detail.

## 📞 Support

Jika ada pertanyaan atau masalah, silakan buat issue di repository ini.

---

**Dibuat dengan ❤️ untuk Laboratorium Pemeriksaan Air**
