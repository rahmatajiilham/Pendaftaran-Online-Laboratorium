<?php
/**
 * Cleanup Script
 * Script untuk membersihkan data testing dan file sementara
 */

session_start();
require_once 'config/conn.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

echo "<h1>🧹 Cleanup System - Laboratorium</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .info { color: blue; background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .warning { color: orange; background: #fff3cd; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 5px; border: none; cursor: pointer; }
    .btn-danger { background: #dc3545; }
    .btn-warning { background: #ffc107; color: #212529; }
</style>";

if (isset($_POST['action'])) {
    $action = $_POST['action'];
    
    switch ($action) {
        case 'clear_data':
            // Clear all permintaan_lab data
            $result = $conn->query("DELETE FROM permintaan_lab");
            if ($result) {
                $conn->query("ALTER TABLE permintaan_lab AUTO_INCREMENT = 1");
                echo "<div class='success'>✅ Semua data permintaan berhasil dihapus</div>";
            } else {
                echo "<div class='error'>❌ Gagal menghapus data: " . $conn->error . "</div>";
            }
            break;
            
        case 'clear_uploads':
            // Clear upload files (except .htaccess and index.php)
            $upload_dir = 'uploads/';
            $files = glob($upload_dir . '*');
            $deleted_count = 0;
            
            foreach ($files as $file) {
                $filename = basename($file);
                if ($filename !== '.htaccess' && $filename !== 'index.php' && is_file($file)) {
                    if (unlink($file)) {
                        $deleted_count++;
                    }
                }
            }
            
            echo "<div class='success'>✅ $deleted_count file upload berhasil dihapus</div>";
            break;
            
        case 'reset_admin':
            // Reset admin password to default
            $default_password = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE admin_user SET password = ? WHERE username = 'admin'");
            $stmt->bind_param("s", $default_password);
            
            if ($stmt->execute()) {
                echo "<div class='success'>✅ Password admin berhasil direset ke 'admin123'</div>";
            } else {
                echo "<div class='error'>❌ Gagal reset password admin</div>";
            }
            $stmt->close();
            break;
            
        case 'delete_test_files':
            // Delete test files
            $test_files = ['test_connection.php', 'add_sample_data.php', 'cleanup.php'];
            $deleted_files = [];
            
            foreach ($test_files as $file) {
                if (file_exists($file)) {
                    if (unlink($file)) {
                        $deleted_files[] = $file;
                    }
                }
            }
            
            if (!empty($deleted_files)) {
                echo "<div class='success'>✅ File testing berhasil dihapus: " . implode(', ', $deleted_files) . "</div>";
                echo "<div class='info'>🔄 Halaman akan redirect ke dashboard dalam 3 detik...</div>";
                echo "<script>setTimeout(function(){ window.location.href = 'dashboard.php'; }, 3000);</script>";
            } else {
                echo "<div class='warning'>⚠️ Tidak ada file testing yang ditemukan</div>";
            }
            break;
    }
}

// Get current statistics
$data_count = $conn->query("SELECT COUNT(*) as count FROM permintaan_lab")->fetch_assoc()['count'];
$upload_files = glob('uploads/*');
$upload_count = 0;
foreach ($upload_files as $file) {
    $filename = basename($file);
    if ($filename !== '.htaccess' && $filename !== 'index.php' && is_file($file)) {
        $upload_count++;
    }
}

echo "<div class='info'>
    <h2>📊 Status Sistem Saat Ini</h2>
    <ul>
        <li>Jumlah data permintaan: <strong>$data_count</strong></li>
        <li>Jumlah file upload: <strong>$upload_count</strong></li>
        <li>Admin user: <strong>" . $_SESSION['admin_username'] . "</strong></li>
    </ul>
</div>";

echo "<div class='warning'>
    <h2>⚠️ Peringatan</h2>
    <p>Operasi cleanup akan menghapus data secara permanen dan tidak dapat dikembalikan!</p>
    <p>Pastikan Anda sudah backup data penting sebelum melakukan cleanup.</p>
</div>";

echo "<h2>🧹 Pilihan Cleanup</h2>";

echo "<form method='POST' style='display: inline;'>
    <input type='hidden' name='action' value='clear_data'>
    <button type='submit' class='btn btn-danger' onclick='return confirm(\"PERINGATAN: Ini akan menghapus SEMUA data permintaan secara permanen!\\n\\nApakah Anda yakin?\")'>
        🗑️ Hapus Semua Data Permintaan
    </button>
</form>";

echo "<form method='POST' style='display: inline;'>
    <input type='hidden' name='action' value='clear_uploads'>
    <button type='submit' class='btn btn-warning' onclick='return confirm(\"Ini akan menghapus semua file upload.\\n\\nLanjutkan?\")'>
        📁 Hapus File Upload
    </button>
</form>";

echo "<form method='POST' style='display: inline;'>
    <input type='hidden' name='action' value='reset_admin'>
    <button type='submit' class='btn btn-warning' onclick='return confirm(\"Ini akan mereset password admin ke default (admin123).\\n\\nLanjutkan?\")'>
        🔑 Reset Password Admin
    </button>
</form>";

echo "<form method='POST' style='display: inline;'>
    <input type='hidden' name='action' value='delete_test_files'>
    <button type='submit' class='btn btn-danger' onclick='return confirm(\"Ini akan menghapus semua file testing termasuk file ini sendiri.\\n\\nSetelah ini sistem siap untuk production.\\n\\nLanjutkan?\")'>
        🚀 Hapus File Testing & Siap Production
    </button>
</form>";

echo "<div class='info'>
    <h3>📋 Penjelasan Operasi:</h3>
    <ul>
        <li><strong>Hapus Semua Data Permintaan:</strong> Menghapus semua data dari tabel permintaan_lab</li>
        <li><strong>Hapus File Upload:</strong> Menghapus semua file yang diupload user (kecuali file sistem)</li>
        <li><strong>Reset Password Admin:</strong> Mengembalikan password admin ke default 'admin123'</li>
        <li><strong>Hapus File Testing:</strong> Menghapus file test_connection.php, add_sample_data.php, dan cleanup.php</li>
    </ul>
</div>";

echo "<div class='info'>
    <h3>🔗 Link Berguna:</h3>
    <a href='dashboard.php' class='btn'>Kembali ke Dashboard</a>
    <a href='statistics.php' class='btn'>Lihat Statistik</a>
    <a href='test_connection.php' class='btn'>Test Connection</a>
</div>";

echo "<div class='info'>
    <h3>✅ Checklist Sebelum Production:</h3>
    <ul>
        <li>☐ Backup database dan file penting</li>
        <li>☐ Test semua fitur aplikasi</li>
        <li>☐ Ubah password admin default</li>
        <li>☐ Konfigurasi email jika diperlukan</li>
        <li>☐ Set permission file dan folder dengan benar</li>
        <li>☐ Hapus file testing (test_connection.php, add_sample_data.php, cleanup.php)</li>
        <li>☐ Update konfigurasi database jika perlu</li>
        <li>☐ Test dari browser yang berbeda</li>
    </ul>
</div>";

$conn->close();
?>
