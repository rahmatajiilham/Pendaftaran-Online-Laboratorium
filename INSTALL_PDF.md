# 📄 Instalasi Export PDF

## 🚀 Cara Install mPDF Library

### Metode 1: Menggunakan Composer (Recommended)

1. **Install Composer** (jika belum ada):
   ```bash
   # Download composer
   curl -sS https://getcomposer.org/installer | php
   
   # Atau download dari https://getcomposer.org/
   ```

2. **Install mPDF**:
   ```bash
   # Di folder root aplikasi
   composer install
   
   # Atau install manual
   composer require mpdf/mpdf
   ```

3. **Verifikasi Instalasi**:
   - Folder `vendor/` akan terbuat
   - File `vendor/autoload.php` akan ada
   - Export PDF akan otomatis menggunakan mPDF

### Metode 2: Manual Download (Alternative)

1. **Download mPDF**:
   - Kunjungi: https://github.com/mpdf/mpdf/releases
   - Download versi terbaru
   - Extract ke folder `vendor/mpdf/`

2. **Setup Manual**:
   ```php
   // Tambahkan di export_pdf.php
   require_once 'vendor/mpdf/mpdf.php';
   ```

## 🎯 Fitur Export PDF

### ✅ Yang Sudah Tersedia:
- **📊 Export langsung** dari dropdown dashboard
- **🔍 Filter data** berdasarkan tanggal dan status  
- **📋 Layout profesional** dengan header dan footer
- **📈 Ringkasan statistik** di awal dokumen
- **🎨 Styling yang rapi** dengan warna status
- **📱 Responsive table** yang mudah dibaca

### 🔧 Format Output:
- **📄 Format**: PDF A4 Landscape
- **📝 Konten**: 
  - Header laboratorium
  - Informasi filter dan admin
  - Ringkasan statistik
  - Tabel data lengkap
  - Footer dengan timestamp

### 🎨 Styling Features:
- **🟡 Status Pending**: Background kuning
- **🟢 Status Diterima**: Background hijau  
- **🔴 Status Ditolak**: Background merah
- **📊 Tabel bergaris**: Mudah dibaca
- **🎯 Header berwarna**: Professional look

## 🔄 Fallback Mode

Jika mPDF tidak terinstall:
- **📄 HTML Preview**: Tampil sebagai HTML print-friendly
- **🖨️ Print Button**: Tombol print otomatis
- **⚠️ Warning**: Notifikasi untuk install mPDF
- **📋 Full Content**: Semua data tetap tersedia

## 🛠️ Troubleshooting

### Error: "Class 'Mpdf\Mpdf' not found"
```bash
# Pastikan composer install berhasil
composer install --no-dev

# Atau install ulang
composer require mpdf/mpdf
```

### Error: "Memory limit exceeded"
```php
// Tambahkan di php.ini atau .htaccess
memory_limit = 256M
max_execution_time = 300
```

### Error: "Permission denied"
```bash
# Set permission folder
chmod 755 vendor/
chmod -R 644 vendor/mpdf/
```

## 📋 Testing

1. **Login sebagai admin**
2. **Buka dashboard**
3. **Klik dropdown "Export"**
4. **Pilih "Export ke PDF"**
5. **File PDF akan otomatis download**

## 🎉 Selesai!

Export PDF siap digunakan dengan fitur lengkap dan professional layout!
