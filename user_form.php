<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Portal - Form Permintaan Pemeriksaan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">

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
        
        .main-content {
            position: relative;
            z-index: 1;
            margin-top: 0;
        }
        
        .header-section {
            background: linear-gradient(135deg, #28a745 0%, #20c997 50%, #17a2b8 100%);
            position: relative;
            overflow: hidden;
        }
        
        .header-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 30% 30%, rgba(255,255,255,0.15) 0%, transparent 50%),
                radial-gradient(circle at 70% 70%, rgba(255,255,255,0.1) 0%, transparent 50%);
            animation: headerShimmer 4s ease-in-out infinite;
        }
        
        @keyframes headerShimmer {
            0%, 100% { transform: translateX(-100%) translateY(-100%) rotate(0deg); }
            50% { transform: translateX(0%) translateY(0%) rotate(180deg); }
        }
        
        .header-section h1 {
            position: relative;
            z-index: 1;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        
        .header-section p {
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            font-weight: 500;
        }
        
        .back-button {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            padding: 12px 24px;
            color: #2c3e50;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            box-shadow: 
                0 8px 16px rgba(0, 0, 0, 0.1),
                0 4px 8px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }
        
        .back-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .back-button:hover::before {
            left: 100%;
        }
        
        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            color: #2c3e50;
            transform: translateY(-2px) scale(1.02);
            box-shadow: 
                0 12px 24px rgba(0, 0, 0, 0.15),
                0 6px 12px rgba(0, 0, 0, 0.1);
            text-decoration: none;
        }
        
        .form-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(25px);
            border-radius: 28px;
            box-shadow: 
                0 32px 64px rgba(0, 0, 0, 0.15),
                0 16px 32px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            position: relative;
        }
        
        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: cardShimmer 4s ease-in-out infinite;
        }
        
        @keyframes cardShimmer {
            0% { left: -100%; }
            50% { left: 100%; }
            100% { left: 100%; }
        }
        
        .card-header {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 50%, #0c5460 100%);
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
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: headerGlow 3s ease-in-out infinite;
        }
        
        @keyframes headerGlow {
            0%, 100% { transform: translateX(-100%); }
            50% { transform: translateX(100%); }
        }
        
        .card-header h4 {
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            font-weight: 700;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 14px;
            padding: 16px 20px;
            font-size: 1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }
        
        .form-control:focus {
            border-color: #17a2b8;
            box-shadow: 
                0 0 0 4px rgba(23, 162, 184, 0.15),
                0 8px 16px rgba(23, 162, 184, 0.1);
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 1);
        }
        
        .form-control:hover {
            border-color: #bbb;
            transform: translateY(-1px);
        }
        
        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .parameter-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 
                0 16px 32px rgba(0, 0, 0, 0.08),
                0 8px 16px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .parameter-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, #17a2b8 0%, #138496 50%, #0c5460 100%);
        }
        
        .parameter-card:hover {
            transform: translateY(-4px);
            box-shadow: 
                0 24px 48px rgba(0, 0, 0, 0.12),
                0 12px 24px rgba(0, 0, 0, 0.08);
        }
        
        .parameter-card .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #495057;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .parameter-card .card-header h6 {
            font-weight: 700;
            margin: 0;
            color: #2c3e50;
        }
        
        .form-check {
            margin-bottom: 12px;
            padding-left: 2rem;
        }
        
        .form-check-input {
            width: 1.2em;
            height: 1.2em;
            margin-left: -2rem;
            border: 2px solid #dee2e6;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .form-check-input:checked {
            background-color: #17a2b8;
            border-color: #17a2b8;
            box-shadow: 0 0 0 3px rgba(23, 162, 184, 0.2);
        }
        
        .form-check-input:focus {
            border-color: #17a2b8;
            box-shadow: 0 0 0 3px rgba(23, 162, 184, 0.15);
        }
        
        .form-check-label {
            font-weight: 500;
            color: #495057;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .form-check-input:checked + .form-check-label {
            color: #17a2b8;
            font-weight: 600;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #28a745 0%, #20c997 50%, #17a2b8 100%);
            border: none;
            border-radius: 14px;
            padding: 16px 32px;
            font-size: 1.1rem;
            font-weight: 700;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #17a2b8 0%, #20c997 50%, #28a745 100%);
            transform: translateY(-3px);
            box-shadow: 
                0 20px 40px rgba(40, 167, 69, 0.4),
                0 10px 20px rgba(23, 162, 184, 0.3);
        }
        
        .btn-primary:active {
            transform: translateY(-1px) scale(0.98);
        }
        
        .form-text {
            color: #6c757d;
            font-size: 0.875rem;
            margin-top: 4px;
            font-weight: 500;
        }
        
        .text-danger {
            color: #dc3545 !important;
            font-weight: 600;
        }
        
        footer {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            position: relative;
            overflow: hidden;
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        }
        
        /* Responsive improvements */
        @media (max-width: 768px) {
            .form-card {
                border-radius: 20px;
                margin: 1rem;
            }
            
            .card-header {
                padding: 1.5rem;
            }
            
            .card-body {
                padding: 2rem 1.5rem;
            }
            
            .parameter-card {
                margin-bottom: 1.5rem;
            }
        }
        
        /* Animation for form elements */
        .form-group {
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        .form-group:nth-child(5) { animation-delay: 0.5s; }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Enhanced radio button styling */
        .form-check-input[type="radio"] {
            border-radius: 50%;
        }
        
        .form-check-input[type="radio"]:checked {
            background-image: radial-gradient(circle, #17a2b8 40%, transparent 40%);
        }
        
        /* Professional loading state */
        .btn-primary.loading {
            pointer-events: none;
            opacity: 0.8;
        }
        
        .btn-primary.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        @keyframes spin {
            0% { transform: translateY(-50%) rotate(0deg); }
            100% { transform: translateY(-50%) rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- React Notifications Container -->
    <div id="react-notifications"></div>
    <!-- Back to Home Button -->
    <div class="position-absolute" style="top: 20px; left: 20px; z-index: 1000;">
        <a href="home.php" class="back-button">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Home
        </a>
    </div>

    <!-- Main Content Wrapper -->
    <div class="main-content">
        <div class="container-fluid header-section text-white py-4">
            <div class="container">
                <h1 class="text-center mb-0">
                    <i class="fas fa-user-circle me-3"></i>
                    USER PORTAL - FORM PERMINTAAN PEMERIKSAAN
                </h1>
                <p class="text-center mt-3 mb-0 fs-5">
                    <i class="fas fa-file-alt me-2"></i>
                    Ajukan Permintaan Pemeriksaan Air dengan Mudah
                </p>
            </div>
        </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card form-card shadow-lg">
                    <div class="card-header text-white">
                        <h4 class="mb-0"><i class="fas fa-file-alt me-2"></i>Formulir Permintaan Pemeriksaan</h4>
                    </div>
                    <div class="card-body">
                        <form id="permintaanForm" action="submit.php" method="POST" enctype="multipart/form-data">
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div class="form-text">Email akan digunakan untuk konfirmasi dan komunikasi</div>
                            </div>

                            <!-- Tanggal Pemeriksaan -->
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal Pemeriksaan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                            </div>

                            <!-- Nama Pelanggan -->
                            <div class="mb-3">
                                <label for="nama_pelanggan" class="form-label">Nama Pelanggan (Perorangan/Instansi) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
                            </div>

                            <!-- Alamat Pelanggan -->
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat Pelanggan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                            </div>

                            <!-- Nama Penanggung Jawab -->
                            <div class="mb-3">
                                <label for="penanggungjawab" class="form-label">Nama Penanggung Jawab <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="penanggungjawab" name="penanggungjawab" required>
                            </div>

                            <!-- Upload KTP -->
                            <div class="mb-3">
                                <label for="file_ktp" class="form-label">Upload KTP <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="file_ktp" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png" required>
                                <div class="form-text">Format: PDF, JPG, PNG. Maksimal 10MB</div>
                            </div>

                            <!-- Alamat Tempat Sampling -->
                            <div class="mb-3">
                                <label for="alamat_sampling" class="form-label">Alamat Tempat Sampling <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="alamat_sampling" name="alamat_sampling" rows="3" required></textarea>
                            </div>

                            <!-- No HP -->
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">No. HP Aktif (WA) <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="no_hp" name="no_hp" required>
                                <div class="form-text">Contoh: 08123456789</div>
                            </div>

                            <!-- Jenis Sampel -->
                            <div class="mb-3">
                                <label class="form-label">Jenis Sampel <span class="text-danger">*</span></label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="jenis_sampel" id="air_minum" value="Air minum" required>
                                            <label class="form-check-label" for="air_minum">Air minum</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="jenis_sampel" id="damiu" value="DAMIU" required>
                                            <label class="form-check-label" for="damiu">DAMIU</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="jenis_sampel" id="air_bersih" value="Air bersih" required>
                                            <label class="form-check-label" for="air_bersih">Air bersih</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="jenis_sampel" id="lainnya" value="Lainnya" required>
                                            <label class="form-check-label" for="lainnya">Lainnya</label>
                                        </div>
                                    </div>

                            <!-- Parameter Pemeriksaan -->
                            <div class="mb-4">
                                <label class="form-label">Parameter Pemeriksaan <span class="text-danger">*</span></label>

                                <!-- Parameter Fisik -->
                                <div class="card parameter-card mb-3">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-eye me-2"></i>Fisik</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_fisik[]" value="Bau" id="bau">
                                                    <label class="form-check-label" for="bau">Bau</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_fisik[]" value="Warna" id="warna">
                                                    <label class="form-check-label" for="warna">Warna</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_fisik[]" value="TDS" id="tds">
                                                    <label class="form-check-label" for="tds">TDS</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_fisik[]" value="Kekeruhan" id="kekeruhan">
                                                    <label class="form-check-label" for="kekeruhan">Kekeruhan</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_fisik[]" value="Suhu" id="suhu">
                                                    <label class="form-check-label" for="suhu">Suhu</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Parameter Mikrobiologi -->
                                <div class="card parameter-card mb-3">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-microscope me-2"></i>Mikrobiologi</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_mikro[]" value="E. Coli" id="ecoli">
                                                    <label class="form-check-label" for="ecoli">E. Coli</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_mikro[]" value="Total Bakteri Koliform" id="koliform">
                                                    <label class="form-check-label" for="koliform">Total Bakteri Koliform</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Parameter Kimia -->
                                <div class="card parameter-card mb-3">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-flask me-2"></i>Kimia</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Sisa Chlor" id="chlor">
                                                    <label class="form-check-label" for="chlor">Sisa Chlor</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Arsen" id="arsen">
                                                    <label class="form-check-label" for="arsen">Arsen</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Fluorida" id="fluorida">
                                                    <label class="form-check-label" for="fluorida">Fluorida</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Kromium 6" id="kromium">
                                                    <label class="form-check-label" for="kromium">Kromium 6</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Kadmium" id="kadmium">
                                                    <label class="form-check-label" for="kadmium">Kadmium</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Nitrit" id="nitrit">
                                                    <label class="form-check-label" for="nitrit">Nitrit</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Nitrat" id="nitrat">
                                                    <label class="form-check-label" for="nitrat">Nitrat</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="pH" id="ph">
                                                    <label class="form-check-label" for="ph">pH</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Mangan" id="mangan">
                                                    <label class="form-check-label" for="mangan">Mangan</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Besi" id="besi">
                                                    <label class="form-check-label" for="besi">Besi</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Aluminium" id="aluminium">
                                                    <label class="form-check-label" for="aluminium">Aluminium</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="parameter_kimia[]" value="Timbal" id="timbal">
                                                    <label class="form-check-label" for="timbal">Timbal</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Catatan -->
                            <div class="mb-3">
                                <label for="catatan" class="form-label">Catatan / Konsultasi tentang air</label>
                                <textarea class="form-control" id="catatan" name="catatan" rows="4" placeholder="Tuliskan catatan atau konsultasi Anda tentang air yang akan diperiksa..."></textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Permintaan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2024 Laboratorium Pemeriksaan Air. All rights reserved.</p>
        </div>
    </footer>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- React Components -->
    <script src="js/react-menu-simple.js"></script>

    <!-- Custom JS -->
    <script src="js/script.js"></script>

    <script>
        // Global notification functions
        window.showSuccess = function(message) {
            if (window.showNotification) {
                window.showNotification(message, 'success');
            }
        };

        window.showError = function(message) {
            if (window.showNotification) {
                window.showNotification(message, 'danger');
            }
        };

        window.showInfo = function(message) {
            if (window.showNotification) {
                window.showNotification(message, 'info');
            }
        };

        window.showWarning = function(message) {
            if (window.showNotification) {
                window.showNotification(message, 'warning');
            }
        };

        // Auto-show notifications based on URL parameters
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('success')) {
                showSuccess(decodeURIComponent(urlParams.get('success')));
            }

            if (urlParams.get('error')) {
                showError(decodeURIComponent(urlParams.get('error')));
            }

            if (urlParams.get('info')) {
                showInfo(decodeURIComponent(urlParams.get('info')));
            }

            if (urlParams.get('warning')) {
                showWarning(decodeURIComponent(urlParams.get('warning')));
            }
        });
    </script>
</body>
</html>
                                </div>
                                <div class="mt-2" id="jenis_lainnya_container" style="display: none;">
                                    <input type="text" class="form-control" id="jenis_sampel_lainnya" name="jenis_sampel_lainnya" placeholder="Sebutkan jenis sampel lainnya...">
                                </div>
                            </div>
