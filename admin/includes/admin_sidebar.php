<?php
// admin/includes/admin_sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);

// Notifikasi untuk verifikasi dan daftar ulang
$notif_verifikasi = fetchOne("SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi = 'pending'")['total'] ?? 0;
$notif_daftar_ulang = fetchOne("SELECT COUNT(*) as total FROM daftar_ulang WHERE status = 'pending'")['total'] ?? 0;

// Hitung camaba yang sudah terverifikasi, belum ujian, dan belum punya token aktif
$token_eligible = fetchOne(
    "SELECT COUNT(*) as total 
     FROM biodata_camaba b 
     WHERE b.status_verifikasi = 'verified' 
       AND NOT EXISTS (SELECT 1 FROM hasil_ujian WHERE biodata_id = b.id)
       AND NOT EXISTS (SELECT 1 FROM token_ujian WHERE biodata_id = b.id AND digunakan = '0')"
)['total'] ?? 0;
?>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="sidebar-brand">
            <i class="fas fa-user-shield me-2"></i>Admin PMB
        </a>
    </div>
    <div class="sidebar-user">
        <div class="avatar"><i class="fas fa-user-shield"></i></div>
        <h6><?php echo htmlspecialchars($_SESSION['username']); ?></h6>
        <small>Administrator</small>
        <div class="mt-2"><span class="badge bg-success">Online</span></div>
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="data_camaba.php" class="<?php echo $current_page == 'data_camaba.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Data Camaba</a></li>
        <li><a href="verifikasi_camaba.php" class="<?php echo $current_page == 'verifikasi_camaba.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-check"></i> Verifikasi
            <?php if ($notif_verifikasi > 0): ?>
                <span class="badge bg-danger ms-2"><?php echo $notif_verifikasi; ?></span>
            <?php endif; ?>
        </a></li>
        <li><a href="jurusan.php" class="<?php echo $current_page == 'jurusan.php' ? 'active' : ''; ?>"><i class="fas fa-graduation-cap"></i> Kelola Jurusan</a></li>
        <li><a href="mapel.php" class="<?php echo $current_page == 'mapel.php' ? 'active' : ''; ?>"><i class="fas fa-book"></i> Kelola Mapel</a></li>
        <li><a href="soal_ujian.php" class="<?php echo $current_page == 'soal_ujian.php' ? 'active' : ''; ?>"><i class="fas fa-question-circle"></i> Kelola Soal</a></li>
        <li><a href="token_ujian.php" class="<?php echo $current_page == 'token_ujian.php' ? 'active' : ''; ?>">
            <i class="fas fa-key"></i> Token Ujian
            <?php if ($token_eligible > 0): ?>
                <span class="badge bg-danger ms-2"><?php echo $token_eligible; ?></span>
            <?php endif; ?>
        </a></li>
        <li><a href="hasil_ujian.php" class="<?php echo $current_page == 'hasil_ujian.php' ? 'active' : ''; ?>"><i class="fas fa-chart-bar"></i> Hasil Ujian</a></li>
        <li><a href="daftar_ulang.php" class="<?php echo $current_page == 'daftar_ulang.php' ? 'active' : ''; ?>">
            <i class="fas fa-clipboard-check"></i> Daftar Ulang
            <?php if ($notif_daftar_ulang > 0): ?>
                <span class="badge bg-danger ms-2"><?php echo $notif_daftar_ulang; ?></span>
            <?php endif; ?>
        </a></li>
        <li><a href="pengumuman.php" class="<?php echo $current_page == 'pengumuman.php' ? 'active' : ''; ?>"><i class="fas fa-bullhorn"></i> Pengumuman</a></li>
        <li class="mt-3"><a href="../auth/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</aside>