<?php
/**
 * Test Connection Script
 * Script untuk testing koneksi database dan konfigurasi sistem
 */

echo "<h1>🧪 Test Koneksi Sistem Laboratorium</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .info { color: blue; background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .warning { color: orange; background: #fff3cd; padding: 10px; border-radius: 5px; margin: 10px 0; }
</style>";

// Test 1: PHP Version
echo "<h2>1. PHP Version Check</h2>";
$php_version = phpversion();
if (version_compare($php_version, '7.4.0', '>=')) {
    echo "<div class='success'>✅ PHP Version: $php_version (OK)</div>";
} else {
    echo "<div class='error'>❌ PHP Version: $php_version (Minimum required: 7.4.0)</div>";
}

// Test 2: Required Extensions
echo "<h2>2. PHP Extensions Check</h2>";
$required_extensions = ['mysqli', 'fileinfo', 'json', 'session'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<div class='success'>✅ Extension $ext: Loaded</div>";
    } else {
        echo "<div class='error'>❌ Extension $ext: Not loaded</div>";
    }
}

// Test 3: Database Connection
echo "<h2>3. Database Connection Test</h2>";
try {
    require_once 'config/conn.php';
    echo "<div class='success'>✅ Database connection: Success</div>";
    
    // Test tables
    $tables = ['permintaan_lab', 'admin_user'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "<div class='success'>✅ Table $table: Exists</div>";
        } else {
            echo "<div class='error'>❌ Table $table: Not found</div>";
        }
    }
    
    // Test admin user
    $admin_check = $conn->query("SELECT COUNT(*) as count FROM admin_user");
    $admin_count = $admin_check->fetch_assoc()['count'];
    if ($admin_count > 0) {
        echo "<div class='success'>✅ Admin user: $admin_count user(s) found</div>";
    } else {
        echo "<div class='warning'>⚠️ Admin user: No admin users found</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Database connection failed: " . $e->getMessage() . "</div>";
}

// Test 4: File Permissions
echo "<h2>4. File Permissions Test</h2>";
$upload_dir = 'uploads/';
if (is_dir($upload_dir)) {
    if (is_writable($upload_dir)) {
        echo "<div class='success'>✅ Upload directory: Writable</div>";
    } else {
        echo "<div class='error'>❌ Upload directory: Not writable</div>";
    }
} else {
    echo "<div class='error'>❌ Upload directory: Not found</div>";
}

// Test 5: PHP Configuration
echo "<h2>5. PHP Configuration Check</h2>";
$upload_max = ini_get('upload_max_filesize');
$post_max = ini_get('post_max_size');
$memory_limit = ini_get('memory_limit');
$max_execution = ini_get('max_execution_time');

echo "<div class='info'>📋 upload_max_filesize: $upload_max</div>";
echo "<div class='info'>📋 post_max_size: $post_max</div>";
echo "<div class='info'>📋 memory_limit: $memory_limit</div>";
echo "<div class='info'>📋 max_execution_time: $max_execution seconds</div>";

// Convert to bytes for comparison
function return_bytes($val) {
    $val = trim($val);
    $last = strtolower($val[strlen($val)-1]);
    $val = (int)$val;
    switch($last) {
        case 'g': $val *= 1024;
        case 'm': $val *= 1024;
        case 'k': $val *= 1024;
    }
    return $val;
}

$upload_bytes = return_bytes($upload_max);
$target_bytes = 10 * 1024 * 1024; // 10MB

if ($upload_bytes >= $target_bytes) {
    echo "<div class='success'>✅ Upload size limit: OK for 10MB files</div>";
} else {
    echo "<div class='warning'>⚠️ Upload size limit: May be too small for 10MB files</div>";
}

// Test 6: Email Function
echo "<h2>6. Email Function Test</h2>";
if (function_exists('mail')) {
    echo "<div class='success'>✅ PHP mail() function: Available</div>";
} else {
    echo "<div class='warning'>⚠️ PHP mail() function: Not available</div>";
}

// Test 7: Session Test
echo "<h2>7. Session Test</h2>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<div class='success'>✅ PHP Sessions: Working</div>";
} else {
    echo "<div class='error'>❌ PHP Sessions: Not working</div>";
}

// Test 8: File Structure
echo "<h2>8. File Structure Check</h2>";
$required_files = [
    'index.php',
    'submit.php',
    'login.php',
    'dashboard.php',
    'detail.php',
    'logout.php',
    'statistics.php',
    'export_excel.php',
    'reset_password.php',
    'config/conn.php',
    'config/email.php',
    'css/style.css',
    'js/script.js',
    'database.sql'
];

foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "<div class='success'>✅ File $file: Exists</div>";
    } else {
        echo "<div class='error'>❌ File $file: Missing</div>";
    }
}

// Test 9: Sample Data Test
echo "<h2>9. Sample Data Test</h2>";
if (isset($conn)) {
    $sample_count = $conn->query("SELECT COUNT(*) as count FROM permintaan_lab")->fetch_assoc()['count'];
    echo "<div class='info'>📊 Total permintaan: $sample_count records</div>";
    
    if ($sample_count == 0) {
        echo "<div class='warning'>⚠️ No sample data found. You may want to add some test data.</div>";
    }
}

// Test 10: Security Check
echo "<h2>10. Security Check</h2>";
if (file_exists('uploads/.htaccess')) {
    echo "<div class='success'>✅ Upload security: .htaccess file exists</div>";
} else {
    echo "<div class='warning'>⚠️ Upload security: .htaccess file missing</div>";
}

if (file_exists('uploads/index.php')) {
    echo "<div class='success'>✅ Directory protection: index.php exists</div>";
} else {
    echo "<div class='warning'>⚠️ Directory protection: index.php missing</div>";
}

echo "<h2>🎯 Test Summary</h2>";
echo "<div class='info'>
<p><strong>Jika semua test menunjukkan ✅ (hijau), aplikasi siap digunakan!</strong></p>
<p><strong>Jika ada ❌ (merah), perbaiki masalah tersebut sebelum menggunakan aplikasi.</strong></p>
<p><strong>Jika ada ⚠️ (kuning), aplikasi masih bisa berjalan tapi disarankan untuk diperbaiki.</strong></p>
</div>";

echo "<h2>🚀 Next Steps</h2>";
echo "<div class='info'>
<ol>
<li>Jika semua test OK, hapus file test_connection.php untuk keamanan</li>
<li>Login ke admin panel: <a href='login.php'>login.php</a></li>
<li>Ubah password default admin</li>
<li>Test form user: <a href='index.php'>index.php</a></li>
<li>Konfigurasi email jika diperlukan</li>
</ol>
</div>";

// Close database connection
if (isset($conn)) {
    $conn->close();
}
?>

<script>
// Auto refresh setiap 30 detik jika ada error
let hasError = document.querySelectorAll('.error').length > 0;
if (hasError) {
    console.log('Errors detected, auto-refresh disabled. Fix errors and refresh manually.');
} else {
    console.log('All tests passed! 🎉');
}
</script>
