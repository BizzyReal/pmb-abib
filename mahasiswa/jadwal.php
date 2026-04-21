<?php
// mahasiswa/jadwal.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('mahasiswa');

$page_title = 'Jadwal Kuliah';

// Dummy jadwal (will be replaced by actual data from database)
$jadwal = [
    ['hari' => 'Senin', 'jam' => '08:00-10:00', 'kode' => 'MK001', 'mata_kuliah' => 'Pemrograman Web', 'ruang' => 'A101', 'dosen' => 'Dr. Ahmad'],
    ['hari' => 'Senin', 'jam' => '10:00-12:00', 'kode' => 'MK002', 'mata_kuliah' => 'Basis Data', 'ruang' => 'A102', 'dosen' => 'Dr. Siti'],
    ['hari' => 'Selasa', 'jam' => '08:00-10:00', 'kode' => 'MK003', 'mata_kuliah' => 'Matematika Diskrit', 'ruang' => 'B201', 'dosen' => 'Prof. Budi'],
    ['hari' => 'Rabu', 'jam' => '13:00-15:00', 'kode' => 'MK004', 'mata_kuliah' => 'Algoritma', 'ruang' => 'C301', 'dosen' => 'Dr. Dewi'],
];

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Jadwal Kuliah</h4>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="content-area">
        <div class="card">
            <div class="card-header bg-primary text-white">Jadwal Perkuliahan Semester Ini</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                             <tr><th>Hari</th><th>Jam</th><th>Kode MK</th><th>Mata Kuliah</th><th>Ruang</th><th>Dosen</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jadwal as $j): ?>
                            <tr>
                                <td><?php echo $j['hari']; ?></td>
                                <td><?php echo $j['jam']; ?></td>
                                <td><?php echo $j['kode']; ?></td>
                                <td><?php echo $j['mata_kuliah']; ?></td>
                                <td><?php echo $j['ruang']; ?></td>
                                <td><?php echo $j['dosen']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-muted">
                * Jadwal ini hanya contoh. Jadwal resmi akan diinformasikan lebih lanjut.
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>