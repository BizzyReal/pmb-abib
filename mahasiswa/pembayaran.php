<?php
// mahasiswa/pembayaran.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('mahasiswa');

$page_title = 'Pembayaran';

// Dummy data for payment history
$pembayaran = [
    ['tahun' => '2024/2025', 'semester' => 'Ganjil', 'tagihan' => 5000000, 'terbayar' => 5000000, 'status' => 'Lunas', 'tanggal' => '2024-08-15'],
    ['tahun' => '2024/2025', 'semester' => 'Genap', 'tagihan' => 5000000, 'terbayar' => 0, 'status' => 'Belum Lunas', 'tanggal' => null],
];

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Pembayaran UKT & Biaya Kuliah</h4>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="content-area">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Ringkasan Tagihan</div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-6">
                        <h5>Total Tagihan</h5>
                        <h3 class="text-danger">Rp <?php echo number_format(array_sum(array_column($pembayaran, 'tagihan')), 0, ',', '.'); ?></h3>
                    </div>
                    <div class="col-md-6">
                        <h5>Total Terbayar</h5>
                        <h3 class="text-success">Rp <?php echo number_format(array_sum(array_column($pembayaran, 'terbayar')), 0, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Riwayat Pembayaran</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                             <tr><th>Tahun Akademik</th><th>Semester</th><th>Tagihan</th><th>Terbayar</th><th>Status</th><th>Tanggal Bayar</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pembayaran as $p): ?>
                            <tr>
                                <td><?php echo $p['tahun']; ?></td>
                                <td><?php echo $p['semester']; ?></td>
                                <td>Rp <?php echo number_format($p['tagihan'], 0, ',', '.'); ?></td>
                                <td>Rp <?php echo number_format($p['terbayar'], 0, ',', '.'); ?></td>
                                <td><span class="badge bg-<?php echo $p['status'] == 'Lunas' ? 'success' : 'danger'; ?>"><?php echo $p['status']; ?></span></td>
                                <td><?php echo $p['tanggal'] ? date('d/m/Y', strtotime($p['tanggal'])) : '-'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <button class="btn btn-primary" onclick="alert('Fitur pembayaran online sedang dalam pengembangan.')">Bayar Sekarang</button>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>