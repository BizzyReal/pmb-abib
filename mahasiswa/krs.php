<?php
// mahasiswa/krs.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('mahasiswa');
$page_title = 'KRS';
include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">KRS</h4>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="content-area">
        <div class="alert alert-info">Fitur KRS sedang dalam pengembangan. Silakan cek kembali nanti.</div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>