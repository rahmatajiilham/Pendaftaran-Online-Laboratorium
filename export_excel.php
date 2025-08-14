<?php
session_start();
require_once 'config/conn.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: auth_login.php');
    exit();
}

// Helper functions for date formatting
function format_date($date)
{
    if (empty($date) || $date == '0000-00-00') return '';
    return date('d/m/Y', strtotime($date));
}

function format_datetime($datetime)
{
    if (empty($datetime) || $datetime == '0000-00-00 00:00:00') return '';
    return date('d/m/Y H:i:s', strtotime($datetime));
}

// Get filter parameters
$filter_date_start = isset($_GET['date_start']) ? $_GET['date_start'] : '';
$filter_date_end = isset($_GET['date_end']) ? $_GET['date_end'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Build query
$where_conditions = [];
$params = [];
$param_types = '';

if (!empty($filter_date_start)) {
    $where_conditions[] = "DATE(created_at) >= ?";
    $params[] = $filter_date_start;
    $param_types .= 's';
}

if (!empty($filter_date_end)) {
    $where_conditions[] = "DATE(created_at) <= ?";
    $params[] = $filter_date_end;
    $param_types .= 's';
}

if (!empty($filter_status)) {
    $where_conditions[] = "status = ?";
    $params[] = $filter_status;
    $param_types .= 's';
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Get data
$sql = "SELECT * FROM permintaan_lab $where_clause ORDER BY created_at DESC";

try {
    if (!empty($params)) {
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param($param_types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query($sql);
        if (!$result) {
            throw new Exception("Query failed: " . $conn->error);
        }
    }

    // Check if we have data
    if ($result->num_rows == 0) {
        // No data found, create empty file with headers only
        $filename = 'laporan_permintaan_lab_kosong_' . date('Y-m-d_H-i-s') . '.csv';
    } else {
        $filename = 'laporan_permintaan_lab_' . date('Y-m-d_H-i-s') . '.csv';
    }

    // Set headers for Excel download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
} catch (Exception $e) {
    // Handle errors gracefully
    header('Content-Type: text/html; charset=utf-8');
    echo "<h3>Export Error</h3>";
    echo "<p>Terjadi kesalahan saat mengekspor data: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><a href='dashboard.php'>Kembali ke Dashboard</a></p>";
    exit();
}

// Create file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Add BOM for UTF-8 (to handle Indonesian characters properly in Excel)
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Add column headers
$headers = [
    'ID',
    'Email',
    'Tanggal Pemeriksaan',
    'Nama Pelanggan',
    'Alamat Pelanggan',
    'Penanggung Jawab',
    'No. HP',
    'File KTP',
    'Alamat Sampling',
    'Jenis Sampel',
    'Jenis Sampel Lainnya',
    'Parameter Fisik',
    'Parameter Mikrobiologi',
    'Parameter Kimia',
    'Catatan',
    'Status',
    'Tanggal Daftar'
];

fputcsv($output, $headers);

// Add data rows
$row_count = 0;
while ($row = $result->fetch_assoc()) {
    $data = [
        $row['id'] ?? '',
        $row['email'] ?? '',
        format_date($row['tanggal'] ?? ''),
        $row['nama_pelanggan'] ?? '',
        $row['alamat'] ?? '',
        $row['penanggungjawab'] ?? '',
        $row['no_hp'] ?? '',
        $row['file_ktp'] ?? '',
        $row['alamat_sampling'] ?? '',
        $row['jenis_sampel'] ?? '',
        $row['jenis_sampel_lainnya'] ?? '',
        $row['parameter_fisik'] ?? '',
        $row['parameter_mikro'] ?? '',
        $row['parameter_kimia'] ?? '',
        $row['catatan'] ?? '',
        $row['status'] ?? '',
        format_datetime($row['created_at'] ?? '')
    ];

    fputcsv($output, $data);
    $row_count++;
}

// If no data, add a note
if ($row_count == 0) {
    $empty_row = array_fill(0, count($headers), '');
    $empty_row[0] = 'Tidak ada data yang ditemukan';
    fputcsv($output, $empty_row);
}

fclose($output);
$conn->close();
exit();
