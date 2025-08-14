<?php
session_start();
require_once 'config/conn.php';
require_once 'config/email.php';


// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle status update
if (isset($_POST['update_status'])) {
    $id = (int)$_POST['id'];
    $status = sanitize_input($_POST['status']);

    // Get current record data for email
    $sql_get = "SELECT email, nama_pelanggan FROM permintaan_lab WHERE id = ?";
    $stmt_get = $conn->prepare($sql_get);
    $stmt_get->bind_param("i", $id);
    $stmt_get->execute();
    $result_get = $stmt_get->get_result();
    $record_data = $result_get->fetch_assoc();

    // Update status
    $sql = "UPDATE permintaan_lab SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();

    // Send status update email
    if ($record_data) {
        $email_sent = send_status_update_email($record_data['email'], $record_data['nama_pelanggan'], $status, $id);
        if ($email_sent) {
            error_log("Status update email sent to: " . $record_data['email']);
        } else {
            error_log("Failed to send status update email to: " . $record_data['email']);
        }
    }

    // Redirect with success message
    $success_message = "Status berhasil diubah menjadi '$status' untuk " . $record_data['nama_pelanggan'];
    header('Location: dashboard.php?success=' . urlencode($success_message));
    exit();
}

// Handle delete
if (isset($_POST['delete_record'])) {
    $id = (int)$_POST['id'];

    // Get file path to delete
    $sql = "SELECT file_ktp FROM permintaan_lab WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();

    if ($record && file_exists('uploads/' . $record['file_ktp'])) {
        unlink('uploads/' . $record['file_ktp']);
    }

    // Delete record
    $sql = "DELETE FROM permintaan_lab WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header('Location: dashboard.php');
    exit();
}

// Filter parameters
$filter_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : '';
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';

// Build query
$where_conditions = [];
$params = [];
$param_types = '';

if (!empty($filter_date)) {
    $where_conditions[] = "tanggal = ?";
    $params[] = $filter_date;
    $param_types .= 's';
}

if (!empty($filter_status)) {
    $where_conditions[] = "status = ?";
    $params[] = $filter_status;
    $param_types .= 's';
}

if (!empty($search)) {
    $where_conditions[] = "(nama_pelanggan LIKE ? OR email LIKE ? OR penanggungjawab LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $param_types .= 'sss';
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Get total records
$count_sql = "SELECT COUNT(*) as total FROM permintaan_lab $where_clause";
$count_stmt = $conn->prepare($count_sql);
if (!empty($params)) {
    $count_stmt->bind_param($param_types, ...$params);
}
$count_stmt->execute();
$total_records = $count_stmt->get_result()->fetch_assoc()['total'];

// Pagination
$records_per_page = 10;
$total_pages = ceil($total_records / $records_per_page);
$current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($current_page - 1) * $records_per_page;

// Get records
$sql = "SELECT * FROM permintaan_lab $where_clause ORDER BY created_at DESC LIMIT $records_per_page OFFSET $offset";
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($param_types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Laboratorium</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- React & ReactDOM -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>

    <style>
        body {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 50%, #9b59b6 100%);
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .container-fluid {
            position: relative;
            z-index: 1;
        }

        .sidebar {
            min-height: calc(100vh - 120px);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            position: relative;
            overflow: hidden;
            border-radius: 0 28px 28px 0;
            box-shadow:
                0 32px 64px rgba(0, 0, 0, 0.15),
                0 16px 32px rgba(0, 0, 0, 0.1);
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 70% 70%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: sidebarShimmer 4s ease-in-out infinite;
        }

        @keyframes sidebarShimmer {

            0%,
            100% {
                transform: translateX(-100%) translateY(-100%) rotate(0deg);
            }

            50% {
                transform: translateX(0%) translateY(0%) rotate(180deg);
            }
        }

        .sidebar h5 {
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            font-weight: 800;
        }

        .sidebar .nav-link {
            position: relative;
            z-index: 1;
            color: rgba(255, 255, 255, 0.9);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 12px;
            margin-bottom: 8px;
            padding: 12px 16px;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(8px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .main-content {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(25px);
            border-radius: 28px 0 0 28px;
            box-shadow:
                0 32px 64px rgba(0, 0, 0, 0.15),
                0 16px 32px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.3);
            min-height: calc(100vh - 120px);
            position: relative;
            overflow: hidden;
        }

        .main-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: contentShimmer 4s ease-in-out infinite;
        }

        @keyframes contentShimmer {
            0% {
                left: -100%;
            }

            50% {
                left: 100%;
            }

            100% {
                left: 100%;
            }
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow:
                0 16px 32px rgba(0, 0, 0, 0.1),
                0 8px 16px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .stats-card.bg-primary::before {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        }

        .stats-card.bg-warning::before {
            background: linear-gradient(135deg, #ffc107 0%, #d39e00 100%);
        }

        .stats-card.bg-success::before {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        }

        .stats-card.bg-danger::before {
            background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
        }

        .stats-card:hover {
            transform: translateY(-8px);
            box-shadow:
                0 24px 48px rgba(0, 0, 0, 0.15),
                0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(25px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow:
                0 16px 32px rgba(0, 0, 0, 0.1),
                0 8px 16px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow:
                0 24px 48px rgba(0, 0, 0, 0.15),
                0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 20px 20px 0 0;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: headerGlow 3s ease-in-out infinite;
        }

        @keyframes headerGlow {

            0%,
            100% {
                transform: translateX(-100%);
            }

            50% {
                transform: translateX(100%);
            }
        }

        .card-header h5 {
            position: relative;
            z-index: 1;
            font-weight: 700;
            color: #2c3e50;
        }

        .status-badge {
            font-size: 0.8em;
            border-radius: 12px;
            padding: 6px 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-responsive {
            border-radius: 16px;
            overflow: hidden;
            box-shadow:
                0 8px 16px rgba(0, 0, 0, 0.1),
                0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .table {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }

        .table thead th {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            border: none;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 16px 12px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .table tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
            transform: scale(1.01);
        }

        .btn {
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            box-shadow: 0 8px 16px rgba(40, 167, 69, 0.3);
        }

        .btn-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            border: none;
        }

        .btn-info:hover {
            background: linear-gradient(135deg, #138496 0%, #17a2b8 100%);
            box-shadow: 0 8px 16px rgba(23, 162, 184, 0.3);
        }

        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            border: none;
            color: #212529;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #fd7e14 0%, #ffc107 100%);
            box-shadow: 0 8px 16px rgba(255, 193, 7, 0.3);
            color: #212529;
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333 0%, #dc3545 100%);
            box-shadow: 0 8px 16px rgba(220, 53, 69, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border: none;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #5a6268 0%, #6c757d 100%);
            box-shadow: 0 8px 16px rgba(108, 117, 125, 0.3);
        }

        .form-control,
        .form-select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 1);
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(25px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow:
                0 32px 64px rgba(0, 0, 0, 0.2),
                0 16px 32px rgba(0, 0, 0, 0.15);
        }

        .modal-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 20px 20px 0 0;
        }

        .modal-footer {
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 0 0 20px 20px;
        }

        .pagination .page-link {
            border-radius: 12px;
            margin: 0 4px;
            border: 2px solid #e9ecef;
            color: #667eea;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .pagination .page-link:hover {
            background: #667eea;
            border-color: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
        }

        /* Enhanced animations */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }

        .fade-in:nth-child(1) {
            animation-delay: 0.1s;
        }

        .fade-in:nth-child(2) {
            animation-delay: 0.2s;
        }

        .fade-in:nth-child(3) {
            animation-delay: 0.3s;
        }

        .fade-in:nth-child(4) {
            animation-delay: 0.4s;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .sidebar {
                border-radius: 0;
                min-height: auto;
            }

            .main-content {
                border-radius: 0;
                min-height: auto;
            }

            .stats-card {
                margin-bottom: 1rem;
            }
        }

        /* React Menu Styling */
        .logout-menu-container {
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .dropdown-menu.show {
            display: block;
            position: absolute;
            right: 0;
            top: 100%;
            min-width: 200px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .quick-actions {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }

        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-item.text-danger:hover {
            background-color: #f8d7da;
            color: #721c24 !important;
        }

        .dropdown-item.text-info:hover {
            background-color: #d1ecf1;
            color: #0c5460 !important;
        }

        .notification-container {
            max-width: 350px;
        }

        .notification-container .alert {
            margin-bottom: 10px;
            animation: slideInRight 0.3s ease-out;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Professional Action Buttons Styling */
        .btn-toolbar {
            gap: 0.25rem;
        }

        .btn-group-sm .btn {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 0.375rem;
            transition: all 0.2s ease-in-out;
        }

        .btn-outline-info:hover {
            background-color: #0dcaf0;
            border-color: #0dcaf0;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(13, 202, 240, 0.3);
        }

        .btn-outline-secondary:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(108, 117, 125, 0.3);
        }

        .btn-outline-warning:hover {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(255, 193, 7, 0.3);
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }

        /* Enhanced Dropdown Menu */
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            padding: 0;
            overflow: hidden;
            animation: dropdownFadeIn 0.2s ease-out;
        }

        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .dropdown-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 1px solid #dee2e6;
            font-size: 0.9rem;
            margin: 0;
        }

        .dropdown-item {
            border: none;
            transition: all 0.2s ease;
            font-size: 0.9rem;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            transform: translateX(5px);
        }

        .dropdown-item.border-bottom {
            border-bottom: 1px solid #f1f3f4 !important;
        }

        /* Status Badge Improvements */
        .status-badge {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Table Row Hover Effects */
        .table tbody tr:hover {
            background: rgba(102, 126, 234, 0.03);
            transform: scale(1.002);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        /* Tooltip Styling */
        .tooltip {
            font-size: 0.8rem;
        }

        .tooltip-inner {
            background-color: #2c3e50;
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
        }



        /* Bounce Animation for Download Icon */
        .bounce-icon {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-5px);
            }

            60% {
                transform: translateY(-3px);
            }
        }

        /* Pulse Animation for NEW Badge */
        .pulse-badge {
            animation: pulse 1.5s infinite;
            font-size: 0.7rem;
            font-weight: bold;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Enhanced Dropdown Menu */
        .dropdown-menu-enhanced {
            border: none;
            border-radius: 15px;
            padding: 15px;
            min-width: 320px;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            backdrop-filter: blur(10px);
        }

        .dropdown-menu-enhanced .dropdown-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }

        /* Enhanced Export Button Styling */
        .btn-gradient-export {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            padding: 12px 24px;
        }

        .btn-gradient-export:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-gradient-export:active {
            transform: translateY(0);
        }

        .btn-gradient-export::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-gradient-export:hover::before {
            left: 100%;
        }

        /* Export Section Card Styling */
        .export-section-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border: none;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            position: relative;
            overflow: hidden;
        }

        .export-section-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
            background-size: 200% 100%;
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }
            100% {
                background-position: 200% 0;
            }
        }

        .export-info h4 {
            font-weight: 700;
            color: #2c3e50;
        }

        .export-info p {
            font-size: 1rem;
            line-height: 1.6;
        }

        /* Export Buttons Container */
        .export-buttons-container {
            position: relative;
        }
        .export-item {
            padding: 0 !important;
            margin-bottom: 8px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .export-item:hover {
            background: none !important;
            transform: translateX(5px);
        }

        .export-card {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .export-item:hover .export-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-color: #dee2e6;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .export-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .excel-icon {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .pdf-icon {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
        }

        .filter-icon {
            background: linear-gradient(135deg, #6f42c1 0%, #e83e8c 100%);
            color: white;
        }

        .export-item:hover .export-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .export-content {
            flex: 1;
        }

        .export-title {
            font-weight: bold;
            color: #495057;
            font-size: 0.95rem;
            margin-bottom: 2px;
        }

        .export-desc {
            font-size: 0.8rem;
            color: #6c757d;
            line-height: 1.2;
        }

        .export-arrow {
            color: #adb5bd;
            transition: all 0.3s ease;
        }

        .export-item:hover .export-arrow {
            color: #495057;
            transform: translateX(3px);
        }

        /* Special Effects */
        .excel-item:hover .export-card {
            border-color: #28a745;
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        }

        .pdf-item:hover .export-card {
            border-color: #dc3545;
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        }

        .filter-item:hover .export-card {
            border-color: #6f42c1;
            background: linear-gradient(135deg, #e2d9f3 0%, #d1c4e9 100%);
        }

        /* Export Section Card Styling */
        .export-section-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border: none;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            position: relative;
            overflow: hidden;
        }

        .export-section-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #667eea 100%);
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        .export-info h4 {
            font-weight: 700;
            color: #2c3e50;
        }

        .export-info p {
            font-size: 1rem;
            line-height: 1.6;
        }

        /* Quick Export Buttons */
        .export-btn-quick {
            border-radius: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            min-width: 80px;
        }

        .export-btn-quick::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .export-btn-quick:hover::before {
            left: 100%;
        }

        .excel-quick {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }

        .excel-quick:hover {
            background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }

        .pdf-quick {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }

        .pdf-quick:hover {
            background: linear-gradient(135deg, #c82333 0%, #e8650e 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        }

        /* Export Buttons Container */
        .export-buttons-container {
            position: relative;
        }

        .export-buttons-container::before {
            content: '';
            position: absolute;
            top: -10px;
            right: -10px;
            width: 20px;
            height: 20px;
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            border-radius: 50%;
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from {
                box-shadow: 0 0 5px #ffd700, 0 0 10px #ffd700, 0 0 15px #ffd700;
            }

            to {
                box-shadow: 0 0 10px #ffd700, 0 0 20px #ffd700, 0 0 30px #ffd700;
            }
        }

        /* Enhanced Badge */
        .badge.bg-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .btn-toolbar {
                flex-direction: column;
                gap: 0.5rem;
            }

            .dropdown-menu {
                min-width: 250px !important;
            }

            .btn-group-sm .btn {
                padding: 0.5rem 1rem;
            }

            /* Export Section Mobile */
            .export-section-card .row {
                text-align: center;
            }

            .export-section-card .col-md-8,
            .export-section-card .col-md-4 {
                margin-bottom: 1rem;
            }

            .export-buttons-container .d-flex {
                justify-content: center;
            }

            .export-btn-quick {
                min-width: 100px;
            }

            .export-info h4 {
                font-size: 1.3rem;
            }

            .export-info p {
                font-size: 0.9rem;
            }

            .dropdown-menu-enhanced {
                min-width: 280px;
            }
        }
    </style>
</head>

<body>
    <!-- React Logout Menu Container -->
    <div id="react-logout-menu"
        data-user-type="admin"
        data-user-name="<?php echo htmlspecialchars($_SESSION['admin_username']); ?>">
    </div>

    <!-- React Notifications Container -->
    <div id="react-notifications"></div>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar text-white p-0">
                <div class="p-3">
                    <h5><i class="fas fa-flask me-2"></i>Lab Admin</h5>
                    <hr>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white active" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-white" href="statistics.php">
                                <i class="fas fa-chart-bar me-2"></i>Statistik
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="reset_password.php">
                                <i class="fas fa-key me-2"></i>Reset Password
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
            <div class="col-md-10 main-content">
                <div class="p-4" style="position: relative; z-index: 1;">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</h2>
                        <div class="text-muted">
                            Selamat datang, <?php echo $_SESSION['admin_username']; ?>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <?php
                        $stats_sql = "SELECT 
                            COUNT(*) as total,
                            SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
                            SUM(CASE WHEN status = 'Diterima' THEN 1 ELSE 0 END) as diterima,
                            SUM(CASE WHEN status = 'Ditolak' THEN 1 ELSE 0 END) as ditolak
                            FROM permintaan_lab";
                        $stats_result = $conn->query($stats_sql);
                        $stats = $stats_result->fetch_assoc();
                        ?>
                        <div class="col-md-3 fade-in">
                            <div class="card stats-card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4><?php echo $stats['total']; ?></h4>
                                            <p class="mb-0">Total Permintaan</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-file-alt fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 fade-in">
                            <div class="card stats-card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4><?php echo $stats['pending']; ?></h4>
                                            <p class="mb-0">Pending</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-clock fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 fade-in">
                            <div class="card stats-card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4><?php echo $stats['diterima']; ?></h4>
                                            <p class="mb-0">Diterima</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-check fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 fade-in">
                            <div class="card stats-card bg-danger text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4><?php echo $stats['ditolak']; ?></h4>
                                            <p class="mb-0">Ditolak</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-times fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter & Pencarian</h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label for="filter_date" class="form-label">Tanggal</label>
                                        <input type="date" class="form-control" id="filter_date" name="filter_date" value="<?php echo $filter_date; ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="filter_status" class="form-label">Status</label>
                                        <select class="form-select" id="filter_status" name="filter_status">
                                            <option value="">Semua Status</option>
                                            <option value="Pending" <?php echo $filter_status == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Diterima" <?php echo $filter_status == 'Diterima' ? 'selected' : ''; ?>>Diterima</option>
                                            <option value="Ditolak" <?php echo $filter_status == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="search" class="form-label">Pencarian</label>
                                        <input type="text" class="form-control" id="search" name="search" placeholder="Nama, email, atau penanggung jawab..." value="<?php echo $search; ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">&nbsp;</label>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search me-2"></i>Filter
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <a href="dashboard.php" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-times me-2"></i>Reset Filter
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Export Data Section -->
                    <div class="card mb-4 export-section-card">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="export-info">
                                        <h4 class="mb-2 text-primary">
                                            <i class="fas fa-download me-2 bounce-icon"></i>
                                            Export Data Permintaan
                                        </h4>
                                        <p class="mb-0 text-muted">
                                            Unduh data permintaan pemeriksaan dalam format Excel atau PDF untuk analisis dan laporan.
                                            <span class="badge bg-success ms-2">
                                                <i class="fas fa-check me-1"></i>
                                                Total: <?php echo $total_records; ?> record(s)
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <div class="export-buttons-container">
                                        <!-- Export Buttons -->
                                        <div class="d-flex gap-2 mb-3">
                                            <a href="export_excel.php?date_start=<?php echo $filter_date; ?>&status=<?php echo $filter_status; ?>"
                                                class="btn btn-success btn-lg">
                                                <i class="fas fa-file-excel me-2"></i>
                                                Excel
                                            </a>
                                            <a href="export_pdf.php?date_start=<?php echo $filter_date; ?>&status=<?php echo $filter_status; ?>"
                                                class="btn btn-danger btn-lg">
                                                <i class="fas fa-file-pdf me-2"></i>
                                                PDF
                                            </a>
                                        </div>

                                        <!-- Export dengan Filter Button -->
                                        <button class="btn btn-outline-primary btn-lg w-100" data-bs-toggle="modal" data-bs-target="#exportModal">
                                            <i class="fas fa-filter me-2"></i>
                                            <span class="fw-bold">Export dengan Filter</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-table me-2"></i>Data Permintaan Pemeriksaan</h5>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-info">Total: <?php echo $total_records; ?> record(s)</span>
                                <div class="dropdown">
                                    <button class="btn btn-success btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-download me-2"></i>Export
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="export_excel.php?date_start=<?php echo $filter_date; ?>&status=<?php echo $filter_status; ?>">
                                                <i class="fas fa-file-excel text-success me-2"></i>Export ke Excel
                                            </a></li>
                                        <li><a class="dropdown-item" href="export_pdf.php?date_start=<?php echo $filter_date; ?>&status=<?php echo $filter_status; ?>">
                                                <i class="fas fa-file-pdf text-danger me-2"></i>Export ke PDF
                                            </a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#exportModal">
                                                <i class="fas fa-calendar me-2"></i>Export dengan Filter
                                            </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Jenis Sampel</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($result->num_rows > 0): ?>
                                            <?php $no = $offset + 1; ?>
                                            <?php while ($row = $result->fetch_assoc()): ?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>
                                                    <td><?php echo format_date($row['tanggal']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['jenis_sampel']); ?></td>
                                                    <td>
                                                        <?php
                                                        $status_class = '';
                                                        switch ($row['status']) {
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
                                                        <span class="badge <?php echo $status_class; ?> status-badge">
                                                            <?php echo $row['status']; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-toolbar justify-content-center" role="toolbar">
                                                            <div class="btn-group btn-group-sm me-1" role="group">
                                                                <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-info" title="Lihat Detail" data-bs-toggle="tooltip">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                                <a href="uploads/<?php echo $row['file_ktp']; ?>" target="_blank" class="btn btn-outline-secondary" title="Download KTP" data-bs-toggle="tooltip">
                                                                    <i class="fas fa-download"></i>
                                                                </a>
                                                            </div>

                                                            <!-- Professional Status Change Menu -->
                                                            <div class="btn-group btn-group-sm me-1" role="group">
                                                                <button type="button" class="btn btn-outline-warning dropdown-toggle px-3" data-bs-toggle="dropdown" aria-expanded="false" title="Ubah Status" data-bs-toggle="tooltip">
                                                                    <i class="fas fa-edit me-1"></i><span class="d-none d-lg-inline">Status</span>
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 280px;">
                                                                    <li>
                                                                        <div class="dropdown-header bg-light text-dark fw-bold py-2">
                                                                            <i class="fas fa-clipboard-list me-2 text-primary"></i>Ubah Status Permintaan
                                                                        </div>
                                                                    </li>

                                                                    <li><a class="dropdown-item py-3 border-bottom" href="#" onclick="quickStatusChange(<?php echo $row['id']; ?>, 'Pending')" <?php echo $row['status'] == 'Pending' ? 'style="background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);"' : ''; ?>>
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="me-3">
                                                                                    <i class="fas fa-clock text-warning" style="font-size: 1.2rem; width: 20px;"></i>
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <div class="fw-semibold text-dark">Pending</div>
                                                                                    <small class="text-muted">Menunggu review admin</small>
                                                                                </div>
                                                                                <?php if ($row['status'] == 'Pending'): ?>
                                                                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                                                                <?php endif; ?>
                                                                            </div>
                                                                        </a></li>

                                                                    <li><a class="dropdown-item py-3 border-bottom" href="#" onclick="quickStatusChange(<?php echo $row['id']; ?>, 'Diterima')" <?php echo $row['status'] == 'Diterima' ? 'style="background: linear-gradient(135deg, #d1e7dd 0%, #a3d9a4 100%);"' : ''; ?>>
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="me-3">
                                                                                    <i class="fas fa-check-circle text-success" style="font-size: 1.2rem; width: 20px;"></i>
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <div class="fw-semibold text-dark">Diterima</div>
                                                                                    <small class="text-muted">Permintaan disetujui</small>
                                                                                </div>
                                                                                <?php if ($row['status'] == 'Diterima'): ?>
                                                                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                                                                <?php endif; ?>
                                                                            </div>
                                                                        </a></li>

                                                                    <li><a class="dropdown-item py-3 border-bottom" href="#" onclick="quickStatusChange(<?php echo $row['id']; ?>, 'Ditolak')" <?php echo $row['status'] == 'Ditolak' ? 'style="background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%);"' : ''; ?>>
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="me-3">
                                                                                    <i class="fas fa-times-circle text-danger" style="font-size: 1.2rem; width: 20px;"></i>
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <div class="fw-semibold text-dark">Ditolak</div>
                                                                                    <small class="text-muted">Permintaan tidak disetujui</small>
                                                                                </div>
                                                                                <?php if ($row['status'] == 'Ditolak'): ?>
                                                                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                                                                <?php endif; ?>
                                                                            </div>
                                                                        </a></li>

                                                                    <li><a class="dropdown-item py-3 text-primary bg-light" href="#" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $row['id']; ?>">
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="me-3">
                                                                                    <i class="fas fa-cogs text-primary" style="font-size: 1.2rem; width: 20px;"></i>
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <div class="fw-semibold">Advanced Edit</div>
                                                                                    <small class="text-muted">Edit dengan preview detail</small>
                                                                                </div>
                                                                                <i class="fas fa-external-link-alt ms-2"></i>
                                                                            </div>
                                                                        </a></li>
                                                                </ul>
                                                            </div>

                                                            <div class="btn-group btn-group-sm" role="group">
                                                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $row['id']; ?>" title="Hapus Data" data-bs-toggle="tooltip">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </div>
                                                        </div>

                                                        <!-- Status Modal -->
                                                        <div class="modal fade" id="statusModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="statusModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <div class="modal-header bg-warning text-dark">
                                                                        <h5 class="modal-title" id="statusModalLabel<?php echo $row['id']; ?>">
                                                                            <i class="fas fa-edit me-2"></i>Ubah Status - <?php echo htmlspecialchars($row['nama_pelanggan']); ?>
                                                                        </h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <form method="POST" id="statusForm<?php echo $row['id']; ?>">
                                                                        <div class="modal-body">
                                                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                                                                            <!-- Current Status Info -->
                                                                            <div class="alert alert-info">
                                                                                <i class="fas fa-info-circle me-2"></i>
                                                                                <strong>Status Saat Ini:</strong>
                                                                                <span class="badge <?php
                                                                                                    switch ($row['status']) {
                                                                                                        case 'Pending':
                                                                                                            echo 'bg-warning';
                                                                                                            break;
                                                                                                        case 'Diterima':
                                                                                                            echo 'bg-success';
                                                                                                            break;
                                                                                                        case 'Ditolak':
                                                                                                            echo 'bg-danger';
                                                                                                            break;
                                                                                                    }
                                                                                                    ?>"><?php echo $row['status']; ?></span>
                                                                            </div>

                                                                            <div class="mb-3">
                                                                                <label class="form-label fw-bold">
                                                                                    <i class="fas fa-clipboard-list me-2"></i>Pilih Status Baru
                                                                                </label>
                                                                                <select class="form-select form-select-lg" name="status" required onchange="updateStatusPreview(this, <?php echo $row['id']; ?>)">
                                                                                    <option value="">-- Pilih Status --</option>
                                                                                    <option value="Pending" <?php echo $row['status'] == 'Pending' ? 'selected' : ''; ?>>
                                                                                        🟡 Pending - Menunggu Review
                                                                                    </option>
                                                                                    <option value="Diterima" <?php echo $row['status'] == 'Diterima' ? 'selected' : ''; ?>>
                                                                                        🟢 Diterima - Permintaan Disetujui
                                                                                    </option>
                                                                                    <option value="Ditolak" <?php echo $row['status'] == 'Ditolak' ? 'selected' : ''; ?>>
                                                                                        🔴 Ditolak - Permintaan Tidak Disetujui
                                                                                    </option>
                                                                                </select>
                                                                            </div>

                                                                            <!-- Status Preview -->
                                                                            <div id="statusPreview<?php echo $row['id']; ?>" class="alert d-none">
                                                                                <i class="fas fa-eye me-2"></i>
                                                                                <strong>Preview:</strong> <span id="previewText<?php echo $row['id']; ?>"></span>
                                                                            </div>

                                                                            <!-- Email Notification Info -->
                                                                            <div class="alert alert-success">
                                                                                <i class="fas fa-envelope me-2"></i>
                                                                                <small>Email notifikasi akan dikirim ke: <strong><?php echo htmlspecialchars($row['email']); ?></strong></small>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                                <i class="fas fa-times me-2"></i>Batal
                                                                            </button>
                                                                            <button type="submit" name="update_status" class="btn btn-warning" id="submitBtn<?php echo $row['id']; ?>">
                                                                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Delete Modal -->
                                                        <div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <p>Apakah Anda yakin ingin menghapus data permintaan dari <strong><?php echo htmlspecialchars($row['nama_pelanggan']); ?></strong>?</p>
                                                                        <p class="text-danger"><small>Data yang dihapus tidak dapat dikembalikan.</small></p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                        <form method="POST" style="display: inline;">
                                                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                                            <button type="submit" name="delete_record" class="btn btn-danger">Hapus</button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center">Tidak ada data ditemukan</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <?php if ($total_pages > 1): ?>
                                <nav aria-label="Page navigation" class="mt-3">
                                    <ul class="pagination justify-content-center">
                                        <?php if ($current_page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $current_page - 1; ?>&filter_date=<?php echo $filter_date; ?>&filter_status=<?php echo $filter_status; ?>&search=<?php echo $search; ?>">Previous</a>
                                            </li>
                                        <?php endif; ?>

                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                            <li class="page-item <?php echo $i == $current_page ? 'active' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $i; ?>&filter_date=<?php echo $filter_date; ?>&filter_status=<?php echo $filter_status; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($current_page < $total_pages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $current_page + 1; ?>&filter_date=<?php echo $filter_date; ?>&filter_status=<?php echo $filter_status; ?>&search=<?php echo $search; ?>">Next</a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Export Data dengan Filter</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="exportForm" method="GET">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="export_date_start" class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="export_date_start" name="date_start">
                            </div>
                            <div class="col-md-6">
                                <label for="export_date_end" class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control" id="export_date_end" name="date_end">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="export_status" class="form-label">Status</label>
                                <select class="form-select" id="export_status" name="status">
                                    <option value="">Semua Status</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Diterima">Diterima</option>
                                    <option value="Ditolak">Ditolak</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="export_format" class="form-label">Format Export</label>
                                <select class="form-select" id="export_format" name="format" onchange="updateExportButton()">
                                    <option value="excel">📊 Excel (.xlsx)</option>
                                    <option value="pdf">📄 PDF (.pdf)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success" id="exportButton">
                            <i class="fas fa-file-excel me-2" id="exportIcon"></i>
                            <span id="exportText">Export Excel</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- React Components -->
    <script src="js/react-menu-simple.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#dataTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                },
                "pageLength": 10,
                "responsive": true,
                "order": [
                    [0, "desc"]
                ]
            });

            // Initialize Bootstrap tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl, {
                    delay: {
                        show: 500,
                        hide: 100
                    },
                    placement: 'top'
                });
            });

            // Enhanced dropdown animations
            $('.dropdown-toggle').on('show.bs.dropdown', function() {
                $(this).find('.dropdown-menu').addClass('animate__animated animate__fadeInUp animate__faster');
            });

            // Professional loading states for buttons
            $('.btn').on('click', function() {
                const btn = $(this);
                if (!btn.hasClass('dropdown-toggle') && !btn.hasClass('btn-close')) {
                    const originalText = btn.html();
                    btn.prop('disabled', true);
                    btn.html('<i class="fas fa-spinner fa-spin me-1"></i>Loading...');

                    setTimeout(function() {
                        btn.prop('disabled', false);
                        btn.html(originalText);
                    }, 2000);
                }
            });
        });

        // Enhanced Status Update Functions
        function updateStatusPreview(selectElement, recordId) {
            const selectedValue = selectElement.value;
            const previewDiv = document.getElementById('statusPreview' + recordId);
            const previewText = document.getElementById('previewText' + recordId);
            const submitBtn = document.getElementById('submitBtn' + recordId);

            if (selectedValue) {
                let message = '';
                let alertClass = '';

                switch (selectedValue) {
                    case 'Pending':
                        message = 'Status akan diubah menjadi PENDING - Permintaan sedang dalam review';
                        alertClass = 'alert-warning';
                        break;
                    case 'Diterima':
                        message = 'Status akan diubah menjadi DITERIMA - Email konfirmasi akan dikirim';
                        alertClass = 'alert-success';
                        break;
                    case 'Ditolak':
                        message = 'Status akan diubah menjadi DITOLAK - Email penolakan akan dikirim';
                        alertClass = 'alert-danger';
                        break;
                }

                previewDiv.className = 'alert ' + alertClass;
                previewText.textContent = message;
                previewDiv.classList.remove('d-none');
                submitBtn.disabled = false;
            } else {
                previewDiv.classList.add('d-none');
                submitBtn.disabled = true;
            }
        }

        // Enhanced form submission with loading state
        document.addEventListener('DOMContentLoaded', function() {
            // Show success/error messages from URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('success')) {
                if (window.showSuccess) {
                    showSuccess(decodeURIComponent(urlParams.get('success')));
                }
            }
            if (urlParams.get('error')) {
                if (window.showError) {
                    showError(decodeURIComponent(urlParams.get('error')));
                }
            }
            // Add event listeners to all status forms
            const statusForms = document.querySelectorAll('[id^="statusForm"]');
            statusForms.forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    const submitBtn = form.querySelector('[name="update_status"]');
                    const originalText = submitBtn.innerHTML;

                    // Show loading state
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
                    submitBtn.disabled = true;

                    // Show notification
                    if (window.showInfo) {
                        showInfo('Sedang memproses perubahan status...');
                    }

                    // Restore button after timeout (fallback)
                    setTimeout(function() {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }, 10000);
                });
            });

            // Add click event to edit buttons for better UX
            const editButtons = document.querySelectorAll('[data-bs-target^="#statusModal"]');
            editButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    if (window.showInfo) {
                        showInfo('Membuka form ubah status...');
                    }
                });
            });
        });

        // Enhanced quick status change functions
        function quickStatusChange(recordId, newStatus) {
            // Get status info for better UX
            const statusInfo = {
                'Pending': {
                    icon: '🟡',
                    color: '#ffc107',
                    message: 'Status akan diubah menjadi PENDING - Menunggu review admin'
                },
                'Diterima': {
                    icon: '🟢',
                    color: '#28a745',
                    message: 'Status akan diubah menjadi DITERIMA - Email konfirmasi akan dikirim'
                },
                'Ditolak': {
                    icon: '🔴',
                    color: '#dc3545',
                    message: 'Status akan diubah menjadi DITOLAK - Email penolakan akan dikirim'
                }
            };

            const info = statusInfo[newStatus];

            // Create professional confirmation dialog
            const confirmMessage = `
                ${info.icon} ${info.message}

                Apakah Anda yakin ingin melanjutkan?
            `;

            if (confirm(confirmMessage)) {
                // Show loading notification
                if (window.showInfo) {
                    showInfo(`Mengubah status menjadi ${newStatus}...`);
                }

                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="id" value="${recordId}">
                    <input type="hidden" name="status" value="${newStatus}">
                    <input type="hidden" name="update_status" value="1">
                `;
                document.body.appendChild(form);

                // Add visual feedback to the clicked button
                const clickedButton = event.target.closest('.dropdown-item');
                if (clickedButton) {
                    clickedButton.style.background = info.color;
                    clickedButton.style.color = 'white';
                    clickedButton.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i>Memproses...`;
                }

                form.submit();
            }
        }

        // Bulk status update (for future enhancement)
        function bulkStatusUpdate() {
            const checkedBoxes = document.querySelectorAll('input[name="selected_ids[]"]:checked');
            if (checkedBoxes.length === 0) {
                alert('Pilih minimal satu record untuk diupdate');
                return;
            }

            const newStatus = prompt('Masukkan status baru (Pending/Diterima/Ditolak):');
            if (newStatus && ['Pending', 'Diterima', 'Ditolak'].includes(newStatus)) {
                // Implementation for bulk update
                if (window.showInfo) {
                    showInfo('Fitur bulk update akan segera tersedia!');
                }
            }
        }

        // Export Functions
        function updateExportButton() {
            const formatSelect = document.getElementById('export_format');
            const exportIcon = document.getElementById('exportIcon');
            const exportText = document.getElementById('exportText');
            const exportForm = document.getElementById('exportForm');

            if (formatSelect.value === 'pdf') {
                exportIcon.className = 'fas fa-file-pdf text-danger me-2';
                exportText.textContent = 'Export PDF';
                exportForm.action = 'export_pdf.php';
            } else {
                exportIcon.className = 'fas fa-file-excel text-success me-2';
                exportText.textContent = 'Export Excel';
                exportForm.action = 'export_excel.php';
            }
        }

        // Initialize export form
        document.addEventListener('DOMContentLoaded', function() {
            updateExportButton();

            // Handle export form submission
            document.getElementById('exportForm').addEventListener('submit', function(e) {
                const format = document.getElementById('export_format').value;

                if (window.showInfo) {
                    if (format === 'pdf') {
                        showInfo('Generating PDF file...');
                    } else {
                        showInfo('Generating Excel file...');
                    }
                }
            });
        });

    </script>
</body>

</html>

<?php
$conn->close();
?>