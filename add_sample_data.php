<?php
/**
 * Add Sample Data Script
 * Script untuk menambahkan data sample untuk testing
 */

require_once 'config/conn.php';

echo "<h1>🧪 Add Sample Data - Laboratorium</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .info { color: blue; background: #d1ecf1; padding: 10px; border-radius: 5px; margin: 10px 0; }
    .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 5px; }
</style>";

if (isset($_POST['add_sample'])) {
    // Sample data
    $sample_data = [
        [
            'email' => 'john.doe@email.com',
            'tanggal' => date('Y-m-d', strtotime('+3 days')),
            'nama_pelanggan' => 'John Doe',
            'alamat' => 'Jl. Merdeka No. 123, Jakarta Pusat',
            'penanggungjawab' => 'John Doe',
            'no_hp' => '081234567890',
            'file_ktp' => 'sample_ktp_1.pdf',
            'alamat_sampling' => 'Jl. Merdeka No. 123, Jakarta Pusat',
            'jenis_sampel' => 'Air minum',
            'jenis_sampel_lainnya' => '',
            'parameter_fisik' => 'Bau, Warna, TDS',
            'parameter_mikro' => 'E. Coli',
            'parameter_kimia' => 'pH, Sisa Chlor',
            'catatan' => 'Mohon diperiksa kualitas air sumur untuk konsumsi keluarga',
            'status' => 'Pending'
        ],
        [
            'email' => 'jane.smith@company.com',
            'tanggal' => date('Y-m-d', strtotime('+5 days')),
            'nama_pelanggan' => 'PT. Maju Jaya',
            'alamat' => 'Jl. Sudirman No. 456, Jakarta Selatan',
            'penanggungjawab' => 'Jane Smith',
            'no_hp' => '081987654321',
            'file_ktp' => 'sample_ktp_2.pdf',
            'alamat_sampling' => 'Pabrik PT. Maju Jaya, Bekasi',
            'jenis_sampel' => 'Air bersih',
            'jenis_sampel_lainnya' => '',
            'parameter_fisik' => 'Kekeruhan, Suhu, TDS',
            'parameter_mikro' => 'Total Bakteri Koliform',
            'parameter_kimia' => 'Arsen, Timbal, Kadmium, pH',
            'catatan' => 'Pemeriksaan rutin air untuk proses produksi',
            'status' => 'Diterima'
        ],
        [
            'email' => 'ahmad.budi@gmail.com',
            'tanggal' => date('Y-m-d', strtotime('+7 days')),
            'nama_pelanggan' => 'Ahmad Budi Santoso',
            'alamat' => 'Jl. Gatot Subroto No. 789, Bandung',
            'penanggungjawab' => 'Ahmad Budi Santoso',
            'no_hp' => '082345678901',
            'file_ktp' => 'sample_ktp_3.pdf',
            'alamat_sampling' => 'Perumahan Green Valley, Bandung',
            'jenis_sampel' => 'DAMIU',
            'jenis_sampel_lainnya' => '',
            'parameter_fisik' => 'Bau, Warna, Kekeruhan',
            'parameter_mikro' => 'E. Coli, Total Bakteri Koliform',
            'parameter_kimia' => 'Fluorida, Nitrit, Nitrat, Mangan, Besi',
            'catatan' => 'Air PDAM terasa aneh, mohon diperiksa kandungannya',
            'status' => 'Pending'
        ],
        [
            'email' => 'siti.nurhaliza@email.com',
            'tanggal' => date('Y-m-d', strtotime('+2 days')),
            'nama_pelanggan' => 'Siti Nurhaliza',
            'alamat' => 'Jl. Diponegoro No. 321, Surabaya',
            'penanggungjawab' => 'Siti Nurhaliza',
            'no_hp' => '083456789012',
            'file_ktp' => 'sample_ktp_4.pdf',
            'alamat_sampling' => 'Jl. Diponegoro No. 321, Surabaya',
            'jenis_sampel' => 'Lainnya',
            'jenis_sampel_lainnya' => 'Air kolam renang',
            'parameter_fisik' => 'Suhu, TDS, Kekeruhan',
            'parameter_mikro' => 'Total Bakteri Koliform',
            'parameter_kimia' => 'Sisa Chlor, pH',
            'catatan' => 'Pemeriksaan air kolam renang untuk memastikan aman untuk berenang',
            'status' => 'Ditolak'
        ],
        [
            'email' => 'rudi.hartono@perusahaan.co.id',
            'tanggal' => date('Y-m-d', strtotime('+10 days')),
            'nama_pelanggan' => 'CV. Berkah Mandiri',
            'alamat' => 'Jl. Ahmad Yani No. 654, Yogyakarta',
            'penanggungjawab' => 'Rudi Hartono',
            'no_hp' => '084567890123',
            'file_ktp' => 'sample_ktp_5.pdf',
            'alamat_sampling' => 'Pabrik CV. Berkah Mandiri, Sleman',
            'jenis_sampel' => 'Air bersih',
            'jenis_sampel_lainnya' => '',
            'parameter_fisik' => 'Bau, Warna, TDS, Kekeruhan, Suhu',
            'parameter_mikro' => 'E. Coli, Total Bakteri Koliform',
            'parameter_kimia' => 'Kromium 6, Aluminium, pH, Mangan',
            'catatan' => 'Pemeriksaan air limbah sebelum dibuang ke lingkungan',
            'status' => 'Diterima'
        ]
    ];

    $success_count = 0;
    $error_count = 0;

    foreach ($sample_data as $data) {
        $sql = "INSERT INTO permintaan_lab (email, tanggal, nama_pelanggan, alamat, penanggungjawab, no_hp, file_ktp, alamat_sampling, jenis_sampel, jenis_sampel_lainnya, parameter_fisik, parameter_mikro, parameter_kimia, catatan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssssssss", 
            $data['email'],
            $data['tanggal'],
            $data['nama_pelanggan'],
            $data['alamat'],
            $data['penanggungjawab'],
            $data['no_hp'],
            $data['file_ktp'],
            $data['alamat_sampling'],
            $data['jenis_sampel'],
            $data['jenis_sampel_lainnya'],
            $data['parameter_fisik'],
            $data['parameter_mikro'],
            $data['parameter_kimia'],
            $data['catatan'],
            $data['status']
        );
        
        if ($stmt->execute()) {
            $success_count++;
        } else {
            $error_count++;
        }
        $stmt->close();
    }

    if ($success_count > 0) {
        echo "<div class='success'>✅ Berhasil menambahkan $success_count data sample</div>";
    }
    if ($error_count > 0) {
        echo "<div class='error'>❌ Gagal menambahkan $error_count data</div>";
    }

    echo "<div class='info'>
        <h3>📊 Data Sample yang Ditambahkan:</h3>
        <ul>
            <li>John Doe - Air minum (Status: Pending)</li>
            <li>PT. Maju Jaya - Air bersih (Status: Diterima)</li>
            <li>Ahmad Budi Santoso - DAMIU (Status: Pending)</li>
            <li>Siti Nurhaliza - Air kolam renang (Status: Ditolak)</li>
            <li>CV. Berkah Mandiri - Air bersih (Status: Diterima)</li>
        </ul>
    </div>";

    echo "<div class='info'>
        <h3>🎯 Sekarang Anda dapat:</h3>
        <ul>
            <li><a href='dashboard.php' class='btn'>Lihat Dashboard Admin</a></li>
            <li><a href='statistics.php' class='btn'>Lihat Statistik</a></li>
            <li><a href='index.php' class='btn'>Test Form User</a></li>
        </ul>
    </div>";

} else {
    // Check existing data
    $count_result = $conn->query("SELECT COUNT(*) as count FROM permintaan_lab");
    $existing_count = $count_result->fetch_assoc()['count'];

    echo "<div class='info'>
        <h2>📊 Status Data Saat Ini</h2>
        <p>Jumlah data permintaan yang ada: <strong>$existing_count</strong></p>
    </div>";

    if ($existing_count > 0) {
        echo "<div class='info'>
            <p>⚠️ Sudah ada data dalam database. Menambahkan sample data akan menambah data yang sudah ada.</p>
        </div>";
    }

    echo "<div class='info'>
        <h2>🧪 Sample Data yang Akan Ditambahkan</h2>
        <p>Script ini akan menambahkan 5 data sample dengan berbagai status:</p>
        <ul>
            <li><strong>John Doe</strong> - Air minum (Pending)</li>
            <li><strong>PT. Maju Jaya</strong> - Air bersih (Diterima)</li>
            <li><strong>Ahmad Budi Santoso</strong> - DAMIU (Pending)</li>
            <li><strong>Siti Nurhaliza</strong> - Air kolam renang (Ditolak)</li>
            <li><strong>CV. Berkah Mandiri</strong> - Air bersih (Diterima)</li>
        </ul>
        <p>Data ini berguna untuk testing dashboard, statistik, dan fitur lainnya.</p>
    </div>";

    echo "<form method='POST'>
        <button type='submit' name='add_sample' class='btn' onclick='return confirm(\"Yakin ingin menambahkan sample data?\")'>
            🚀 Tambahkan Sample Data
        </button>
    </form>";

    echo "<div class='info'>
        <h3>⚠️ Catatan Penting:</h3>
        <ul>
            <li>File KTP dalam sample data adalah nama file dummy (tidak ada file fisik)</li>
            <li>Untuk testing upload, gunakan form user dengan file KTP asli</li>
            <li>Hapus script ini setelah selesai testing untuk keamanan</li>
        </ul>
    </div>";
}

echo "<div class='info'>
    <h3>🔗 Link Berguna:</h3>
    <a href='test_connection.php' class='btn'>Test Connection</a>
    <a href='dashboard.php' class='btn'>Dashboard Admin</a>
    <a href='index.php' class='btn'>Form User</a>
    <a href='login.php' class='btn'>Login Admin</a>
</div>";

$conn->close();
?>
