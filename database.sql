-- Database: permintaan_lab
-- Struktur tabel untuk aplikasi Permintaan Pemeriksaan Pendaftaran Online Laboratorium

CREATE DATABASE IF NOT EXISTS permintaan_lab;
USE permintaan_lab;

-- Tabel untuk menyimpan data permintaan pemeriksaan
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

-- Tabel untuk admin user
CREATE TABLE admin_user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (username: admin, password: admin123)
-- Password di-hash menggunakan PHP password_hash()
INSERT INTO admin_user (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Indexes untuk optimasi query
CREATE INDEX idx_email ON permintaan_lab(email);
CREATE INDEX idx_tanggal ON permintaan_lab(tanggal);
CREATE INDEX idx_status ON permintaan_lab(status);
CREATE INDEX idx_created_at ON permintaan_lab(created_at);
