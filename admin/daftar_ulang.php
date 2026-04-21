<?php
// admin/daftar_ulang.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('admin');

$page_title = 'Daftar Ulang';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['process'])) {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    $nim = trim($_POST['nim'] ?? '');

    if ($status == 'approved' && empty($nim)) {
        setFlashMessage('danger', 'NIM harus diisi untuk persetujuan!');
    } else {
        $updated = execute(
            "UPDATE daftar_ulang SET status = ?, nim = ?, tanggal_approved = NOW() WHERE id = ?",
            [$status, $nim, $id]
        );
        if ($updated) {
            if ($status == 'approved') {
                $du = fetchOne("SELECT biodata_id FROM daftar_ulang WHERE id = ?", [$id]);
                if ($du) {
                    $biodata = fetchOne("SELECT user_id FROM biodata_camaba WHERE id = ?", [$du['biodata_id']]);
                    if ($biodata) {
                        execute("UPDATE users SET role = 'mahasiswa' WHERE id = ?", [$biodata['user_id']]);
                    }
                }
            }
            setFlashMessage('success', 'Status daftar ulang berhasil diupdate!');
            header("Location: daftar_ulang.php");
            exit();
        } else {
            setFlashMessage('danger', 'Gagal mengupdate status.');
        }
    }
}

$daftar_list = fetchAll(
    "SELECT du.*, bc.nama_lengkap, u.email, j.nama_jurusan
     FROM daftar_ulang du
     JOIN biodata_camaba bc ON du.biodata_id = bc.id
     JOIN users u ON bc.user_id = u.id
     LEFT JOIN jurusan j ON bc.jurusan_id = j.id
     ORDER BY du.tanggal_daftar_ulang DESC"
);
$total = count($daftar_list);
$pending = fetchOne("SELECT COUNT(*) as total FROM daftar_ulang WHERE status = 'pending'")['total'] ?? 0;
$approved = fetchOne("SELECT COUNT(*) as total FROM daftar_ulang WHERE status = 'approved'")['total'] ?? 0;
$rejected = fetchOne("SELECT COUNT(*) as total FROM daftar_ulang WHERE status = 'rejected'")['total'] ?? 0;

include 'includes/header.php';
include 'includes/admin_sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Daftar Ulang Mahasiswa</h4>
    </div>
    <div class="content-area">
        <?php showFlashMessage(); ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1">Daftar Ulang Mahasiswa</h2>
                <p class="text-muted mb-0">Proses daftar ulang mahasiswa yang diterima</p>
            </div>
            <div class="badge bg-warning"><i class="fas fa-clock me-2"></i> <?php echo $pending; ?> Menunggu</div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Daftar Ulang</h6>
                        <h3><?php echo $total; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Menunggu</h6>
                        <h3><?php echo $pending; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Disetujui</h6>
                        <h3><?php echo $approved; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Ditolak</h6>
                        <h3><?php echo $rejected; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Data Daftar Ulang</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                             <th>#</th><th>Nama Mahasiswa</th><th>Jurusan</th><th>Tanggal Daftar Ulang</th><th>Status</th><th>Aksi</th>  </thead>
                        <tbody>
                            <?php $no = 1; foreach ($daftar_list as $row): ?>
                             <tr>
                                 <td><?php echo $no++; ?></td>
                                 <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-warning text-white me-3 rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                            <?php echo strtoupper(substr($row['nama_lengkap'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <h6 class="mb-0"><?php echo htmlspecialchars($row['nama_lengkap']); ?></h6>
                                            <small class="text-muted"><?php echo $row['email']; ?></small>
                                        </div>
                                    </div>
                                 </td>
                                 <td><?php echo htmlspecialchars($row['nama_jurusan'] ?? '-'); ?></td>
                                 <td><?php echo formatTanggal($row['tanggal_daftar_ulang']); ?></td>
                                 <td>
                                    <?php
                                    $status_class = match($row['status']) {
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        default => 'warning'
                                    };
                                    ?>
                                    <span class="badge bg-<?php echo $status_class; ?>"><?php echo ucfirst($row['status']); ?></span>
                                 </td>
                                 <td>
                                    <?php if ($row['status'] == 'pending'): ?>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="status" value="approved">
                                        <div class="input-group input-group-sm mb-1">
                                            <input type="text" class="form-control form-control-sm" name="nim" placeholder="NIM" required>
                                            <button type="submit" name="process" class="btn btn-success btn-sm">Setujui</button>
                                        </div>
                                    </form>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" name="process" class="btn btn-danger btn-sm" onclick="return confirm('Yakin menolak daftar ulang?')">Tolak</button>
                                    </form>
                                    <?php else: ?>
                                    <span class="text-muted">Sudah diproses</span>
                                    <?php endif; ?>
                                 </td>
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