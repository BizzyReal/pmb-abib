<?php
// mahasiswa/includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
require_once dirname(__DIR__) . '/../config/config.php';

$user = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
$mahasiswa = fetchOne("SELECT b.*, j.nama_jurusan FROM biodata_camaba b LEFT JOIN jurusan j ON b.jurusan_id = j.id WHERE b.user_id = ?", [$_SESSION['user_id']]);
$nim = fetchOne("SELECT nim FROM daftar_ulang WHERE biodata_id = ? AND status = 'approved'", [$mahasiswa['id']])['nim'] ?? '-';
?>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="sidebar-brand">
            <i class="fas fa-user-graduate me-2"></i>Portal Mahasiswa
        </a>
    </div>
    <div class="sidebar-user">
        <div class="avatar"><i class="fas fa-user"></i></div>
        <h6><?php echo htmlspecialchars($mahasiswa['nama_lengkap'] ?? $user['username']); ?></h6>
        <small class="text-white-50"><?php echo htmlspecialchars($mahasiswa['nama_jurusan'] ?? 'Mahasiswa'); ?></small>
        <div class="mt-2">
            <span class="badge bg-info">NIM: <?php echo $nim; ?></span>
        </div>
    </div>
    <ul class="sidebar-menu">
    <li><a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
    <li><a href="data_diri.php" class="<?php echo $current_page == 'data_diri.php' ? 'active' : ''; ?>"><i class="fas fa-user"></i> Data Diri</a></li>
    <li><a href="krs.php" class="<?php echo $current_page == 'krs.php' ? 'active' : ''; ?>"><i class="fas fa-book"></i> KRS</a></li>
    <li><a href="nilai.php" class="<?php echo $current_page == 'nilai.php' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Nilai</a></li>
    <li><a href="jadwal.php" class="<?php echo $current_page == 'jadwal.php' ? 'active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Jadwal Kuliah</a></li>
    <li><a href="pembayaran.php" class="<?php echo $current_page == 'pembayaran.php' ? 'active' : ''; ?>"><i class="fas fa-credit-card"></i> Pembayaran</a></li>
    <li><a href="pengumuman.php" class="<?php echo $current_page == 'pengumuman.php' ? 'active' : ''; ?>"><i class="fas fa-bullhorn"></i> Pengumuman</a></li>
    <li><a href="profil.php" class="<?php echo $current_page == 'profil.php' ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Pengaturan Akun</a></li>
    <li class="mt-3"><a href="../auth/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</aside>