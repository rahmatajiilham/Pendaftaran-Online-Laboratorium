<?php
session_start();
require_once 'config/conn.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Get ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: dashboard.php');
    exit();
}

// Get record details
$sql = "SELECT * FROM permintaan_lab WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('Location: dashboard.php');
    exit();
}

$record = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Permintaan - Laboratorium</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .detail-card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .detail-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .parameter-section {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card detail-card border-0">
                    <div class="card-header detail-header text-center py-4">
                        <h3 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>
                            Detail Permintaan Pemeriksaan
                        </h3>
                        <p class="mb-0 mt-2">ID: #<?php echo $record['id']; ?></p>
                    </div>
                    <div class="card-body p-4">
                        <!-- Status Badge -->
                        <div class="text-center mb-4">
                            <?php
                            $status_class = '';
                            $status_icon = '';
                            switch ($record['status']) {
                                case 'Pending':
                                    $status_class = 'bg-warning';
                                    $status_icon = 'fas fa-clock';
                                    break;
                                case 'Diterima':
                                    $status_class = 'bg-success';
                                    $status_icon = 'fas fa-check';
                                    break;
                                case 'Ditolak':
                                    $status_class = 'bg-danger';
                                    $status_icon = 'fas fa-times';
                                    break;
                            }
                            ?>
                            <span class="badge <?php echo $status_class; ?> fs-6 px-3 py-2">
                                <i class="<?php echo $status_icon; ?> me-2"></i>
                                Status: <?php echo $record['status']; ?>
                            </span>
                        </div>

                        <!-- Basic Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-user me-2"></i>Informasi Pelanggan
                                </h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Email:</strong></td>
                                        <td><?php echo htmlspecialchars($record['email']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nama Pelanggan:</strong></td>
                                        <td><?php echo htmlspecialchars($record['nama_pelanggan']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Penanggung Jawab:</strong></td>
                                        <td><?php echo htmlspecialchars($record['penanggungjawab']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>No. HP:</strong></td>
                                        <td><?php echo htmlspecialchars($record['no_hp']); ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-calendar me-2"></i>Informasi Pemeriksaan
                                </h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Tanggal Pemeriksaan:</strong></td>
                                        <td><?php echo format_date($record['tanggal']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Jenis Sampel:</strong></td>
                                        <td>
                                            <?php echo htmlspecialchars($record['jenis_sampel']); ?>
                                            <?php if (!empty($record['jenis_sampel_lainnya'])): ?>
                                                <br><small class="text-muted">(<?php echo htmlspecialchars($record['jenis_sampel_lainnya']); ?>)</small>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Daftar:</strong></td>
                                        <td><?php echo format_datetime($record['created_at']); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <hr>

                        <!-- Address Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-map-marker-alt me-2"></i>Alamat Pelanggan
                                </h5>
                                <p class="bg-light p-3 rounded"><?php echo nl2br(htmlspecialchars($record['alamat'])); ?></p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-location-arrow me-2"></i>Alamat Tempat Sampling
                                </h5>
                                <p class="bg-light p-3 rounded"><?php echo nl2br(htmlspecialchars($record['alamat_sampling'])); ?></p>
                            </div>
                        </div>

                        <hr>

                        <!-- Parameters -->
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-vial me-2"></i>Parameter Pemeriksaan
                        </h5>
                        
                        <div class="row">
                            <?php if (!empty($record['parameter_fisik'])): ?>
                                <div class="col-md-4">
                                    <div class="parameter-section">
                                        <h6 class="text-success mb-2">
                                            <i class="fas fa-eye me-2"></i>Parameter Fisik
                                        </h6>
                                        <ul class="list-unstyled mb-0">
                                            <?php
                                            $fisik_params = explode(', ', $record['parameter_fisik']);
                                            foreach ($fisik_params as $param) {
                                                echo '<li><i class="fas fa-check-circle text-success me-2"></i>' . htmlspecialchars($param) . '</li>';
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($record['parameter_mikro'])): ?>
                                <div class="col-md-4">
                                    <div class="parameter-section">
                                        <h6 class="text-info mb-2">
                                            <i class="fas fa-microscope me-2"></i>Parameter Mikrobiologi
                                        </h6>
                                        <ul class="list-unstyled mb-0">
                                            <?php
                                            $mikro_params = explode(', ', $record['parameter_mikro']);
                                            foreach ($mikro_params as $param) {
                                                echo '<li><i class="fas fa-check-circle text-info me-2"></i>' . htmlspecialchars($param) . '</li>';
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($record['parameter_kimia'])): ?>
                                <div class="col-md-4">
                                    <div class="parameter-section">
                                        <h6 class="text-warning mb-2">
                                            <i class="fas fa-flask me-2"></i>Parameter Kimia
                                        </h6>
                                        <ul class="list-unstyled mb-0">
                                            <?php
                                            $kimia_params = explode(', ', $record['parameter_kimia']);
                                            foreach ($kimia_params as $param) {
                                                echo '<li><i class="fas fa-check-circle text-warning me-2"></i>' . htmlspecialchars($param) . '</li>';
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <hr>

                        <!-- Notes -->
                        <?php if (!empty($record['catatan'])): ?>
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-sticky-note me-2"></i>Catatan / Konsultasi
                            </h5>
                            <div class="bg-light p-3 rounded">
                                <?php echo nl2br(htmlspecialchars($record['catatan'])); ?>
                            </div>
                            <hr>
                        <?php endif; ?>

                        <!-- File KTP -->
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-id-card me-2"></i>File KTP
                        </h5>
                        <div class="text-center">
                            <a href="uploads/<?php echo $record['file_ktp']; ?>" target="_blank" class="btn btn-outline-primary">
                                <i class="fas fa-download me-2"></i>Download File KTP
                            </a>
                        </div>

                        <hr>

                        <!-- Action Buttons -->
                        <div class="text-center">
                            <a href="dashboard.php" class="btn btn-secondary me-2">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                            </a>
                            <button type="button" class="btn btn-warning me-2" data-bs-toggle="modal" data-bs-target="#statusModal">
                                <i class="fas fa-edit me-2"></i>Ubah Status
                            </button>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-2"></i>Hapus Data
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="dashboard.php">
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?php echo $record['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Status Baru</label>
                            <select class="form-select" name="status" required>
                                <option value="Pending" <?php echo $record['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Diterima" <?php echo $record['status'] == 'Diterima' ? 'selected' : ''; ?>>Diterima</option>
                                <option value="Ditolak" <?php echo $record['status'] == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update_status" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data permintaan dari <strong><?php echo htmlspecialchars($record['nama_pelanggan']); ?></strong>?</p>
                    <p class="text-danger"><small>Data yang dihapus tidak dapat dikembalikan.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" action="dashboard.php" style="display: inline;">
                        <input type="hidden" name="id" value="<?php echo $record['id']; ?>">
                        <button type="submit" name="delete_record" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
