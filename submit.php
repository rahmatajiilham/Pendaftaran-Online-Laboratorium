<?php
session_start();
require_once 'config/conn.php';
require_once 'config/email.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit();
}

// Initialize variables
$errors = [];
$success = false;

// Validate and sanitize input data
$email = sanitize_input($_POST['email']);
$tanggal = sanitize_input($_POST['tanggal']);
$nama_pelanggan = sanitize_input($_POST['nama_pelanggan']);
$alamat = sanitize_input($_POST['alamat']);
$penanggungjawab = sanitize_input($_POST['penanggungjawab']);
$no_hp = sanitize_input($_POST['no_hp']);
$alamat_sampling = sanitize_input($_POST['alamat_sampling']);
$jenis_sampel = sanitize_input($_POST['jenis_sampel']);
$jenis_sampel_lainnya = isset($_POST['jenis_sampel_lainnya']) ? sanitize_input($_POST['jenis_sampel_lainnya']) : '';
$catatan = sanitize_input($_POST['catatan']);

// Validate required fields
if (empty($email) || !validate_email($email)) {
    $errors[] = "Email tidak valid";
}

if (empty($tanggal)) {
    $errors[] = "Tanggal pemeriksaan harus diisi";
}

if (empty($nama_pelanggan)) {
    $errors[] = "Nama pelanggan harus diisi";
}

if (empty($alamat)) {
    $errors[] = "Alamat pelanggan harus diisi";
}

if (empty($penanggungjawab)) {
    $errors[] = "Nama penanggung jawab harus diisi";
}

if (empty($no_hp)) {
    $errors[] = "Nomor HP harus diisi";
}

if (empty($alamat_sampling)) {
    $errors[] = "Alamat tempat sampling harus diisi";
}

if (empty($jenis_sampel)) {
    $errors[] = "Jenis sampel harus dipilih";
}

// Validate date (must be future date)
if (!empty($tanggal) && strtotime($tanggal) < strtotime('today')) {
    $errors[] = "Tanggal pemeriksaan harus tanggal yang akan datang";
}

// Process parameter arrays
$parameter_fisik = isset($_POST['parameter_fisik']) ? implode(', ', $_POST['parameter_fisik']) : '';
$parameter_mikro = isset($_POST['parameter_mikro']) ? implode(', ', $_POST['parameter_mikro']) : '';
$parameter_kimia = isset($_POST['parameter_kimia']) ? implode(', ', $_POST['parameter_kimia']) : '';

// Validate at least one parameter is selected
if (empty($parameter_fisik) && empty($parameter_mikro) && empty($parameter_kimia)) {
    $errors[] = "Minimal satu parameter pemeriksaan harus dipilih";
}

// Handle file upload
$file_ktp = '';
if (isset($_FILES['file_ktp']) && $_FILES['file_ktp']['error'] == 0) {
    $allowed_types = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
    $max_size = 10 * 1024 * 1024; // 10MB
    
    $file_type = $_FILES['file_ktp']['type'];
    $file_size = $_FILES['file_ktp']['size'];
    $file_name = $_FILES['file_ktp']['name'];
    
    // Validate file type
    if (!in_array($file_type, $allowed_types)) {
        $errors[] = "Format file KTP harus PDF, JPG, atau PNG";
    }
    
    // Validate file size
    if ($file_size > $max_size) {
        $errors[] = "Ukuran file KTP maksimal 10MB";
    }
    
    // If no errors, upload file
    if (empty($errors)) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_ktp = generate_filename($file_name);
        $upload_path = $upload_dir . $file_ktp;
        
        if (!move_uploaded_file($_FILES['file_ktp']['tmp_name'], $upload_path)) {
            $errors[] = "Gagal mengupload file KTP";
        }
    }
} else {
    $errors[] = "File KTP harus diupload";
}

// If no errors, save to database
if (empty($errors)) {
    $sql = "INSERT INTO permintaan_lab (email, tanggal, nama_pelanggan, alamat, penanggungjawab, no_hp, file_ktp, alamat_sampling, jenis_sampel, jenis_sampel_lainnya, parameter_fisik, parameter_mikro, parameter_kimia, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssss", $email, $tanggal, $nama_pelanggan, $alamat, $penanggungjawab, $no_hp, $file_ktp, $alamat_sampling, $jenis_sampel, $jenis_sampel_lainnya, $parameter_fisik, $parameter_mikro, $parameter_kimia, $catatan);
    
    if ($stmt->execute()) {
        $success = true;
        $id_permintaan = $conn->insert_id;

        // Send confirmation email
        send_confirmation_email($email, $nama_pelanggan, $tanggal, $id_permintaan);

    } else {
        $errors[] = "Gagal menyimpan data: " . $conn->error;
    }
    
    $stmt->close();
}


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pengiriman - Laboratorium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <?php if ($success): ?>
                    <div class="card border-success">
                        <div class="card-header bg-success text-white text-center">
                            <h4><i class="fas fa-check-circle me-2"></i>Berhasil!</h4>
                        </div>
                        <div class="card-body text-center">
                            <h5 class="text-success">Terima kasih, permintaan Anda telah dikirim.</h5>
                            <p>Email konfirmasi telah dikirim ke alamat email Anda.</p>
                            <p>Tim kami akan segera menghubungi Anda untuk konfirmasi lebih lanjut.</p>

                            <?php if (isset($id_permintaan)): ?>
                                <div class="alert alert-info mt-3 mb-4">
                                    <h6><i class="fas fa-info-circle me-2"></i>ID Permintaan Anda</h6>
                                    <h4 class="text-primary mb-0">#<?php echo $id_permintaan; ?></h4>
                                    <small>Simpan ID ini untuk melacak status permintaan Anda</small>
                                </div>
                            <?php endif; ?>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                <a href="check_status.php" class="btn btn-success btn-lg me-md-2">
                                    <i class="fas fa-search me-2"></i>Cek Status Permintaan
                                </a>
                                <a href="home.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-home me-2"></i>Kembali ke Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white text-center">
                            <h4><i class="fas fa-exclamation-triangle me-2"></i>Error!</h4>
                        </div>
                        <div class="card-body">
                            <h5 class="text-danger">Terjadi kesalahan:</h5>
                            <ul class="text-danger">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Form
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
