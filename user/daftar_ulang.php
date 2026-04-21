<?php
// user/daftar_ulang.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('camaba');

$page_title = 'Daftar Ulang';

// Ambil data camaba dan jurusan
$camaba = fetchOne(
    "SELECT b.*, j.nama_jurusan, j.kode_jurusan, j.passing_grade 
     FROM biodata_camaba b 
     LEFT JOIN jurusan j ON b.jurusan_id = j.id 
     WHERE b.user_id = ?",
    [$_SESSION['user_id']]
);

// Ambil hasil ujian yang lulus
$hasil = fetchOne(
    "SELECT h.*, b.nama_lengkap, j.nama_jurusan, j.passing_grade 
     FROM hasil_ujian h 
     JOIN biodata_camaba b ON h.biodata_id = b.id 
     LEFT JOIN jurusan j ON h.jurusan_id = j.id 
     WHERE b.user_id = ? AND h.status = 'lulus' 
     ORDER BY h.waktu_mulai DESC LIMIT 1",
    [$_SESSION['user_id']]
);

// Cek apakah sudah daftar ulang
$daftar_ulang = fetchOne("SELECT * FROM daftar_ulang WHERE biodata_id = ?", [$camaba['id']]);

$show_form = false;
$warning_message = '';
$warning_title = '';

if ($camaba && $camaba['status_verifikasi'] == 'verified' && $hasil) {
    $show_form = true;
    $nilai = $hasil['nilai'] ?? 0;
    $passing_grade = $hasil['passing_grade'] ?? $camaba['passing_grade'] ?? 70;
} elseif (!$camaba || $camaba['status_verifikasi'] != 'verified') {
    $warning_title = '⛔ Biodata Belum Terverifikasi';
    $warning_message = 'Biodata Anda belum diverifikasi. Silakan lengkapi biodata dan tunggu verifikasi admin.';
} elseif (!$hasil) {
    $warning_title = '📝 Belum Lulus Ujian';
    $warning_message = 'Anda belum lulus ujian seleksi. Silakan ikuti ujian terlebih dahulu.';
}

// Proses submit daftar ulang
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $show_form && !$daftar_ulang) {
    $nim = generateNIM($camaba['kode_jurusan']);
    $insert = execute(
        "INSERT INTO daftar_ulang (biodata_id, nim, tanggal_daftar_ulang, status) VALUES (?, ?, NOW(), 'pending')",
        [$camaba['id'], $nim]
    );
    if ($insert) {
        setFlashMessage('success', "Pendaftaran ulang berhasil! NIM sementara: $nim");
        header("Location: daftar_ulang.php");
        exit();
    } else {
        $error = "Gagal melakukan daftar ulang.";
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Daftar Ulang</h4>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="content-area">
        <?php showFlashMessage(); ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($daftar_ulang): ?>
            <div class="card text-center">
                <div class="card-header bg-success text-white">Pendaftaran Ulang Berhasil</div>
                <div class="card-body">
                    <i class="fas fa-graduation-cap fa-5x text-success mb-4"></i>
                    <h3>Selamat!</h3>
                    <p>Anda telah berhasil melakukan pendaftaran ulang.</p>
                    <div class="bg-light p-4 rounded mb-4">
                        <div class="row">
                            <div class="col-md-6"><small>NIM Sementara</small><h2 class="text-primary mb-0"><?php echo $daftar_ulang['nim']; ?></h2></div>
                            <div class="col-md-6"><small>Status</small><h2><span class="badge bg-<?php echo $daftar_ulang['status'] == 'approved' ? 'success' : 'warning'; ?>"><?php echo strtoupper($daftar_ulang['status']); ?></span></h2></div>
                        </div>
                    </div>
                    <p class="text-muted"><i class="fas fa-calendar me-2"></i>Tanggal Daftar Ulang: <?php echo formatTanggal($daftar_ulang['tanggal_daftar_ulang'], true); ?></p>
                    <button class="btn btn-outline-primary me-2" onclick="window.print()">Cetak Bukti</button>
                    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        <?php elseif ($show_form): ?>
            <div class="card">
                <div class="card-header bg-primary text-white">Form Daftar Ulang</div>
                <div class="card-body">
                    <div class="alert alert-success mb-4">
                        <h6><i class="fas fa-trophy me-2"></i>Selamat! Anda Lulus Ujian Seleksi</h6>
                        <p>Nilai Anda: <strong><?php echo $nilai; ?></strong> (Passing Grade: <strong><?php echo $passing_grade; ?></strong>)</p>
                    </div>
                    <h6 class="border-bottom pb-2 mb-3">Data Diri</h6>
                    <table class="table table-borderless">
                         <tr><th width="30%">Nama Lengkap</th><td><?php echo htmlspecialchars($camaba['nama_lengkap']); ?></td></tr>
                         <tr><th>Jurusan</th><td><?php echo htmlspecialchars($camaba['nama_jurusan']); ?></td></tr>
                         <tr><th>Nilai Ujian</th><td><span class="badge bg-success fs-6"><?php echo $nilai; ?></span></td></tr>
                    </table>
                    <form method="POST" id="daftarUlangForm">
                        <div class="mb-4">
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="konfirmasi1" required><label for="konfirmasi1">Saya menyatakan bahwa data yang saya berikan adalah benar.</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="konfirmasi2" required><label for="konfirmasi2">Saya bersedia mengikuti peraturan kampus.</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="konfirmasi3" required><label for="konfirmasi3">Saya bersedia membayar biaya pendidikan sesuai ketentuan.</label></div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                            <button type="button" class="btn btn-success btn-lg" id="openConfirmModal">Kirim Pendaftaran Ulang</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="card text-center">
                <div class="card-header bg-warning text-dark">Akses Ditolak</div>
                <div class="card-body">
                    <i class="fas fa-exclamation-triangle fa-5x text-warning mb-4"></i>
                    <h4><?php echo $warning_title; ?></h4>
                    <p><?php echo $warning_message; ?></p>
                    <a href="dashboard.php" class="btn btn-primary">Kembali ke Dashboard</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Konfirmasi Daftar Ulang -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">Konfirmasi Daftar Ulang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin melakukan pendaftaran ulang? Data yang dikirim tidak dapat diubah.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="confirmSubmit">Ya, Kirim</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Peringatan Checkbox -->
<div class="modal fade" id="checkboxWarningModal" tabindex="-1" aria-labelledby="checkboxWarningLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="checkboxWarningLabel">Perhatian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Anda harus menyetujui semua pernyataan sebelum melanjutkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('openConfirmModal').addEventListener('click', function() {
    const check1 = document.getElementById('konfirmasi1').checked;
    const check2 = document.getElementById('konfirmasi2').checked;
    const check3 = document.getElementById('konfirmasi3').checked;
    if (!check1 || !check2 || !check3) {
        new bootstrap.Modal(document.getElementById('checkboxWarningModal')).show();
        return;
    }
    new bootstrap.Modal(document.getElementById('confirmModal')).show();
});

document.getElementById('confirmSubmit').addEventListener('click', function() {
    document.getElementById('daftarUlangForm').submit();
});
</script>

<?php include 'includes/footer.php'; ?>