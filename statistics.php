<?php
session_start();
require_once 'config/conn.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Get monthly statistics for the last 12 months
$monthly_stats = [];
for ($i = 11; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $month_name = date('M Y', strtotime("-$i months"));
    
    $sql = "SELECT COUNT(*) as total FROM permintaan_lab WHERE DATE_FORMAT(created_at, '%Y-%m') = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $month);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['total'];
    
    $monthly_stats[] = [
        'month' => $month_name,
        'total' => $count
    ];
}

// Get status statistics
$status_stats_sql = "SELECT 
    status,
    COUNT(*) as total,
    ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM permintaan_lab)), 2) as percentage
    FROM permintaan_lab 
    GROUP BY status";
$status_result = $conn->query($status_stats_sql);
$status_stats = [];
while ($row = $status_result->fetch_assoc()) {
    $status_stats[] = $row;
}

// Get sample type statistics
$sample_stats_sql = "SELECT 
    jenis_sampel,
    COUNT(*) as total
    FROM permintaan_lab 
    GROUP BY jenis_sampel 
    ORDER BY total DESC";
$sample_result = $conn->query($sample_stats_sql);
$sample_stats = [];
while ($row = $sample_result->fetch_assoc()) {
    $sample_stats[] = $row;
}

// Get recent activity (last 10 records)
$recent_sql = "SELECT nama_pelanggan, status, created_at FROM permintaan_lab ORDER BY created_at DESC LIMIT 10";
$recent_result = $conn->query($recent_sql);
$recent_activity = [];
while ($row = $recent_result->fetch_assoc()) {
    $recent_activity[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik - Laboratorium</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .chart-container {
            position: relative;
            height: 400px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar text-white p-0">
                <div class="p-3">
                    <h5><i class="fas fa-flask me-2"></i>Lab Admin</h5>
                    <hr>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white active" href="statistics.php">
                                <i class="fas fa-chart-bar me-2"></i>Statistik
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="reset_password.php">
                                <i class="fas fa-key me-2"></i>Reset Password
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>Lihat Form
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <hr class="text-white-50">
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="home.php">
                                <i class="fas fa-home me-2"></i>Kembali ke Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10">
                <div class="p-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-chart-bar me-2"></i>Statistik & Laporan</h2>
                        <div class="text-muted">
                            Selamat datang, <?php echo $_SESSION['admin_username']; ?>
                        </div>
                    </div>

                    <!-- Monthly Chart -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-line-chart me-2"></i>Grafik Permintaan Bulanan (12 Bulan Terakhir)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="monthlyChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status and Sample Type Charts -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-pie-chart me-2"></i>Distribusi Status</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="statusChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-bar-chart me-2"></i>Jenis Sampel Populer</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="sampleChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Aktivitas Terbaru</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Nama Pelanggan</th>
                                                    <th>Status</th>
                                                    <th>Tanggal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recent_activity as $activity): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($activity['nama_pelanggan']); ?></td>
                                                        <td>
                                                            <?php
                                                            $status_class = '';
                                                            switch ($activity['status']) {
                                                                case 'Pending':
                                                                    $status_class = 'bg-warning';
                                                                    break;
                                                                case 'Diterima':
                                                                    $status_class = 'bg-success';
                                                                    break;
                                                                case 'Ditolak':
                                                                    $status_class = 'bg-danger';
                                                                    break;
                                                            }
                                                            ?>
                                                            <span class="badge <?php echo $status_class; ?>">
                                                                <?php echo $activity['status']; ?>
                                                            </span>
                                                        </td>
                                                        <td><?php echo format_datetime($activity['created_at']); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Monthly Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthly_stats, 'month')); ?>,
                datasets: [{
                    label: 'Jumlah Permintaan',
                    data: <?php echo json_encode(array_column($monthly_stats, 'total')); ?>,
                    borderColor: 'rgb(102, 126, 234)',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Trend Permintaan Pemeriksaan'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column($status_stats, 'status')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($status_stats, 'total')); ?>,
                    backgroundColor: [
                        '#ffc107',
                        '#28a745',
                        '#dc3545'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Sample Type Chart
        const sampleCtx = document.getElementById('sampleChart').getContext('2d');
        const sampleChart = new Chart(sampleCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($sample_stats, 'jenis_sampel')); ?>,
                datasets: [{
                    label: 'Jumlah',
                    data: <?php echo json_encode(array_column($sample_stats, 'total')); ?>,
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.8)',
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(220, 53, 69, 0.8)'
                    ],
                    borderColor: [
                        'rgb(102, 126, 234)',
                        'rgb(40, 167, 69)',
                        'rgb(255, 193, 7)',
                        'rgb(220, 53, 69)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
