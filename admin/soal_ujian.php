<?php
$page_title = 'Kelola Soal Ujian';
$page_subtitle = 'Buat dan kelola soal ujian online';

require_once '../config/database.php';
$conn = getConnection();

// Ambil mata pelajaran untuk filter
$mapel_query = mysqli_query($conn, "SELECT * FROM mapel ORDER BY nama_mapel");
$mapel_list = [];
while ($mapel = mysqli_fetch_assoc($mapel_query)) {
    $mapel_list[] = $mapel;
}
$selected_mapel = isset($_GET['mapel']) ? (int)$_GET['mapel'] : 0;

// Ambil data soal
$query = "SELECT s.*, m.nama_mapel, j.nama_jurusan 
          FROM soal_ujian s 
          LEFT JOIN mapel m ON s.mapel_id = m.id 
          LEFT JOIN jurusan j ON s.jurusan_id = j.id 
          WHERE 1=1";
if ($selected_mapel > 0) {
    $query .= " AND s.mapel_id = $selected_mapel";
}
$query .= " ORDER BY s.mapel_id, s.created_at DESC";
$result = mysqli_query($conn, $query);
$soal_list = [];
while ($row = mysqli_fetch_assoc($result)) {
    $soal_list[] = $row;
}
$total = count($soal_list);

// Statistik
$total_soal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM soal_ujian"))['total'] ?? 0;
$active_soal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM soal_ujian WHERE aktif=1"))['total'] ?? 0;

include 'includes/header.php';
include 'includes/admin_sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Kelola Soal Ujian</h4>
    </div>
    <div class="content-area">
        <?php showFlashMessage(); ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1">Kelola Soal Ujian</h2>
                <p class="text-muted mb-0">Buat dan kelola soal ujian online</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSoalModal">
                <i class="fas fa-plus me-2"></i> Tambah Soal
            </button>
        </div>

        <!-- Stats Row -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Soal</h6>
                        <h3><?php echo $total_soal; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Soal Aktif</h6>
                        <h3><?php echo $active_soal; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Filter Mata Pelajaran</label>
                        <select class="form-select" name="mapel" onchange="this.form.submit()">
                            <option value="">Semua Mata Pelajaran</option>
                            <?php foreach ($mapel_list as $mapel): ?>
                            <option value="<?php echo $mapel['id']; ?>" <?php echo $selected_mapel == $mapel['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($mapel['nama_mapel']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Soal -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Soal</h5>
            </div>
            <div class="card-body p-0">
                <?php if ($total > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                             <tr>
                                <th>#</th>
                                <th>Pertanyaan</th>
                                <th>Mata Pelajaran</th>
                                <th>Bobot</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($soal_list as $row): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars(substr($row['pertanyaan'], 0, 100)); ?>...</strong>
                                    <div class="options-preview mt-1">
                                        <small class="d-block">A. <?php echo substr($row['pilihan_a'] ?? '', 0, 30); ?>...</small>
                                        <small class="d-block">B. <?php echo substr($row['pilihan_b'] ?? '', 0, 30); ?>...</small>
                                        <small class="d-block">C. <?php echo substr($row['pilihan_c'] ?? '', 0, 30); ?>...</small>
                                        <small class="d-block">D. <?php echo substr($row['pilihan_d'] ?? '', 0, 30); ?>...</small>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($row['nama_mapel']); ?></td>
                                <td><?php echo $row['poin']; ?> poin</td>
                                <td>
                                    <?php if ($row['aktif'] == 1): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary view-btn" 
                                                data-id="<?php echo $row['id']; ?>"
                                                data-mapel="<?php echo htmlspecialchars($row['nama_mapel']); ?>"
                                                data-jurusan="<?php echo htmlspecialchars($row['nama_jurusan'] ?? 'Semua'); ?>"
                                                data-pertanyaan="<?php echo htmlspecialchars($row['pertanyaan']); ?>"
                                                data-a="<?php echo htmlspecialchars($row['pilihan_a']); ?>"
                                                data-b="<?php echo htmlspecialchars($row['pilihan_b']); ?>"
                                                data-c="<?php echo htmlspecialchars($row['pilihan_c']); ?>"
                                                data-d="<?php echo htmlspecialchars($row['pilihan_d']); ?>"
                                                data-jawaban="<?php echo $row['jawaban_benar']; ?>"
                                                data-poin="<?php echo $row['poin']; ?>"
                                                data-aktif="<?php echo $row['aktif']; ?>"
                                                data-bs-toggle="modal" data-bs-target="#viewSoalModal">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-warning edit-btn" 
                                                data-id="<?php echo $row['id']; ?>"
                                                data-mapel_id="<?php echo $row['mapel_id']; ?>"
                                                data-jurusan_id="<?php echo $row['jurusan_id']; ?>"
                                                data-pertanyaan="<?php echo htmlspecialchars($row['pertanyaan']); ?>"
                                                data-a="<?php echo htmlspecialchars($row['pilihan_a']); ?>"
                                                data-b="<?php echo htmlspecialchars($row['pilihan_b']); ?>"
                                                data-c="<?php echo htmlspecialchars($row['pilihan_c']); ?>"
                                                data-d="<?php echo htmlspecialchars($row['pilihan_d']); ?>"
                                                data-jawaban="<?php echo $row['jawaban_benar']; ?>"
                                                data-poin="<?php echo $row['poin']; ?>"
                                                data-aktif="<?php echo $row['aktif']; ?>"
                                                data-bs-toggle="modal" data-bs-target="#editSoalModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="process_soal.php?delete=<?php echo $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Yakin hapus soal ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada data soal</p>
                    <?php if ($selected_mapel > 0): ?>
                    <a href="soal_ujian.php" class="btn btn-outline-primary"><i class="fas fa-times me-2"></i> Hapus Filter</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lihat Soal (Read-Only) -->
<div class="modal fade" id="viewSoalModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Soal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Mata Pelajaran</label>
                    <p id="viewMapel" class="form-control-plaintext"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jurusan</label>
                    <p id="viewJurusan" class="form-control-plaintext"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Pertanyaan</label>
                    <p id="viewPertanyaan" class="form-control-plaintext"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilihan A</label>
                    <p id="viewA" class="form-control-plaintext"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilihan B</label>
                    <p id="viewB" class="form-control-plaintext"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilihan C</label>
                    <p id="viewC" class="form-control-plaintext"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilihan D</label>
                    <p id="viewD" class="form-control-plaintext"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Kunci Jawaban</label>
                    <p id="viewJawaban" class="form-control-plaintext"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Bobot Nilai</label>
                    <p id="viewPoin" class="form-control-plaintext"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Status</label>
                    <p id="viewAktif" class="form-control-plaintext"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Soal -->
<div class="modal fade" id="editSoalModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="process_soal.php?action=edit" method="POST" id="editSoalForm">
                <input type="hidden" name="id" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Soal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Mata Pelajaran *</label>
                            <select class="form-select" name="mapel_id" id="editMapelId" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                <?php foreach ($mapel_list as $mapel): ?>
                                <option value="<?php echo $mapel['id']; ?>"><?php echo htmlspecialchars($mapel['nama_mapel']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jurusan (opsional)</label>
                            <select class="form-select" name="jurusan_id" id="editJurusanId">
                                <option value="0">Semua Jurusan</option>
                                <?php
                                $jurusan_list = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY nama_jurusan");
                                while($j = mysqli_fetch_assoc($jurusan_list)): ?>
                                <option value="<?php echo $j['id']; ?>"><?php echo htmlspecialchars($j['nama_jurusan']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Pertanyaan *</label>
                            <textarea class="form-control" name="pertanyaan" id="editPertanyaan" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <h6 class="mb-3">Pilihan Jawaban</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">A</label>
                                    <input type="text" class="form-control" name="pilihan_a" id="editA" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">B</label>
                                    <input type="text" class="form-control" name="pilihan_b" id="editB" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">C</label>
                                    <input type="text" class="form-control" name="pilihan_c" id="editC" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">D</label>
                                    <input type="text" class="form-control" name="pilihan_d" id="editD" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kunci Jawaban *</label>
                            <select class="form-select" name="jawaban_benar" id="editJawaban" required>
                                <option value="">Pilih Kunci Jawaban</option>
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bobot Nilai *</label>
                            <input type="number" class="form-control" name="poin" id="editPoin" value="1" min="1" required>
                        </div>
                        <div class="col-12 form-check">
                            <input class="form-check-input" type="checkbox" name="aktif" id="editAktif" value="1">
                            <label class="form-check-label">Aktif</label>
                        </div>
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

<!-- Modal Tambah Soal (tidak berubah) -->
<div class="modal fade" id="addSoalModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Soal Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="process_soal.php?action=add" method="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Mata Pelajaran *</label>
                            <select class="form-select" name="mapel_id" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                <?php foreach ($mapel_list as $mapel): ?>
                                <option value="<?php echo $mapel['id']; ?>"><?php echo htmlspecialchars($mapel['nama_mapel']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jurusan (opsional)</label>
                            <select class="form-select" name="jurusan_id">
                                <option value="0">Semua Jurusan</option>
                                <?php
                                $jurusan_list = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY nama_jurusan");
                                while($j = mysqli_fetch_assoc($jurusan_list)): ?>
                                <option value="<?php echo $j['id']; ?>"><?php echo htmlspecialchars($j['nama_jurusan']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Pertanyaan *</label>
                            <textarea class="form-control" name="pertanyaan" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <h6 class="mb-3">Pilihan Jawaban</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">A</label>
                                    <input type="text" class="form-control" name="pilihan_a" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">B</label>
                                    <input type="text" class="form-control" name="pilihan_b" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">C</label>
                                    <input type="text" class="form-control" name="pilihan_c" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">D</label>
                                    <input type="text" class="form-control" name="pilihan_d" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kunci Jawaban *</label>
                            <select class="form-select" name="jawaban_benar" required>
                                <option value="">Pilih Kunci Jawaban</option>
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bobot Nilai *</label>
                            <input type="number" class="form-control" name="poin" value="1" min="1" required>
                        </div>
                        <div class="col-12 form-check">
                            <input class="form-check-input" type="checkbox" name="aktif" value="1" checked>
                            <label class="form-check-label">Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add" class="btn btn-primary">Simpan Soal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// View Modal: populate data
document.querySelectorAll('.view-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('viewMapel').innerText = this.dataset.mapel;
        document.getElementById('viewJurusan').innerText = this.dataset.jurusan;
        document.getElementById('viewPertanyaan').innerText = this.dataset.pertanyaan;
        document.getElementById('viewA').innerText = this.dataset.a;
        document.getElementById('viewB').innerText = this.dataset.b;
        document.getElementById('viewC').innerText = this.dataset.c;
        document.getElementById('viewD').innerText = this.dataset.d;
        let jawaban = this.dataset.jawaban.toUpperCase();
        document.getElementById('viewJawaban').innerText = jawaban;
        document.getElementById('viewPoin').innerText = this.dataset.poin + ' poin';
        let aktif = (this.dataset.aktif == 1) ? 'Aktif' : 'Nonaktif';
        document.getElementById('viewAktif').innerHTML = `<span class="badge bg-${(this.dataset.aktif == 1) ? 'success' : 'secondary'}">${aktif}</span>`;
    });
});

// Edit Modal: populate form
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('editId').value = this.dataset.id;
        document.getElementById('editMapelId').value = this.dataset.mapel_id;
        document.getElementById('editJurusanId').value = this.dataset.jurusan_id || '0';
        document.getElementById('editPertanyaan').value = this.dataset.pertanyaan;
        document.getElementById('editA').value = this.dataset.a;
        document.getElementById('editB').value = this.dataset.b;
        document.getElementById('editC').value = this.dataset.c;
        document.getElementById('editD').value = this.dataset.d;
        document.getElementById('editJawaban').value = this.dataset.jawaban;
        document.getElementById('editPoin').value = this.dataset.poin;
        document.getElementById('editAktif').checked = (this.dataset.aktif == 1);
    });
});
</script>

<?php include 'includes/footer.php'; ?>