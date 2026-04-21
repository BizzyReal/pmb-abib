<?php
$page_title = 'Kelola Jurusan';
$page_subtitle = 'Kelola data jurusan/program studi';

require_once '../config/database.php';
$conn = getConnection();

// Ambil data jurusan
$result = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY kode_jurusan");
$jurusan_list = [];
while ($row = mysqli_fetch_assoc($result)) {
    $jurusan_list[] = $row;
}
$total = count($jurusan_list);

// Statistik
$total_pendaftar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as total FROM biodata_camaba"))['total'] ?? 0;
$popular = mysqli_fetch_assoc(mysqli_query($conn, "SELECT j.nama_jurusan, COUNT(bc.jurusan_id) as total FROM biodata_camaba bc JOIN jurusan j ON bc.jurusan_id = j.id GROUP BY bc.jurusan_id ORDER BY total DESC LIMIT 1"));
$popular_name = $popular['nama_jurusan'] ?? '-';

// Tambah jurusan
if (isset($_POST['add'])) {
    $kode = mysqli_real_escape_string($conn, $_POST['kode_jurusan']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_jurusan']);
    $kuota = (int)$_POST['kuota'];
    $jumlah_soal = (int)$_POST['jumlah_soal'];
    $waktu_ujian = (int)$_POST['waktu_ujian'];
    $passing_grade = (int)$_POST['passing_grade'];
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    $check = mysqli_query($conn, "SELECT id FROM jurusan WHERE kode_jurusan = '$kode'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Kode jurusan sudah ada!";
    } else {
        $query = "INSERT INTO jurusan (kode_jurusan, nama_jurusan, kuota, jumlah_soal, waktu_ujian, passing_grade, aktif) 
                  VALUES ('$kode', '$nama', '$kuota', '$jumlah_soal', '$waktu_ujian', '$passing_grade', '$aktif')";
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Jurusan berhasil ditambahkan!";
            header("Location: jurusan.php");
            exit();
        }
    }
}

include 'includes/header.php';
include 'includes/admin_sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title"><?php echo $page_title; ?></h4>
    </div>
    <div class="content-area">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1"><?php echo $page_title; ?></h2>
                <p class="text-muted mb-0"><?php echo $page_subtitle; ?></p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addJurusanModal">
                <i class="fas fa-plus me-2"></i> Tambah Jurusan
            </button>
        </div>

        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-start border-primary border-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title text-muted mb-2">Total Jurusan</h5>
                                <h3 class="mb-0"><?php echo $total; ?></h3>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-start border-success border-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title text-muted mb-2">Total Pendaftar</h5>
                                <h3 class="mb-0"><?php echo $total_pendaftar; ?></h3>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-users fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-start border-warning border-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title text-muted mb-2">Jurusan Terpopuler</h5>
                                <h5 class="mb-0"><?php echo $popular_name; ?></h5>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-star fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Jurusan -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Jurusan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Kode Jurusan</th>
                                <th>Nama Jurusan</th>
                                <th>Kuota</th>
                                <th>Jml Soal</th>
                                <th>Waktu Ujian</th>
                                <th>Passing Grade</th>
                                <th>Status</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($jurusan_list as $row): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><span class="badge bg-primary"><?php echo htmlspecialchars($row['kode_jurusan']); ?></span></td>
                                <td>
                                    <h6 class="mb-0"><?php echo htmlspecialchars($row['nama_jurusan']); ?></h6>
                                    <small class="text-muted"><?php echo $row['deskripsi'] ?? 'Tidak ada deskripsi'; ?></small>
                                </td>
                                <td><?php echo number_format($row['kuota']); ?></td>
                                <td><?php echo $row['jumlah_soal']; ?></td>
                                <td><?php echo $row['waktu_ujian']; ?> menit</td>
                                <td><?php echo $row['passing_grade']; ?></td>
                                <td>
                                    <?php if ($row['aktif'] == 1): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editJurusanModal<?php echo $row['id']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" onclick="confirmDelete(<?php echo $row['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="editJurusanModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Jurusan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="process/update_jurusan.php" method="POST">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Kode Jurusan</label>
                                                            <input type="text" class="form-control" name="kode_jurusan" value="<?php echo htmlspecialchars($row['kode_jurusan']); ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Jurusan</label>
                                                            <input type="text" class="form-control" name="nama_jurusan" value="<?php echo htmlspecialchars($row['nama_jurusan']); ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Kuota</label>
                                                            <input type="number" class="form-control" name="kuota" value="<?php echo $row['kuota']; ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Jumlah Soal</label>
                                                            <input type="number" class="form-control" name="jumlah_soal" value="<?php echo $row['jumlah_soal']; ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Waktu Ujian (menit)</label>
                                                            <input type="number" class="form-control" name="waktu_ujian" value="<?php echo $row['waktu_ujian']; ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Passing Grade</label>
                                                            <input type="number" class="form-control" name="passing_grade" value="<?php echo $row['passing_grade']; ?>" required>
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

<!-- Modal Tambah -->
<div class="modal fade" id="addJurusanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Jurusan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Jurusan *</label>
                        <input type="text" class="form-control" name="kode_jurusan" placeholder="Contoh: TI" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Jurusan *</label>
                        <input type="text" class="form-control" name="nama_jurusan" placeholder="Contoh: Teknik Informatika" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kuota *</label>
                        <input type="number" class="form-control" name="kuota" value="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Soal *</label>
                        <input type="number" class="form-control" name="jumlah_soal" value="30" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Waktu Ujian (menit) *</label>
                        <input type="number" class="form-control" name="waktu_ujian" value="30" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Passing Grade *</label>
                        <input type="number" class="form-control" name="passing_grade" value="70" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" name="aktif" value="1" checked>
                        <label class="form-check-label">Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add" class="btn btn-primary">Tambah Jurusan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    if(confirm('Apakah Anda yakin ingin menghapus jurusan ini?')) {
        window.location.href = 'process/delete_jurusan.php?id=' + id;
    }
}
</script>

<?php include 'includes/footer.php'; ?>