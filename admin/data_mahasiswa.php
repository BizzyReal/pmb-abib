<?php
$page_title = 'Data Mahasiswa';
$page_subtitle = 'Kelola data mahasiswa yang sudah diterima';
require_once 'includes/config.php';

// Get students data (from daftar_ulang yang sudah approved)
$query = "SELECT du.*, bc.nama_lengkap, bc.tempat_lahir, bc.tanggal_lahir, bc.jenis_kelamin, 
                 bc.alamat, bc.no_hp, bc.asal_sekolah, u.email, j.nama_jurusan
          FROM daftar_ulang du 
          JOIN biodata_camaba bc ON du.biodata = bc.id
          JOIN users u ON bc.user_id = u.id
          LEFT JOIN jurusan j ON du.jurusan_id = j.id 
          WHERE du.status='approved'
          ORDER BY du.nim";

$result = mysqli_query($conn, $query);
$total = mysqli_num_rows($result);

// Stats
$angkatan_data = mysqli_query($conn, 
    "SELECT YEAR(tanggal_approved) as angkatan, COUNT(*) as total 
     FROM daftar_ulang 
     WHERE status='approved' 
     GROUP BY YEAR(tanggal_approved) 
     ORDER BY angkatan DESC");

include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';
?>

<div class="content-area p-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">Data Mahasiswa</h2>
            <p class="text-muted mb-0">Kelola data mahasiswa yang sudah diterima</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMahasiswaModal">
            <i class="fas fa-plus me-2"></i> Tambah Mahasiswa
        </button>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title text-muted mb-2">Total Mahasiswa</h5>
                            <h3 class="mb-0"><?php echo $total; ?></h3>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title text-muted mb-2">Aktif</h5>
                            <h3 class="mb-0"><?php echo $total_aktif; ?></h3>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-user-check fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title text-muted mb-2">Alumni</h5>
                            <h3 class="mb-0"><?php echo $total_alumni; ?></h3>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-user-graduate fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-start border-danger border-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title text-muted mb-2">Dropout</h5>
                            <h3 class="mb-0"><?php echo $total_dropout; ?></h3>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-user-times fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option>Semua Status</option>
                        <option>Aktif</option>
                        <option>Alumni</option>
                        <option>Dropout</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jurusan</label>
                    <select class="form-select">
                        <option>Semua Jurusan</option>
                        <option>Teknik Informatika</option>
                        <option>Sistem Informasi</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Angkatan</label>
                    <select class="form-select">
                        <option>Semua Angkatan</option>
                        <?php for($i = date('Y'); $i >= 2015; $i--): ?>
                        <option><?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cari</label>
                    <input type="text" class="form-control" placeholder="NIM atau nama...">
                </div>
            </div>
        </div>
    </div>

    <!-- Mahasiswa Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Daftar Mahasiswa</h5>
        </div>
        <div class="card-body">
            <?php if($total > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Jurusan</th>
                            <th>Angkatan</th>
                            <th>Status</th>
                            <th>IPK</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <span class="badge bg-primary"><?php echo htmlspecialchars($row['nim']); ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        <?php echo strtoupper(substr($row['nama_lengkap'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($row['nama_lengkap']); ?></h6>
                                        <small class="text-muted"><?php echo $row['email']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($row['nama_jurusan'] ?? '-'); ?></td>
                            <td><?php echo $row['angkatan'] ?? '-'; ?></td>
                            <td>
                                <?php 
                                $status_class = match($row['status']) {
                                    'aktif' => 'success',
                                    'alumni' => 'warning',
                                    'dropout' => 'danger',
                                    default => 'secondary'
                                };
                                ?>
                                <span class="badge bg-<?php echo $status_class; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if($row['ipk']): ?>
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: <?php echo ($row['ipk']/4)*100; ?>%"></div>
                                    </div>
                                    <strong><?php echo $row['ipk']; ?></strong>
                                </div>
                                <?php else: ?>
                                <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detailMahasiswaModal<?php echo $row['id']; ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editMahasiswaModal<?php echo $row['id']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-outline-danger" onclick="confirmDelete(<?php echo $row['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <p class="text-muted">Belum ada data mahasiswa</p>
            </div>
            <?php endif; ?>
        </div>
        <?php if($total > 0): ?>
        <div class="card-footer">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">Menampilkan <?php echo $total; ?> data</p>
                </div>
                <div class="col-md-6">
                    <nav aria-label="Page navigation" class="float-end">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addMahasiswaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Mahasiswa Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="process/add_mahasiswa.php" method="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NIM *</label>
                            <input type="text" class="form-control" name="nim" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" class="form-control" name="nama_lengkap" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jurusan *</label>
                            <select class="form-select" name="jurusan_id" required>
                                <option value="">Pilih Jurusan</option>
                                <?php 
                                $jurusan_list = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY nama_jurusan");
                                while($jurusan = mysqli_fetch_assoc($jurusan_list)): ?>
                                <option value="<?php echo $jurusan['id']; ?>"><?php echo htmlspecialchars($jurusan['nama_jurusan']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Angkatan *</label>
                            <select class="form-select" name="angkatan" required>
                                <option value="">Pilih Angkatan</option>
                                <?php for($i = date('Y'); $i >= 2015; $i--): ?>
                                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status *</label>
                            <select class="form-select" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="alumni">Alumni</option>
                                <option value="dropout">Dropout</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">IPK</label>
                            <input type="number" step="0.01" class="form-control" name="ipk" min="0" max="4">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. HP *</label>
                            <input type="tel" class="form-control" name="no_hp" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function confirmDelete(id) {
    if(confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini?')) {
        window.location.href = 'process/delete_mahasiswa.php?id=' + id;
    }
}
</script>