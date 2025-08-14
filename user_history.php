<?php
/**
 * User History Page
 * Halaman untuk user melihat riwayat dan status permintaan mereka
 */

session_start();
require_once 'config/conn.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: auth_login.php?error=' . urlencode('Please login first'));
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'User';
$user_email = $_SESSION['user_email'] ?? '';

// Get user's requests
$sql = "SELECT * FROM permintaan_lab WHERE email = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

// Helper function to format date with time
function format_datetime_history($date) {
    return date('d/m/Y H:i', strtotime($date));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Permintaan - Laboratorium Pemeriksaan Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .history-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin: 2rem 0;
        }
        
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 2rem;
            text-align: center;
        }
        
        .status-badge {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .request-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .request-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .request-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px 15px 0 0;
            padding: 1.5rem;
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
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .timeline-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 0.5rem;
        }
        
        .timeline-dot.pending { background: #ffc107; }
        .timeline-dot.diterima { background: #28a745; }
        .timeline-dot.ditolak { background: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <div class="history-container">
            <!-- Header -->
            <div class="header-section">
                <h1><i class="fas fa-history me-3"></i>Riwayat Permintaan</h1>
                <p class="mb-0">Selamat datang, <?php echo htmlspecialchars($user_name); ?>!</p>
                <small>Email: <?php echo htmlspecialchars($user_email); ?></small>
            </div>
            
            <!-- Navigation -->
            <div class="p-3 border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="user_dashboard.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                    </a>
                    <a href="index.php" class="btn btn-custom">
                        <i class="fas fa-plus me-2"></i>Buat Permintaan Baru
                    </a>
                </div>
            </div>
            
            <!-- Content -->
            <div class="p-4">
                <?php if ($result->num_rows > 0): ?>
                    <div class="row">
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <div class="col-lg-6 col-md-12">
                                <div class="request-card card">
                                    <div class="request-header">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h5 class="mb-1">
                                                    <i class="fas fa-flask text-primary me-2"></i>
                                                    Permintaan #<?php echo $row['id']; ?>
                                                </h5>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    <?php echo format_datetime_history($row['created_at']); ?>
                                                </small>
                                            </div>
                                            <div>
                                                <?php
                                                $status_class = '';
                                                $status_icon = '';
                                                $timeline_class = '';
                                                switch ($row['status']) {
                                                    case 'Pending':
                                                        $status_class = 'bg-warning text-dark';
                                                        $status_icon = 'fas fa-clock';
                                                        $timeline_class = 'pending';
                                                        break;
                                                    case 'Diterima':
                                                        $status_class = 'bg-success';
                                                        $status_icon = 'fas fa-check';
                                                        $timeline_class = 'diterima';
                                                        break;
                                                    case 'Ditolak':
                                                        $status_class = 'bg-danger';
                                                        $status_icon = 'fas fa-times';
                                                        $timeline_class = 'ditolak';
                                                        break;
                                                }
                                                ?>
                                                <span class="status-badge <?php echo $status_class; ?>">
                                                    <i class="<?php echo $status_icon; ?> me-1"></i>
                                                    <?php echo $row['status']; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-muted">Jenis Sampel:</small>
                                                <p class="mb-2 fw-medium"><?php echo htmlspecialchars($row['jenis_sampel']); ?></p>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Tanggal Pemeriksaan:</small>
                                                <p class="mb-2 fw-medium"><?php echo format_datetime_history($row['tanggal_pemeriksaan']); ?></p>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-12">
                                                <small class="text-muted">Alamat Pengambilan:</small>
                                                <p class="mb-3"><?php echo htmlspecialchars($row['alamat']); ?></p>
                                            </div>
                                        </div>
                                        
                                        <!-- Status Timeline -->
                                        <div class="border-top pt-3">
                                            <small class="text-muted d-block mb-2">Status Timeline:</small>
                                            <div class="d-flex align-items-center">
                                                <span class="timeline-dot <?php echo $timeline_class; ?>"></span>
                                                <span class="fw-medium"><?php echo $row['status']; ?></span>
                                                <small class="text-muted ms-auto">
                                                    <?php echo format_datetime_history($row['updated_at'] ?? $row['created_at']); ?>
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <?php if ($row['status'] == 'Diterima'): ?>
                                            <div class="alert alert-success mt-3 mb-0">
                                                <i class="fas fa-info-circle me-2"></i>
                                                <strong>Permintaan Diterima!</strong> Tim kami akan menghubungi Anda segera.
                                            </div>
                                        <?php elseif ($row['status'] == 'Ditolak'): ?>
                                            <div class="alert alert-danger mt-3 mb-0">
                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                <strong>Permintaan Ditolak.</strong> Silakan hubungi kami untuk informasi lebih lanjut.
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-warning mt-3 mb-0">
                                                <i class="fas fa-hourglass-half me-2"></i>
                                                <strong>Sedang Diproses.</strong> Mohon tunggu konfirmasi dari tim kami.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox fa-5x mb-4"></i>
                        <h3>Belum Ada Permintaan</h3>
                        <p>Anda belum memiliki riwayat permintaan pemeriksaan.</p>
                        <a href="index.php" class="btn btn-custom btn-lg">
                            <i class="fas fa-plus me-2"></i>Buat Permintaan Pertama
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Footer -->
            <div class="border-top p-3 text-center text-muted">
                <small>
                    <i class="fas fa-phone me-1"></i> Hubungi kami: (021) 1234-5678 | 
                    <i class="fas fa-envelope me-1"></i> info@laboratorium.com
                </small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
