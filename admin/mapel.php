<?php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('admin');

$page_title = 'Kelola Mata Pelajaran';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $kode = trim($_POST['kode_mapel']);
    $nama = trim($_POST['nama_mapel']);
    $bobot = (int)$_POST['bobot_nilai'];
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    $existing = fetchOne("SELECT id FROM mapel WHERE kode_mapel = ?", [$kode]);
    if ($existing) {
        setFlashMessage('danger', 'Kode mapel sudah ada!');
    } else {
        $inserted = execute(
            "INSERT INTO mapel (kode_mapel, nama_mapel, bobot_nilai, aktif) VALUES (?, ?, ?, ?)",
            [$kode, $nama, $bobot, $aktif]
        );
        if ($inserted) {
            setFlashMessage('success', 'Mata pelajaran berhasil ditambahkan!');
            header("Location: mapel.php");
            exit();
        } else {
            setFlashMessage('danger', 'Gagal menambahkan mapel.');
        }
    }
}

$mapel_list = fetchAll("SELECT * FROM mapel ORDER BY kode_mapel");
$total = count($mapel_list);

$total_soal = fetchOne("SELECT COUNT(*) as total FROM soal_ujian WHERE aktif = 1")['total'] ?? 0;

include 'includes/header.php';
include 'includes/admin_sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Kelola Mata Pelajaran</h4>
    </div>
    <div class="content-area">
        <?php showFlashMessage(); ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1">Kelola Mata Pelajaran</h2>
                <p class="text-muted mb-0">Kelola data mata pelajaran untuk ujian</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMapelModal">
                <i class="fas fa-plus me-2"></i> Tambah Mapel
            </button>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Mapel</h6>
                        <h3><?php echo $total; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Soal Aktif</h6>
                        <h3><?php echo $total_soal; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Rata-rata Bobot</h6>
                        <h3><?php echo round($total_soal > 0 ? $total_soal : 0, 1); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Mata Pelajaran</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>#</th><th>Kode Mapel</th><th>Nama Mata Pelajaran</th><th>Bobot</th><th>Jumlah Soal</th><th>Status</th><th>Aksi</th> </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($mapel_list as $row): 
                                $jumlah_soal = fetchOne("SELECT COUNT(*) as total FROM soal_ujian WHERE mapel_id = ? AND aktif = 1", [$row['id']])['total'] ?? 0;
                            ?>
                             <tr>
                                 <td><?php echo $no++; ?></td>
                                 <td><span class="badge bg-primary"><?php echo htmlspecialchars($row['kode_mapel']); ?></span></td>
                                 <td>
                                    <h6 class="mb-0"><?php echo htmlspecialchars($row['nama_mapel']); ?></h6>
                                 </td>
                                 <td><?php echo $row['bobot_nilai']; ?></td>
                                 <td><span class="badge bg-info"><?php echo $jumlah_soal; ?> Soal</span></td>
                                 <td>
                                    <?php if ($row['aktif'] == 1): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                 </td>
                                 <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editMapelModal<?php echo $row['id']; ?>"><i class="fas fa-edit"></i></button>
                                        <a href="soal_ujian.php?mapel=<?php echo $row['id']; ?>" class="btn btn-outline-success"><i class="fas fa-question-circle"></i></a>
                                        <button class="btn btn-outline-danger" onclick="confirmDelete(<?php echo $row['id']; ?>)"><i class="fas fa-trash"></i></button>
                                    </div>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editMapelModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Mata Pelajaran</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="process/update_mapel.php" method="POST">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Kode Mapel</label>
                                                            <input type="text" class="form-control" name="kode_mapel" value="<?php echo htmlspecialchars($row['kode_mapel']); ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Mata Pelajaran</label>
                                                            <input type="text" class="form-control" name="nama_mapel" value="<?php echo htmlspecialchars($row['nama_mapel']); ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Bobot Nilai</label>
                                                            <input type="number" class="form-control" name="bobot_nilai" value="<?php echo $row['bobot_nilai']; ?>" required>
                                                        </div>
                                                        <div class="mb-3 form-check">
                                                            <input class="form-check-input" type="checkbox" name="aktif" value="1" <?php echo $row['aktif'] == 1 ? 'checked' : ''; ?>>
                                                            <label class="form-check-label">Aktif</label>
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
<div class="modal fade" id="addMapelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Mapel *</label>
                        <input type="text" class="form-control" name="kode_mapel" placeholder="Contoh: MTK" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Mata Pelajaran *</label>
                        <input type="text" class="form-control" name="nama_mapel" placeholder="Contoh: Matematika" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bobot Nilai *</label>
                        <input type="number" class="form-control" name="bobot_nilai" value="1" min="1" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" name="aktif" value="1" checked>
                        <label class="form-check-label">Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add" class="btn btn-primary">Tambah Mapel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    if(confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?')) {
        window.location.href = 'process/delete_mapel.php?id=' + id;
    }
}
</script>

<?php include 'includes/footer.php'; ?>