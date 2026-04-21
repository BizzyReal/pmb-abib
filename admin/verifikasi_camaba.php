<?php
// admin/verifikasi_camaba.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('admin');

$page_title = 'Verifikasi Camaba';

// Proses verifikasi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['verify'])) {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    if (in_array($status, ['verified', 'rejected'])) {
        execute(
            "UPDATE biodata_camaba SET status_verifikasi = ?, verified_at = NOW(), verified_by = ? WHERE id = ?",
            [$status, $_SESSION['user_id'], $id]
        );
        setFlashMessage('success', 'Verifikasi berhasil diproses!');
        header("Location: verifikasi_camaba.php");
        exit();
    }
}

$pending_list = fetchAll(
    "SELECT bc.*, u.email, u.username, j.nama_jurusan
     FROM biodata_camaba bc
     JOIN users u ON bc.user_id = u.id
     LEFT JOIN jurusan j ON bc.jurusan_id = j.id
     WHERE bc.status_verifikasi = 'pending'
     ORDER BY bc.tanggal_daftar DESC"
);
$total_pending = count($pending_list);

$today_verified = fetchOne("SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi = 'verified' AND DATE(verified_at) = CURDATE()")['total'] ?? 0;
$today_rejected = fetchOne("SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi = 'rejected' AND DATE(verified_at) = CURDATE()")['total'] ?? 0;

$history = fetchAll(
    "SELECT c.nama_lengkap, c.status_verifikasi, c.verified_at
     FROM biodata_camaba c
     WHERE DATE(c.verified_at) = CURDATE()
     ORDER BY c.verified_at DESC LIMIT 10"
);

include 'includes/header.php';
include 'includes/admin_sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Verifikasi Calon Mahasiswa</h4>
    </div>
    <div class="content-area">
        <?php showFlashMessage(); ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1">Verifikasi Calon Mahasiswa</h2>
                <p class="text-muted mb-0">Verifikasi data pendaftar baru</p>
            </div>
            <div class="badge bg-warning"><i class="fas fa-clock me-2"></i> <?php echo $total_pending; ?> Menunggu</div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Menunggu Verifikasi</h6>
                        <h3><?php echo $total_pending; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Terverifikasi Hari Ini</h6>
                        <h3><?php echo $today_verified; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Ditolak Hari Ini</h6>
                        <h3><?php echo $today_rejected; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Data yang Perlu Diverifikasi</h5>
            </div>
            <div class="card-body p-0">
                <?php if ($total_pending > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($pending_list as $row): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-warning text-white me-3 rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                            <?php echo strtoupper(substr($row['nama_lengkap'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <h6 class="mb-0"><?php echo htmlspecialchars($row['nama_lengkap']); ?></h6>
                                            <small class="text-muted">NIK: <?php echo $row['nik'] ?? '-'; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo formatTanggal($row['tanggal_daftar']); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['id']; ?>">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                        <button class="btn btn-success" onclick="showConfirm(<?php echo $row['id']; ?>, 'verified')">
                                            <i class="fas fa-check me-1"></i> Setujui
                                        </button>
                                        <button class="btn btn-danger" onclick="showConfirm(<?php echo $row['id']; ?>, 'rejected')">
                                            <i class="fas fa-times me-1"></i> Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Detail Biodata -->
                            <div class="modal fade" id="detailModal<?php echo $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Biodata Camaba</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($row['nama_lengkap']); ?></p>
                                                    <p><strong>NIK:</strong> <?php echo htmlspecialchars($row['nik'] ?? '-'); ?></p>
                                                    <p><strong>Tempat Lahir:</strong> <?php echo htmlspecialchars($row['tempat_lahir'] ?? '-'); ?></p>
                                                    <p><strong>Tanggal Lahir:</strong> <?php echo $row['tanggal_lahir'] ? formatTanggal($row['tanggal_lahir']) : '-'; ?></p>
                                                    <p><strong>Jenis Kelamin:</strong> <?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : ($row['jenis_kelamin'] == 'P' ? 'Perempuan' : '-'); ?></p>
                                                    <p><strong>No. HP:</strong> <?php echo htmlspecialchars($row['no_hp'] ?? '-'); ?></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($row['alamat'] ?? '-')); ?></p>
                                                    <p><strong>Asal Sekolah:</strong> <?php echo htmlspecialchars($row['asal_sekolah'] ?? '-'); ?></p>
                                                    <p><strong>Tahun Lulus:</strong> <?php echo htmlspecialchars($row['tahun_lulus'] ?? '-'); ?></p>
                                                    <p><strong>Nama Orang Tua:</strong> <?php echo htmlspecialchars($row['nama_ortu'] ?? '-'); ?></p>
                                                    <p><strong>Pekerjaan Orang Tua:</strong> <?php echo htmlspecialchars($row['pekerjaan_ortu'] ?? '-'); ?></p>
                                                    <p><strong>Jurusan Pilihan:</strong> <?php echo htmlspecialchars($row['nama_jurusan'] ?? '-'); ?></p>
                                                    <p><strong>Status:</strong> <span class="badge bg-warning">Menunggu</span></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            <button class="btn btn-success" onclick="showConfirm(<?php echo $row['id']; ?>, 'verified')">Setujui</button>
                                            <button class="btn btn-danger" onclick="showConfirm(<?php echo $row['id']; ?>, 'rejected')">Tolak</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5 class="text-success mb-2">Semua data sudah terverifikasi!</h5>
                    <p class="text-muted">Tidak ada data yang menunggu verifikasi.</p>
                    <a href="data_camaba.php" class="btn btn-primary"><i class="fas fa-users me-2"></i> Lihat Data Camaba</a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Riwayat Verifikasi Hari Ini</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($history)): ?>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Nama</th><th>Status</th><th>Waktu</th></tr></thead>
                        <tbody>
                            <?php foreach ($history as $h): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($h['nama_lengkap']); ?></td>
                                <td><span class="badge bg-<?php echo $h['status_verifikasi'] == 'verified' ? 'success' : 'danger'; ?>"><?php echo ucfirst($h['status_verifikasi']); ?></span></td>
                                <td><?php echo date('H:i', strtotime($h['verified_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted text-center py-3">Belum ada riwayat verifikasi hari ini</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Verifikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="confirmMessage">Apakah Anda yakin ingin <span id="actionText"></span> data ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" id="confirmForm">
                    <input type="hidden" name="id" id="confirmId">
                    <input type="hidden" name="status" id="confirmStatus">
                    <input type="hidden" name="verify" value="1">
                    <button type="submit" class="btn btn-primary" id="confirmButton">Ya, Setujui</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function showConfirm(id, status) {
    document.getElementById('confirmId').value = id;
    document.getElementById('confirmStatus').value = status;
    let actionText = document.getElementById('actionText');
    let confirmButton = document.getElementById('confirmButton');
    if (status === 'verified') {
        actionText.innerText = 'menyetujui';
        confirmButton.innerText = 'Ya, Setujui';
        confirmButton.className = 'btn btn-success';
    } else {
        actionText.innerText = 'menolak';
        confirmButton.innerText = 'Ya, Tolak';
        confirmButton.className = 'btn btn-danger';
    }
    var myModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    myModal.show();
}
</script>

<?php include 'includes/footer.php'; ?>