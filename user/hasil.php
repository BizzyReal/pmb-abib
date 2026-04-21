<?php
// user/hasil.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('camaba');

$page_title = 'Hasil Ujian';

// Query dengan kolom eksplisit dan penanganan error
$hasil = fetchOne(
    "SELECT 
        h.id,
        h.biodata_id,
        h.jurusan_id,
        h.token_id,
        h.jumlah_soal,
        h.jawaban_benar,
        h.jawaban_salah,
        h.nilai,
        h.status,
        h.waktu_mulai,
        h.waktu_selesai,
        b.nama_lengkap,
        j.nama_jurusan,
        j.passing_grade
     FROM hasil_ujian h 
     INNER JOIN biodata_camaba b ON h.biodata_id = b.id 
     LEFT JOIN jurusan j ON h.jurusan_id = j.id 
     WHERE b.user_id = ? 
     ORDER BY h.waktu_mulai DESC LIMIT 1",
    [$_SESSION['user_id']]
);

// Jika belum ada hasil ujian
if (!$hasil) {
    include 'includes/header.php';
    include 'includes/sidebar.php';
    ?>
    <div class="main-content">
        <div class="topbar">
            <button class="btn-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <h4 class="topbar-title">Hasil Ujian</h4>
            <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
        </div>
        <div class="content-area">
            <div class="card text-center py-5">
                <i class="fas fa-file-alt fa-5x text-muted mb-4"></i>
                <h3>Belum Ada Hasil Ujian</h3>
                <p class="text-muted">Silakan ikuti ujian untuk melihat hasil.</p>
                <a href="ujian.php" class="btn btn-primary">Ikuti Ujian</a>
            </div>
        </div>
    </div>
    <?php include 'includes/footer.php'; exit();
}

// Pastikan semua kolom yang diperlukan ada (set default jika kosong)
$nilai = $hasil['nilai'] ?? 0;
$jawaban_benar = $hasil['jawaban_benar'] ?? 0;
$jawaban_salah = $hasil['jawaban_salah'] ?? 0;
$nama_lengkap = $hasil['nama_lengkap'] ?? 'Tidak tersedia';
$nama_jurusan = $hasil['nama_jurusan'] ?? 'Tidak tersedia';
$passing_grade = $hasil['passing_grade'] ?? 70;
$waktu_mulai = $hasil['waktu_mulai'] ?? date('Y-m-d H:i:s');
$waktu_selesai = $hasil['waktu_selesai'] ?? date('Y-m-d H:i:s');

$status = $hasil['status'] ?? 'tidak_lulus';
$status_class = $status == 'lulus' ? 'success' : 'danger';
$status_message = $status == 'lulus' ? 
    'Selamat! Anda dinyatakan lulus seleksi ujian.' : 
    'Maaf, Anda belum memenuhi passing grade yang ditentukan.';

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Hasil Ujian</h4>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="content-area">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">Hasil Ujian Seleksi</div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <?php if ($status == 'lulus'): ?>
                            <div class="p-4 bg-success text-white rounded">
                                <i class="fas fa-trophy fa-4x mb-3"></i>
                                <h2>SELAMAT!</h2>
                                <h4>Anda DINYATAKAN LULUS</h4>
                            </div>
                            <?php else: ?>
                            <div class="p-4 bg-danger text-white rounded">
                                <i class="fas fa-times-circle fa-4x mb-3"></i>
                                <h2>MAAF</h2>
                                <h4>Anda DINYATAKAN TIDAK LULUS</h4>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="row text-center mb-4">
                            <div class="col-md-4"><div class="p-3 bg-light rounded"><h2 class="text-primary mb-1"><?php echo $nilai; ?></h2><small>Nilai Total</small></div></div>
                            <div class="col-md-4"><div class="p-3 bg-light rounded"><h2 class="text-success mb-1"><?php echo $jawaban_benar; ?></h2><small>Jawaban Benar</small></div></div>
                            <div class="col-md-4"><div class="p-3 bg-light rounded"><h2 class="text-danger mb-1"><?php echo $jawaban_salah; ?></h2><small>Jawaban Salah</small></div></div>
                        </div>
                        <table class="table table-borderless">
                              <tr><th width="30%">Nama</th><td><?php echo htmlspecialchars($nama_lengkap); ?></td></tr>
                              <tr><th>Jurusan Pilihan</th><td><?php echo htmlspecialchars($nama_jurusan); ?></td></tr>
                              <tr><th>Passing Grade</th><td><?php echo $passing_grade; ?></td></tr>
                              <tr><th>Waktu Ujian</th><td><?php echo formatTanggal($waktu_mulai, true); ?> - <?php echo date('H:i', strtotime($waktu_selesai)); ?></td></tr>
                              <tr><th>Durasi</th><td><?php echo round((strtotime($waktu_selesai) - strtotime($waktu_mulai)) / 60, 0); ?> menit</td></tr>
                         </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">Informasi</div>
                    <div class="card-body">
                        <?php if ($status == 'lulus'): ?>
                        <div class="alert alert-success">Anda berhak melakukan daftar ulang. Silakan klik tombol di bawah.</div>
                        <a href="daftar_ulang.php" class="btn btn-success w-100">Daftar Ulang</a>
                        <?php else: ?>
                        <div class="alert alert-warning">Anda tidak lulus ujian. Silakan coba lagi di gelombang berikutnya.</div>
                        <?php endif; ?>
                        <hr>
                        <button class="btn btn-outline-primary w-100 mt-3" onclick="window.print()">Cetak Hasil Ujian</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>