<?php
// mahasiswa/pengumuman.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('mahasiswa');

$page_title = 'Pengumuman';

$pengumuman_list = fetchAll(
    "SELECT p.*, u.username as created_by_name 
     FROM pengumuman p 
     JOIN users u ON p.created_by = u.id 
     ORDER BY p.created_at DESC"
);

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Pengumuman</h4>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="content-area">
        <?php if (empty($pengumuman_list)): ?>
        <div class="card text-center py-5">
            <i class="fas fa-bullhorn fa-5x text-muted mb-4"></i>
            <h3>Belum Ada Pengumuman</h3>
            <p class="text-muted">Nantikan pengumuman terbaru dari kami.</p>
        </div>
        <?php else: ?>
        <div class="row">
            <?php foreach ($pengumuman_list as $p): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                        <span class="badge bg-<?php echo $p['tipe'] == 'penting' ? 'danger' : ($p['tipe'] == 'jadwal' ? 'info' : 'primary'); ?>"><?php echo ucfirst($p['tipe']); ?></span>
                        <small class="text-muted"><i class="fas fa-calendar me-1"></i><?php echo formatTanggal($p['created_at']); ?></small>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($p['judul']); ?></h5>
                        <p class="card-text"><?php echo nl2br(htmlspecialchars($p['isi'])); ?></p>
                    </div>
                    <div class="card-footer text-muted"><small><i class="fas fa-user me-1"></i>Oleh: <?php echo htmlspecialchars($p['created_by_name']); ?></small></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>