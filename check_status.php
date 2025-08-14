<?php
/**
 * Status Check Page
 * Halaman untuk user mengecek status permintaan tanpa login
 */

require_once 'config/conn.php';

$request_data = null;
$error_message = '';
$search_performed = false;

// Handle status check
if (isset($_POST['check_status'])) {
    $search_performed = true;
    $id_permintaan = trim($_POST['id_permintaan']);
    $email = trim($_POST['email']);
    
    if (empty($id_permintaan) || empty($email)) {
        $error_message = 'ID Permintaan dan Email harus diisi!';
    } else {
        // Search for request
        $sql = "SELECT * FROM permintaan_lab WHERE id = ? AND email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $id_permintaan, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $request_data = $result->fetch_assoc();
        } else {
            $error_message = 'Data tidak ditemukan! Pastikan ID Permintaan dan Email sudah benar.';
        }
        $stmt->close();
    }
}

// Note: format_datetime() function is available from config/conn.php
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Permintaan - Laboratorium Pemeriksaan Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .check-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin: 2rem 0;
            overflow: hidden;
        }
        
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .search-form {
            background: #f8f9fa;
            padding: 2rem;
            border-bottom: 1px solid #dee2e6;
        }
        
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            border-radius: 25px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .status-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            margin: 2rem 0;
        }
        
        .status-header {
            padding: 1.5rem;
            border-radius: 15px 15px 0 0;
        }
        
        .status-pending { background: linear-gradient(135deg, #ffc107 0%, #ffca2c 100%); }
        .status-diterima { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
        .status-ditolak { background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%); }
        
        .info-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .timeline {
            position: relative;
            padding-left: 2rem;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 0.5rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }
        
        .timeline-item {
            position: relative;
            padding-bottom: 1.5rem;
        }
        
        .timeline-dot {
            position: absolute;
            left: -1.5rem;
            top: 0.25rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .timeline-dot.active { background: #28a745; }
        .timeline-dot.pending { background: #ffc107; }
        .timeline-dot.rejected { background: #dc3545; }
        .timeline-dot.inactive { background: #dee2e6; }
    </style>
</head>
<body>
    <div class="container">
        <div class="check-container">
            <!-- Header -->
            <div class="header-section">
                <h1><i class="fas fa-search me-3"></i>Cek Status Permintaan</h1>
                <p class="mb-0">Masukkan ID Permintaan dan Email untuk melihat status</p>
            </div>
            
            <!-- Search Form -->
            <div class="search-form">
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="id_permintaan" class="form-label">
                                <i class="fas fa-hashtag me-1"></i>ID Permintaan
                            </label>
                            <input type="number" class="form-control form-control-lg" id="id_permintaan" 
                                   name="id_permintaan" placeholder="Contoh: 123" 
                                   value="<?php echo isset($_POST['id_permintaan']) ? htmlspecialchars($_POST['id_permintaan']) : ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-1"></i>Email
                            </label>
                            <input type="email" class="form-control form-control-lg" id="email" 
                                   name="email" placeholder="email@example.com"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <button type="submit" name="check_status" class="btn btn-custom btn-lg">
                            <i class="fas fa-search me-2"></i>Cek Status
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Results -->
            <div class="p-4">
                <?php if ($search_performed): ?>
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php echo $error_message; ?>
                        </div>
                    <?php elseif ($request_data): ?>
                        <div class="status-card card">
                            <?php
                            $status_class = '';
                            $status_icon = '';
                            $status_message = '';
                            
                            switch ($request_data['status']) {
                                case 'Pending':
                                    $status_class = 'status-pending text-dark';
                                    $status_icon = 'fas fa-clock';
                                    $status_message = 'Permintaan Anda sedang dalam proses review. Tim kami akan menghubungi Anda dalam 1x24 jam.';
                                    break;
                                case 'Diterima':
                                    $status_class = 'status-diterima text-white';
                                    $status_icon = 'fas fa-check-circle';
                                    $status_message = 'Selamat! Permintaan Anda telah diterima. Tim kami akan segera menghubungi Anda untuk mengatur jadwal.';
                                    break;
                                case 'Ditolak':
                                    $status_class = 'status-ditolak text-white';
                                    $status_icon = 'fas fa-times-circle';
                                    $status_message = 'Mohon maaf, permintaan Anda ditolak. Silakan hubungi kami untuk informasi lebih lanjut.';
                                    break;
                            }
                            ?>
                            
                            <div class="status-header <?php echo $status_class; ?>">
                                <div class="text-center">
                                    <i class="<?php echo $status_icon; ?> fa-3x mb-3"></i>
                                    <h3>Status: <?php echo $request_data['status']; ?></h3>
                                    <p class="mb-0"><?php echo $status_message; ?></p>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <h5 class="mb-4">
                                    <i class="fas fa-info-circle me-2"></i>Detail Permintaan
                                </h5>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <strong>ID Permintaan:</strong>
                                            <span class="float-end">#<?php echo $request_data['id']; ?></span>
                                        </div>
                                        <div class="info-item">
                                            <strong>Nama Pelanggan:</strong>
                                            <span class="float-end"><?php echo htmlspecialchars($request_data['nama_pelanggan']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <strong>Email:</strong>
                                            <span class="float-end"><?php echo htmlspecialchars($request_data['email']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <strong>No. HP:</strong>
                                            <span class="float-end"><?php echo htmlspecialchars($request_data['no_hp']); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <strong>Jenis Sampel:</strong>
                                            <span class="float-end"><?php echo htmlspecialchars($request_data['jenis_sampel']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <strong>Tanggal Pemeriksaan:</strong>
                                            <span class="float-end"><?php echo format_datetime($request_data['tanggal_pemeriksaan']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <strong>Tanggal Dibuat:</strong>
                                            <span class="float-end"><?php echo format_datetime($request_data['created_at']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <strong>Terakhir Update:</strong>
                                            <span class="float-end"><?php echo format_datetime($request_data['updated_at'] ?? $request_data['created_at']); ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <strong>Alamat Pengambilan:</strong>
                                    <p class="mt-2"><?php echo htmlspecialchars($request_data['alamat']); ?></p>
                                </div>
                                
                                <!-- Timeline -->
                                <div class="mt-4">
                                    <h6><i class="fas fa-history me-2"></i>Timeline Status</h6>
                                    <div class="timeline mt-3">
                                        <div class="timeline-item">
                                            <div class="timeline-dot active"></div>
                                            <div>
                                                <strong>Permintaan Dibuat</strong>
                                                <br><small class="text-muted"><?php echo format_datetime($request_data['created_at']); ?></small>
                                            </div>
                                        </div>
                                        
                                        <?php if ($request_data['status'] == 'Pending'): ?>
                                            <div class="timeline-item">
                                                <div class="timeline-dot pending"></div>
                                                <div>
                                                    <strong>Sedang Diproses</strong>
                                                    <br><small class="text-muted">Menunggu review dari tim</small>
                                                </div>
                                            </div>
                                        <?php elseif ($request_data['status'] == 'Diterima'): ?>
                                            <div class="timeline-item">
                                                <div class="timeline-dot active"></div>
                                                <div>
                                                    <strong>Permintaan Diterima</strong>
                                                    <br><small class="text-muted"><?php echo format_datetime($request_data['updated_at'] ?? $request_data['created_at']); ?></small>
                                                </div>
                                            </div>
                                        <?php elseif ($request_data['status'] == 'Ditolak'): ?>
                                            <div class="timeline-item">
                                                <div class="timeline-dot rejected"></div>
                                                <div>
                                                    <strong>Permintaan Ditolak</strong>
                                                    <br><small class="text-muted"><?php echo format_datetime($request_data['updated_at'] ?? $request_data['created_at']); ?></small>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="text-center text-muted">
                        <i class="fas fa-search fa-3x mb-3"></i>
                        <h5>Masukkan Data untuk Cek Status</h5>
                        <p>Gunakan ID Permintaan dan Email yang Anda gunakan saat mendaftar</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Navigation -->
            <div class="border-top p-3 text-center">
                <a href="index.php" class="btn btn-outline-primary me-2">
                    <i class="fas fa-plus me-1"></i>Buat Permintaan Baru
                </a>
                <a href="home.php" class="btn btn-outline-secondary">
                    <i class="fas fa-home me-1"></i>Kembali ke Beranda
                </a>
            </div>
            
            <!-- Footer -->
            <div class="border-top p-3 text-center text-muted">
                <small>
                    <i class="fas fa-phone me-1"></i> Hubungi kami: (021) 1234-5678 | 
                    <i class="fas fa-envelope me-1"></i> info@laboratorium.com |
                    <i class="fab fa-whatsapp me-1"></i> 0812-3456-7890
                </small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
