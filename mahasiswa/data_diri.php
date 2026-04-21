<?php
// mahasiswa/data_diri.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('mahasiswa');

$page_title = 'Data Diri';

$mahasiswa = fetchOne("SELECT b.*, j.nama_jurusan FROM biodata_camaba b LEFT JOIN jurusan j ON b.jurusan_id = j.id WHERE b.user_id = ?", [$_SESSION['user_id']]);
$nim = fetchOne("SELECT nim FROM daftar_ulang WHERE biodata_id = ? AND status = 'approved'", [$mahasiswa['id']])['nim'] ?? '-';
$user = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Data Diri</h4>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="content-area">
        <div class="card">
            <div class="card-header bg-primary text-white">Data Diri Mahasiswa</div>
            <div class="card-body">
                <table class="table table-borderless">
                      <tr><th width="30%">NIM</th><td><?php echo $nim; ?></td></tr>
                      <tr><th>Nama Lengkap</th><td><?php echo htmlspecialchars($mahasiswa['nama_lengkap']); ?></td></tr>
                      <tr><th>NIK</th><td><?php echo $mahasiswa['nik'] ?? '-'; ?></td></tr>
                      <tr><th>Tempat, Tanggal Lahir</th><td><?php echo htmlspecialchars($mahasiswa['tempat_lahir'] ?? '-') . ', ' . ($mahasiswa['tanggal_lahir'] ? formatTanggal($mahasiswa['tanggal_lahir']) : '-'); ?></td></tr>
                      <tr><th>Jenis Kelamin</th><td><?php echo $mahasiswa['jenis_kelamin'] == 'L' ? 'Laki-laki' : ($mahasiswa['jenis_kelamin'] == 'P' ? 'Perempuan' : '-'); ?></td></tr>
                      <tr><th>No. HP</th><td><?php echo $mahasiswa['no_hp'] ?? '-'; ?></td></tr>
                      <tr><th>Alamat</th><td><?php echo nl2br(htmlspecialchars($mahasiswa['alamat'] ?? '-')); ?></td></tr>
                      <tr><th>Asal Sekolah</th><td><?php echo htmlspecialchars($mahasiswa['asal_sekolah'] ?? '-'); ?></td></tr>
                      <tr><th>Tahun Lulus</th><td><?php echo $mahasiswa['tahun_lulus'] ?? '-'; ?></td></tr>
                      <tr><th>Nama Orang Tua</th><td><?php echo htmlspecialchars($mahasiswa['nama_ortu'] ?? '-'); ?></td></tr>
                      <tr><th>Pekerjaan Orang Tua</th><td><?php echo htmlspecialchars($mahasiswa['pekerjaan_ortu'] ?? '-'); ?></td></tr>
                      <tr><th>Jurusan</th><td><?php echo htmlspecialchars($mahasiswa['nama_jurusan']); ?></td></tr>
                      <tr><th>Email</th><td><?php echo htmlspecialchars($user['email']); ?></td></tr>
                      <tr><th>Akun Dibuat</th><td><?php echo formatTanggal($user['created_at'], true); ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>