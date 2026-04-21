<?php
// admin/data_camaba.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('admin');

$page_title = 'Data Calon Mahasiswa';

// Ambil semua data camaba dengan hasil ujian (jika ada)
$camaba_list = fetchAll(
    "SELECT b.id, b.nama_lengkap, b.nik, b.no_hp, b.tempat_lahir, b.tanggal_lahir,
            b.jenis_kelamin, b.alamat, b.asal_sekolah, b.tahun_lulus, b.nama_ortu,
            b.pekerjaan_ortu, b.status_verifikasi, b.tanggal_daftar,
            u.email, u.username, j.nama_jurusan,
            h.nilai as nilai_ujian, h.status as status_ujian
     FROM biodata_camaba b
     JOIN users u ON b.user_id = u.id
     LEFT JOIN jurusan j ON b.jurusan_id = j.id
     LEFT JOIN hasil_ujian h ON b.id = h.biodata_id
     ORDER BY b.tanggal_daftar DESC"
);

$total_all = count($camaba_list);
$total_verified = fetchOne("SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi = 'verified'")['total'] ?? 0;
$total_pending = fetchOne("SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi = 'pending'")['total'] ?? 0;
$total_rejected = fetchOne("SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi = 'rejected'")['total'] ?? 0;

// Hitung jumlah lulus dan tidak lulus dari data yang sudah diambil
$total_lulus = 0;
$total_tidak_lulus = 0;
foreach ($camaba_list as $c) {
    if ($c['status_ujian'] == 'lulus') $total_lulus++;
    elseif ($c['status_ujian'] == 'tidak_lulus') $total_tidak_lulus++;
}

include 'includes/header.php';
include 'includes/admin_sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Data Calon Mahasiswa</h4>
    </div>
    <div class="content-area">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1">Data Calon Mahasiswa Baru</h2>
                <p class="text-muted mb-0">Kelola semua data pendaftar</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCamabaModal">
                    <i class="fas fa-plus me-2"></i> Tambah Data
                </button>
                <a href="verifikasi_camaba.php" class="btn btn-warning">
                    <i class="fas fa-user-check me-2"></i> Verifikasi
                </a>
            </div>
        </div>

        <!-- Row 1: Status Verifikasi -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card border-start border-primary border-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Total Camaba</h6>
                                <h3 class="mb-0"><?php echo $total_all; ?></h3>
                            </div>
                            <div class="stat-icon bg-primary text-white">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-start border-success border-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Terverifikasi</h6>
                                <h3 class="mb-0"><?php echo $total_verified; ?></h3>
                                <small class="text-muted"><?php echo $total_pending; ?> menunggu</small>
                            </div>
                            <div class="stat-icon bg-success text-white">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-start border-warning border-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Menunggu</h6>
                                <h3 class="mb-0"><?php echo $total_pending; ?></h3>
                            </div>
                            <div class="stat-icon bg-warning text-white">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-start border-danger border-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Ditolak</h6>
                                <h3 class="mb-0"><?php echo $total_rejected; ?></h3>
                            </div>
                            <div class="stat-icon bg-danger text-white">
                                <i class="fas fa-times-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2: Status Ujian -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card stat-card border-start border-info border-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Lulus Ujian</h6>
                                <h3 class="mb-0"><?php echo $total_lulus; ?></h3>
                                <small class="text-muted"><?php echo $total_all > 0 ? round(($total_lulus/$total_all)*100, 1) : 0; ?>% dari total</small>
                            </div>
                            <div class="stat-icon bg-info text-white">
                                <i class="fas fa-trophy"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card border-start border-secondary border-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="text-muted mb-1">Tidak Lulus Ujian</h6>
                                <h3 class="mb-0"><?php echo $total_tidak_lulus; ?></h3>
                                <small class="text-muted"><?php echo $total_all > 0 ? round(($total_tidak_lulus/$total_all)*100, 1) : 0; ?>% dari total</small>
                            </div>
                            <div class="stat-icon bg-secondary text-white">
                                <i class="fas fa-times"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table (sama seperti sebelumnya, tidak berubah) -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Calon Mahasiswa</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Tanggal Daftar</th>
                                <th>Status Verifikasi</th>
                                <th>Nilai</th>
                                <th>Status Ujian</th>
                                <th width="150">Aksi</th>
                             </thead>
                        <tbody>
                            <?php $no = 1; foreach ($camaba_list as $row): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                      <div class="d-flex align-items-center">
                                          <div class="avatar-sm bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                              <?php echo strtoupper(substr($row['nama_lengkap'], 0, 1)); ?>
                                          </div>
                                          <div>
                                              <h6 class="mb-0"><?php echo htmlspecialchars($row['nama_lengkap']); ?></h6>
                                              <small class="text-muted">NIK: <?php echo $row['nik'] ?? '-'; ?></small>
                                          </div>
                                      </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['no_hp'] ?? '-'); ?></td>
                                    <td><?php echo formatTanggal($row['tanggal_daftar']); ?></td>
                                    <td>
                                      <?php 
                                      $status_class = match($row['status_verifikasi']) {
                                          'verified' => 'success',
                                          'pending' => 'warning',
                                          'rejected' => 'danger',
                                          default => 'secondary'
                                      };
                                      ?>
                                      <span class="badge bg-<?php echo $status_class; ?>">
                                          <?php echo ucfirst($row['status_verifikasi']); ?>
                                      </span>
                                    </td>
                                    <td>
                                      <?php echo $row['nilai_ujian'] ?? '-'; ?>
                                    </td>
                                    <td>
                                      <?php 
                                      if ($row['status_ujian'] == 'lulus') {
                                          echo '<span class="badge bg-success">LULUS</span>';
                                      } elseif ($row['status_ujian'] == 'tidak_lulus') {
                                          echo '<span class="badge bg-danger">TIDAK LULUS</span>';
                                      } else {
                                          echo '<span class="badge bg-secondary">Belum</span>';
                                      }
                                      ?>
                                    </td>
                                    <td>
                                      <div class="btn-group btn-group-sm">
                                          <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['id']; ?>">
                                              <i class="fas fa-eye"></i>
                                          </button>
                                          <button class="btn btn-outline-danger" onclick="showDeleteConfirm(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['nama_lengkap']); ?>')">
                                              <i class="fas fa-trash"></i>
                                          </button>
                                      </div>
                                    </td>
                                </tr>

                              <!-- Modal Detail (sama seperti sebelumnya, tidak berubah) -->
                              <div class="modal fade" id="detailModal<?php echo $row['id']; ?>" tabindex="-1">
                                  <div class="modal-dialog modal-lg">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <h5 class="modal-title">Detail Calon Mahasiswa</h5>
                                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                          </div>
                                          <div class="modal-body">
                                              <div class="row">
                                                  <div class="col-md-6">
                                                      <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($row['nama_lengkap']); ?></p>
                                                      <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                                                      <p><strong>NIK:</strong> <?php echo $row['nik'] ?? '-'; ?></p>
                                                      <p><strong>Tempat Lahir:</strong> <?php echo $row['tempat_lahir'] ?? '-'; ?></p>
                                                      <p><strong>Tanggal Lahir:</strong> <?php echo $row['tanggal_lahir'] ? formatTanggal($row['tanggal_lahir']) : '-'; ?></p>
                                                      <p><strong>Jenis Kelamin:</strong> <?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : ($row['jenis_kelamin'] == 'P' ? 'Perempuan' : '-'); ?></p>
                                                      <p><strong>No. HP:</strong> <?php echo htmlspecialchars($row['no_hp']); ?></p>
                                                  </div>
                                                  <div class="col-md-6">
                                                      <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($row['alamat'] ?? '-')); ?></p>
                                                      <p><strong>Asal Sekolah:</strong> <?php echo htmlspecialchars($row['asal_sekolah'] ?? '-'); ?></p>
                                                      <p><strong>Tahun Lulus:</strong> <?php echo htmlspecialchars($row['tahun_lulus'] ?? '-'); ?></p>
                                                      <p><strong>Nama Orang Tua:</strong> <?php echo htmlspecialchars($row['nama_ortu'] ?? '-'); ?></p>
                                                      <p><strong>Pekerjaan Orang Tua:</strong> <?php echo htmlspecialchars($row['pekerjaan_ortu'] ?? '-'); ?></p>
                                                      <p><strong>Jurusan Pilihan:</strong> <?php echo htmlspecialchars($row['nama_jurusan'] ?? '-'); ?></p>
                                                      <p><strong>Status Verifikasi:</strong> 
                                                          <span class="badge bg-<?php echo $status_class; ?>">
                                                              <?php echo ucfirst($row['status_verifikasi']); ?>
                                                          </span>
                                                      </p>
                                                      <p><strong>Nilai Ujian:</strong> <?php echo $row['nilai_ujian'] ?? '-'; ?></p>
                                                      <p><strong>Status Ujian:</strong> 
                                                          <?php 
                                                          if ($row['status_ujian'] == 'lulus') echo '<span class="badge bg-success">LULUS</span>';
                                                          elseif ($row['status_ujian'] == 'tidak_lulus') echo '<span class="badge bg-danger">TIDAK LULUS</span>';
                                                          else echo '<span class="badge bg-secondary">Belum</span>';
                                                          ?>
                                                      </p>
                                                      <p><strong>Tanggal Daftar:</strong> <?php echo formatTanggal($row['tanggal_daftar'], true); ?></p>
                                                  </div>
                                              </div>
                                          </div>
                                          <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                              <a href="verifikasi_camaba.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Verifikasi Sekarang</a>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                            <?php endforeach; ?>
                        </tbody>
                      </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus (sama seperti sebelumnya) -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data <strong id="deleteName"></strong>?</p>
                <p class="text-danger">Data yang dihapus tidak dapat dikembalikan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Ya, Hapus</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Camaba (sama seperti sebelumnya) -->
<div class="modal fade" id="addCamabaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Calon Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="process/add_camaba.php" method="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap *</label>
                            <input type="text" class="form-control" name="nama_lengkap" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username *</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password *</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. HP *</label>
                            <input type="tel" class="form-control" name="no_hp" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" name="nik">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select class="form-select" name="jenis_kelamin">
                                <option value="">Pilih</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tanggal_lahir">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="2"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Asal Sekolah</label>
                            <input type="text" class="form-control" name="asal_sekolah">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tahun Lulus</label>
                            <input type="number" class="form-control" name="tahun_lulus" min="2000" max="<?php echo date('Y'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Orang Tua</label>
                            <input type="text" class="form-control" name="nama_ortu">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pekerjaan Orang Tua</label>
                            <input type="text" class="form-control" name="pekerjaan_ortu">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Jurusan</label>
                            <select class="form-select" name="jurusan_id">
                                <option value="">Pilih Jurusan</option>
                                <?php
                                $jurusan = fetchAll("SELECT * FROM jurusan ORDER BY nama_jurusan");
                                foreach ($jurusan as $j): ?>
                                    <option value="<?php echo $j['id']; ?>"><?php echo htmlspecialchars($j['nama_jurusan']); ?></option>
                                <?php endforeach; ?>
                            </select>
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

<script>
function showDeleteConfirm(id, name) {
    document.getElementById('deleteName').innerText = name;
    const deleteBtn = document.getElementById('confirmDeleteBtn');
    deleteBtn.href = 'process/delete_camaba.php?id=' + id;
    new bootstrap.Modal(document.getElementById('deleteConfirmModal')).show();
}
</script>

<?php include 'includes/footer.php'; ?>