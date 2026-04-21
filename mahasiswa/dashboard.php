<?php
// mahasiswa/dashboard.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('mahasiswa');

$page_title = 'Dashboard Mahasiswa';

$user = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
$mahasiswa = fetchOne("SELECT b.*, j.nama_jurusan FROM biodata_camaba b LEFT JOIN jurusan j ON b.jurusan_id = j.id WHERE b.user_id = ?", [$_SESSION['user_id']]);
$nim = fetchOne("SELECT nim FROM daftar_ulang WHERE biodata_id = ? AND status = 'approved'", [$mahasiswa['id']])['nim'] ?? '-';

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Dashboard Mahasiswa</h4>
        <div class="topbar-actions">
            <span class="text-muted">Selamat datang, <strong><?php echo htmlspecialchars($mahasiswa['nama_lengkap'] ?? $user['username']); ?></strong>!</span>
        </div>
    </div>
    <div class="content-area">
        <div class="welcome-card card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2">Selamat Datang di Portal Mahasiswa!</h2>
                        <p class="mb-0 opacity-75">Anda telah resmi menjadi mahasiswa <?php echo $app_config['nama_universitas']; ?></p>
                        <p class="mt-2 mb-0">NIM: <strong><?php echo $nim; ?></strong></p>
                    </div>
                    <div class="col-md-4 text-end"><i class="fas fa-user-graduate fa-4x opacity-25"></i></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">Data Diri</div>
                    <div class="card-body">
                        <table class="table table-borderless">
                              <tr><th>NIM</th><td><?php echo $nim; ?>   </tr>
                              <tr><th>Nama Lengkap</th><td><?php echo htmlspecialchars($mahasiswa['nama_lengkap']); ?> </tr>
                              <tr><th>Jurusan</th><td><?php echo htmlspecialchars($mahasiswa['nama_jurusan']); ?> </tr>
                              <tr><th>Email</th><td><?php echo htmlspecialchars($user['email']); ?> </tr>
                          </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">Akses Cepat</div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="krs.php" class="btn btn-primary">KRS (Kartu Rencana Studi)</a>
                            <a href="nilai.php" class="btn btn-success">Lihat Nilai</a>
                            <a href="jadwal.php" class="btn btn-info">Jadwal Kuliah</a>
                            <a href="profil.php" class="btn btn-outline-secondary">Pengaturan Akun</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-2">
            <div class="card-header">Pengumuman Terbaru</div>
            <div class="card-body p-0">
                <?php
                $pengumuman = fetchAll("SELECT * FROM pengumuman ORDER BY created_at DESC LIMIT 3");
                if ($pengumuman):
                ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($pengumuman as $p): ?>
                    <div class="list-group-item">
                        <h6 class="mb-1"><?php echo htmlspecialchars($p['judul']); ?></h6>
                        <p class="mb-1 small text-muted"><?php echo substr(htmlspecialchars($p['isi']), 0, 100); ?>...</p>
                        <small class="text-muted"><?php echo formatTanggal($p['created_at']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p class="text-muted text-center py-3">Belum ada pengumuman</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>