<?php
// mahasiswa/nilai.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('mahasiswa');

$page_title = 'Nilai Mahasiswa';

// Dummy data for demonstration (replace with database query later)
$nilai = [
    ['semester' => 1, 'kode' => 'MK001', 'mata_kuliah' => 'Pemrograman Web', 'sks' => 3, 'nilai_angka' => 85, 'nilai_huruf' => 'A'],
    ['semester' => 1, 'kode' => 'MK002', 'mata_kuliah' => 'Basis Data', 'sks' => 3, 'nilai_angka' => 78, 'nilai_huruf' => 'B'],
    ['semester' => 1, 'kode' => 'MK003', 'mata_kuliah' => 'Matematika Diskrit', 'sks' => 2, 'nilai_angka' => 92, 'nilai_huruf' => 'A'],
];

// Calculate IPK dummy
$total_sks = 0;
$total_nilai = 0;
foreach ($nilai as $n) {
    $bobot = match($n['nilai_huruf']) {
        'A' => 4, 'B' => 3, 'C' => 2, 'D' => 1, default => 0
    };
    $total_sks += $n['sks'];
    $total_nilai += $bobot * $n['sks'];
}
$ipk = $total_sks > 0 ? round($total_nilai / $total_sks, 2) : 0;

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Nilai Mahasiswa</h4>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="content-area">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Ringkasan Akademik</div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-6">
                        <h3>IPK</h3>
                        <h2 class="text-primary"><?php echo $ipk; ?></h2>
                    </div>
                    <div class="col-md-6">
                        <h3>Total SKS</h3>
                        <h2 class="text-success"><?php echo $total_sks; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Daftar Nilai per Semester</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                             <tr><th>Semester</th><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai Angka</th><th>Nilai Huruf</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($nilai as $n): ?>
                            <tr>
                                <td><?php echo $n['semester']; ?></td>
                                <td><?php echo $n['kode']; ?></td>
                                <td><?php echo $n['mata_kuliah']; ?></td>
                                <td><?php echo $n['sks']; ?></td>
                                <td><?php echo $n['nilai_angka']; ?></td>
                                <td><span class="badge bg-<?php echo $n['nilai_huruf'] == 'A' ? 'success' : ($n['nilai_huruf'] == 'B' ? 'info' : 'warning'); ?>"><?php echo $n['nilai_huruf']; ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-muted">
                * Data ini hanya contoh. Silakan hubungi bagian akademik jika ada pertanyaan.
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>