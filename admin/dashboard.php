<?php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('admin');

$page_title = 'Dashboard Admin';

$total_camaba = fetchOne("SELECT COUNT(*) as total FROM biodata_camaba")['total'] ?? 0;
$total_verified = fetchOne("SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi = 'verified'")['total'] ?? 0;
$total_pending = fetchOne("SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi = 'pending'")['total'] ?? 0;
$total_lulus = fetchOne("SELECT COUNT(*) as total FROM hasil_ujian WHERE status = 'lulus'")['total'] ?? 0;
$total_daftar_ulang = fetchOne("SELECT COUNT(*) as total FROM daftar_ulang WHERE status = 'approved'")['total'] ?? 0;

$recent_camaba = fetchAll(
    "SELECT b.id, b.nama_lengkap, b.tanggal_daftar, b.status_verifikasi, u.email
     FROM biodata_camaba b
     JOIN users u ON b.user_id = u.id
     ORDER BY b.tanggal_daftar DESC LIMIT 5"
);

include 'includes/header.php';
include 'includes/admin_sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Dashboard Admin</h4>
        <div class="topbar-actions"><span class="text-muted"><?php echo date('l, d F Y'); ?></span></div>
    </div>
    <div class="content-area">
        <div class="welcome-card card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                        <p class="mb-0">Monitor sistem penerimaan mahasiswa baru secara real-time</p>
                    </div>
                    <div class="col-md-4 text-end"><i class="fas fa-chart-line fa-4x opacity-25"></i></div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Camaba</h6>
                        <h3><?php echo $total_camaba; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Terverifikasi</h6>
                        <h3><?php echo $total_verified; ?></h3>
                        <small class="text-muted"><?php echo $total_pending; ?> menunggu</small>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Lulus Ujian</h6>
                        <h3><?php echo $total_lulus; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Daftar Ulang</h6>
                        <h3><?php echo $total_daftar_ulang; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Pendaftar Terbaru</h5>
                <a href="data_camaba.php" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead> <tr><th>Nama</th><th>Email</th><th>Tanggal Daftar</th><th>Status</th><th>Aksi</th></tr> </thead>
                        <tbody>
                            <?php foreach ($recent_camaba as $c): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($c['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($c['email']); ?></td>
                                <td><?php echo formatTanggal($c['tanggal_daftar']); ?></td>
                                <td>
                                    <?php if ($c['status_verifikasi'] == 'verified'): ?>
                                        <span class="badge bg-success">Terverifikasi</span>
                                    <?php elseif ($c['status_verifikasi'] == 'pending'): ?>
                                        <span class="badge bg-warning">Menunggu</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td><a href="verifikasi_camaba.php?id=<?php echo $c['id']; ?>" class="btn btn-sm btn-primary">Verifikasi</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>