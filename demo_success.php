<?php
/**
 * Demo Success Page
 * Contoh tampilan halaman success setelah submit permintaan
 */

// Simulasi data success
$success = true;
$id_permintaan = 123;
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
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
