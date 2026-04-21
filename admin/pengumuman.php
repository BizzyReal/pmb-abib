<?php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('admin');

$page_title = 'Kelola Pengumuman';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        $judul = trim($_POST['judul']);
        $isi = trim($_POST['isi']);
        $tipe = $_POST['tipe'] ?? 'umum';
        $inserted = execute(
            "INSERT INTO pengumuman (judul, isi, tipe, created_by) VALUES (?, ?, ?, ?)",
            [$judul, $isi, $tipe, $_SESSION['user_id']]
        );
        if ($inserted) {
            setFlashMessage('success', 'Pengumuman berhasil ditambahkan!');
        } else {
            setFlashMessage('danger', 'Gagal menambahkan pengumuman.');
        }
        header("Location: pengumuman.php");
        exit();
    } elseif ($action == 'edit') {
        $id = (int)$_POST['id'];
        $judul = trim($_POST['judul']);
        $isi = trim($_POST['isi']);
        $tipe = $_POST['tipe'];
        $updated = execute(
            "UPDATE pengumuman SET judul = ?, isi = ?, tipe = ? WHERE id = ?",
            [$judul, $isi, $tipe, $id]
        );
        if ($updated) {
            setFlashMessage('success', 'Pengumuman berhasil diperbarui!');
        } else {
            setFlashMessage('danger', 'Gagal memperbarui pengumuman.');
        }
        header("Location: pengumuman.php");
        exit();
    } elseif ($action == 'delete') {
        $id = (int)$_POST['id'];
        $deleted = execute("DELETE FROM pengumuman WHERE id = ?", [$id]);
        if ($deleted) {
            setFlashMessage('success', 'Pengumuman berhasil dihapus!');
        } else {
            setFlashMessage('danger', 'Gagal menghapus pengumuman.');
        }
        header("Location: pengumuman.php");
        exit();
    }
}

$pengumuman_list = fetchAll(
    "SELECT p.*, u.username as created_by_name
     FROM pengumuman p
     JOIN users u ON p.created_by = u.id
     ORDER BY p.created_at DESC"
);

include 'includes/header.php';
include 'includes/admin_sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Kelola Pengumuman</h4>
    </div>
    <div class="content-area">
        <?php showFlashMessage(); ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1">Kelola Pengumuman</h2>
                <p class="text-muted mb-0">Buat dan kelola pengumuman untuk calon mahasiswa</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPengumumanModal">
                <i class="fas fa-plus me-2"></i> Tambah Pengumuman
            </button>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Pengumuman</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>#</th><th>Judul</th><th>Tipe</th><th>Dibuat Oleh</th><th>Tanggal</th><th>Aksi</th> </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($pengumuman_list as $row): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['judul']); ?></strong><br><small><?php echo substr(htmlspecialchars($row['isi']), 0, 100); ?>...</small></td>
                                <td>
                                    <span class="badge bg-<?php echo $row['tipe'] == 'penting' ? 'danger' : ($row['tipe'] == 'jadwal' ? 'info' : 'primary'); ?>">
                                        <?php echo ucfirst($row['tipe']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($row['created_by_name']); ?></td>
                                <td><?php echo formatTanggal($row['created_at'], true); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editPengumumanModal<?php echo $row['id']; ?>"><i class="fas fa-edit"></i></button>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Hapus pengumuman?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" class="btn btn-outline-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editPengumumanModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Pengumuman</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST">
                                                    <input type="hidden" name="action" value="edit">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Judul</label>
                                                            <input type="text" class="form-control" name="judul" value="<?php echo htmlspecialchars($row['judul']); ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Isi</label>
                                                            <textarea class="form-control" name="isi" rows="5" required><?php echo htmlspecialchars($row['isi']); ?></textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Tipe</label>
                                                            <select class="form-select" name="tipe">
                                                                <option value="umum" <?php echo $row['tipe'] == 'umum' ? 'selected' : ''; ?>>Umum</option>
                                                                <option value="penting" <?php echo $row['tipe'] == 'penting' ? 'selected' : ''; ?>>Penting</option>
                                                                <option value="jadwal" <?php echo $row['tipe'] == 'jadwal' ? 'selected' : ''; ?>>Jadwal</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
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

<!-- Add Modal -->
<div class="modal fade" id="addPengumumanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengumuman Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul *</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi *</label>
                        <textarea class="form-control" name="isi" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select class="form-select" name="tipe">
                            <option value="umum">Umum</option>
                            <option value="penting">Penting</option>
                            <option value="jadwal">Jadwal</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Pengumuman</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>