<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Pemeriksaan - Pendaftaran Online Laboratorium</title>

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

        .main-content {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <!-- React Notifications Container -->
    <div id="react-notifications"></div>
    <!-- Main Content Wrapper -->
    <div class="main-content">
        <div class="container-fluid bg-primary text-white py-3">
            <div class="container">
                <h1 class="text-center mb-0">
                    <i class="fas fa-flask me-2"></i>
                    PERMINTAAN PEMERIKSAAN - PENDAFTARAN ONLINE LABORATORIUM
                </h1>
            </div>
        </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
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
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Fisik</h6>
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
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Mikrobiologi</h6>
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
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Kimia</h6>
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
