<?php

/**
 * Export PDF - Laboratorium Pemeriksaan Air
 * Export data permintaan pemeriksaan ke format PDF
 * Using mPDF library for better PDF generation
 */

session_start();
require_once 'config/conn.php';

// Check if user is admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: auth_login.php');
    exit();
}

// Try to use mPDF if available, otherwise fallback to HTML output
$use_mpdf = false;
if (file_exists('vendor/autoload.php')) {
    require_once 'vendor/autoload.php';
    $use_mpdf = class_exists('Mpdf\Mpdf');
}

// Simple PDF generation using HTML to PDF conversion
// This is a lightweight solution without external libraries

// Get filter parameters
$date_start = isset($_GET['date_start']) ? $_GET['date_start'] : '';
$date_end = isset($_GET['date_end']) ? $_GET['date_end'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

// Build query
$sql = "SELECT * FROM permintaan_lab WHERE 1=1";
$params = [];
$types = "";

if (!empty($date_start)) {
    $sql .= " AND DATE(created_at) >= ?";
    $params[] = $date_start;
    $types .= "s";
}

if (!empty($date_end)) {
    $sql .= " AND DATE(created_at) <= ?";
    $params[] = $date_end;
    $types .= "s";
}

if (!empty($status)) {
    $sql .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC";

// Execute query
if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

// Generate filename
$filename = 'Laporan_Permintaan_Lab_' . date('Y-m-d_H-i-s') . '.pdf';

// Don't set PDF headers yet - we'll handle this later based on mPDF availability

// Start output buffering
ob_start();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Permintaan Pemeriksaan Laboratorium</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 24px;
        }

        .header h2 {
            color: #666;
            margin: 5px 0;
            font-size: 16px;
            font-weight: normal;
        }

        .info-section {
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }

        .info-row {
            display: inline-block;
            margin-right: 30px;
            margin-bottom: 5px;
        }

        .info-label {
            font-weight: bold;
            color: #495057;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 10px;
        }

        th,
        td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }

        .status-diterima {
            background-color: #d1e7dd;
            color: #0f5132;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }

        .status-ditolak {
            background-color: #f8d7da;
            color: #721c24;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #dee2e6;
            padding-top: 15px;
        }

        .summary {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .summary-item {
            display: inline-block;
            margin-right: 25px;
            text-align: center;
        }

        .summary-number {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
        }

        .summary-label {
            font-size: 11px;
            color: #666;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h1>PERMINTAAN PEMERIKSAAN PENDAFTARAN ONLINE LABORATORIUM</h1>
        <h2>Laporan Data Permintaan Pemeriksaan</h2>
        <p>Jl.Brigjend Katamso No 70 Purworejo 54114</p>
    </div>

    <!-- Filter Information -->
    <div class="info-section">
        <h3 style="margin-top: 0; color: #007bff;">Informasi Laporan</h3>
        <div class="info-row">
            <span class="info-label">Tanggal Generate:</span> <?php echo date('d/m/Y H:i:s'); ?>
        </div>
        <div class="info-row">
            <span class="info-label">Admin:</span> <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
        </div>
        <?php if (!empty($date_start)): ?>
            <div class="info-row">
                <span class="info-label">Periode:</span> <?php echo date('d/m/Y', strtotime($date_start)); ?>
                <?php echo !empty($date_end) ? ' - ' . date('d/m/Y', strtotime($date_end)) : ' - Sekarang'; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($status)): ?>
            <div class="info-row">
                <span class="info-label">Filter Status:</span> <?php echo $status; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Summary Statistics -->
    <?php
    $total_records = $result->num_rows;
    $stats = ['Pending' => 0, 'Diterima' => 0, 'Ditolak' => 0];

    // Count by status - execute the same query with parameters
    if (!empty($params)) {
        $temp_stmt = $conn->prepare($sql);
        $temp_stmt->bind_param($types, ...$params);
        $temp_stmt->execute();
        $temp_result = $temp_stmt->get_result();
    } else {
        $temp_result = $conn->query($sql);
    }

    while ($row = $temp_result->fetch_assoc()) {
        if (isset($stats[$row['status']])) {
            $stats[$row['status']]++;
        }
    }
    ?>

    <div class="summary">
        <h3 style="margin-top: 0; color: #007bff;">Ringkasan Data</h3>
        <div class="summary-item">
            <div class="summary-number"><?php echo $total_records; ?></div>
            <div class="summary-label">Total Permintaan</div>
        </div>
        <div class="summary-item">
            <div class="summary-number" style="color: #ffc107;"><?php echo $stats['Pending']; ?></div>
            <div class="summary-label">Pending</div>
        </div>
        <div class="summary-item">
            <div class="summary-number" style="color: #28a745;"><?php echo $stats['Diterima']; ?></div>
            <div class="summary-label">Diterima</div>
        </div>
        <div class="summary-item">
            <div class="summary-number" style="color: #dc3545;"><?php echo $stats['Ditolak']; ?></div>
            <div class="summary-label">Ditolak</div>
        </div>
    </div>

    <!-- Data Table -->
    <?php if ($total_records > 0): ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 10%;">Tanggal</th>
                    <th style="width: 15%;">Nama Pelanggan</th>
                    <th style="width: 12%;">Email</th>
                    <th style="width: 10%;">No. HP</th>
                    <th style="width: 12%;">Jenis Sampel</th>
                    <th style="width: 15%;">Parameter Fisik</th>
                    <th style="width: 15%;">Parameter Mikro</th>
                    <th style="width: 7%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $result->data_seek(0); // Reset result pointer
                while ($row = $result->fetch_assoc()):
                    $status_class = 'status-' . strtolower($row['status']);
                ?>
                    <tr>
                        <td style="text-align: center;"><?php echo $no++; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                        <td><?php echo htmlspecialchars($row['jenis_sampel']); ?></td>
                        <td><?php echo htmlspecialchars(substr($row['parameter_fisik'] ?? '', 0, 30)) . (strlen($row['parameter_fisik'] ?? '') > 30 ? '...' : ''); ?></td>
                        <td><?php echo htmlspecialchars(substr($row['parameter_mikro'] ?? '', 0, 30)) . (strlen($row['parameter_mikro'] ?? '') > 30 ? '...' : ''); ?></td>
                        <td style="text-align: center;">
                            <span class="<?php echo $status_class; ?>"><?php echo $row['status']; ?></span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align: center; padding: 50px; color: #666;">
            <h3>Tidak ada data yang ditemukan</h3>
            <p>Silakan ubah filter pencarian Anda.</p>
        </div>
    <?php endif; ?>

    <!-- Footer -->
    <div class="footer">
        <p><strong>Permintaan Pemeriksaan Pendaftaran Online Laboratorium</strong></p>
        <p>Dokumen ini digenerate secara otomatis pada <?php echo date('d/m/Y H:i:s'); ?> oleh <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
        <p>Jl.Brigjend Katamso No 70 Purworejo 54114</p>
    </div>
</body>

</html>
<?php
$html = ob_get_clean();

if ($use_mpdf) {
    try {
        // Use mPDF for proper PDF generation
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L', // Landscape for better table display
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 15,
            'margin_bottom' => 15,
            'margin_header' => 5,
            'margin_footer' => 5
        ]);

        $mpdf->SetTitle('Laporan Permintaan Pemeriksaan Laboratorium');
        $mpdf->SetAuthor('Permintaan Pemeriksaan Pendaftaran Online Laboratorium');
        $mpdf->SetCreator('Export System v2.0');
        $mpdf->SetSubject('Laporan Data Permintaan Pemeriksaan');

        // Add custom CSS for better PDF styling
        $mpdf->WriteHTML('<style>
            @page { margin: 10mm; }
            body { font-size: 9px; }
            table { font-size: 8px; }
            .header h1 { font-size: 16px; }
            .header h2 { font-size: 12px; }
        </style>');

        $mpdf->WriteHTML($html);

        // Set headers for download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');

        $mpdf->Output($filename, 'D'); // D = Download
        exit();
    } catch (Exception $e) {
        // Fallback to HTML output if mPDF fails
        header('Content-Type: text/html; charset=utf-8');
        echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; margin: 20px; border-radius: 5px; border: 1px solid #f5c6cb;">';
        echo '<h3><i class="fas fa-exclamation-triangle"></i> PDF Generation Error</h3>';
        echo '<p><strong>Error:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<p><strong>Solution:</strong> Install mPDF library untuk menghasilkan PDF yang sesungguhnya.</p>';
        echo '<p><a href="dashboard.php" class="btn btn-primary">← Kembali ke Dashboard</a></p>';
        echo '</div>';
        echo '<div style="background: #d1ecf1; color: #0c5460; padding: 15px; margin: 20px; border-radius: 5px; border: 1px solid #bee5eb;">';
        echo '<h4>📄 HTML Preview (Print-Friendly)</h4>';
        echo '<p>Gunakan Ctrl+P untuk mencetak halaman ini sebagai PDF alternatif.</p>';
        echo '<button onclick="window.print()" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin: 10px 0;">🖨️ Print Halaman</button>';
        echo '</div>';
        echo $html;
        echo '<script>
            // Add print styles
            const style = document.createElement("style");
            style.textContent = `
                @media print {
                    .info-section:first-of-type,
                    div[style*="background: #f8d7da"],
                    div[style*="background: #d1ecf1"] {
                        display: none !important;
                    }
                    body { margin: 0; font-size: 12px; }
                    .header { page-break-after: avoid; }
                    table { page-break-inside: avoid; font-size: 10px; }
                    tr { page-break-inside: avoid; }
                }
            `;
            document.head.appendChild(style);
        </script>';
    }
} else {
    // Fallback: Output as HTML with print-friendly styling and download simulation
    header('Content-Type: text/html; charset=utf-8');
    echo '<div style="background: #fff3cd; color: #856404; padding: 15px; margin: 20px; border-radius: 5px; border: 1px solid #ffeaa7;">';
    echo '<h3>📄 PDF Preview Mode</h3>';
    echo '<p><strong>Info:</strong> mPDF library tidak terdeteksi. Untuk menghasilkan PDF yang sesungguhnya:</p>';
    echo '<ol>';
    echo '<li>Install Composer: <code style="background: #f8f9fa; padding: 2px 5px; border-radius: 3px;">composer require mpdf/mpdf</code></li>';
    echo '<li>Atau gunakan tombol Print di bawah untuk menyimpan sebagai PDF</li>';
    echo '</ol>';
    echo '<div style="margin-top: 15px;">';
    echo '<button onclick="window.print()" style="background: #28a745; color: white; border: none; padding: 12px 24px; border-radius: 5px; cursor: pointer; margin-right: 10px; font-weight: bold;">🖨️ Print sebagai PDF</button>';
    echo '<a href="dashboard.php" style="background: #6c757d; color: white; text-decoration: none; padding: 12px 24px; border-radius: 5px; font-weight: bold;">← Kembali ke Dashboard</a>';
    echo '</div>';
    echo '</div>';
    echo $html;
    echo '<script>
        // Add print styles and auto-print option
        const style = document.createElement("style");
        style.textContent = `
            @media print {
                div[style*="background: #fff3cd"] { display: none !important; }
                body { margin: 0; font-size: 11px; }
                .header { page-break-after: avoid; }
                table { page-break-inside: avoid; font-size: 9px; }
                tr { page-break-inside: avoid; }
                .summary { page-break-after: avoid; }
            }
        `;
        document.head.appendChild(style);

        // Optional: Auto-trigger print dialog
        // setTimeout(() => window.print(), 1000);
    </script>';
}

$conn->close();
?>