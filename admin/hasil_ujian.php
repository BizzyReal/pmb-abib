<?php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('admin');

$page_title = 'Hasil Ujian';

$hasil_list = fetchAll(
    "SELECT h.*, bc.nama_lengkap, j.nama_jurusan, u.email
     FROM hasil_ujian h
     JOIN biodata_camaba bc ON h.biodata_id = bc.id
     JOIN users u ON bc.user_id = u.id
     LEFT JOIN jurusan j ON h.jurusan_id = j.id
     ORDER BY h.waktu_mulai DESC
     LIMIT 100"
);
$total = count($hasil_list);

$total_lulus = fetchOne("SELECT COUNT(DISTINCT biodata_id) as total FROM hasil_ujian WHERE status = 'lulus'")['total'] ?? 0;
$total_tidak_lulus = fetchOne("SELECT COUNT(DISTINCT biodata_id) as total FROM hasil_ujian WHERE status = 'tidak_lulus'")['total'] ?? 0;
$avg_nilai = fetchOne("SELECT AVG(nilai) as avg FROM hasil_ujian")['avg'] ?? 0;

include 'includes/header.php';
include 'includes/admin_sidebar.php';
?>

<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Hasil Ujian</h4>
    </div>
    <div class="content-area">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1">Hasil Ujian</h2>
                <p class="text-muted mb-0">Lihat dan kelola hasil ujian calon mahasiswa</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary"><i class="fas fa-download me-2"></i> Export Excel</button>
                <button class="btn btn-success"><i class="fas fa-print me-2"></i> Cetak Laporan</button>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Peserta Ujian</h6>
                        <h3><?php echo $total; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Lulus</h6>
                        <h3><?php echo $total_lulus; ?></h3>
                        <small><?php echo $total > 0 ? round(($total_lulus/$total)*100, 1) : 0; ?>%</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Tidak Lulus</h6>
                        <h3><?php echo $total_tidak_lulus; ?></h3>
                        <small><?php echo $total > 0 ? round(($total_tidak_lulus/$total)*100, 1) : 0; ?>%</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Rata-rata Nilai</h6>
                        <h3><?php echo round($avg_nilai, 1); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Hasil Ujian</h5>
            </div>
            <div class="card-body p-0">
                <?php if ($total > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>#</th><th>Nama Peserta</th><th>Jurusan Pilihan</th><th>Nilai</th><th>Status</th><th>Tanggal Ujian</th><th>Aksi</th> </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($hasil_list as $row): ?>
                             <tr>
                                 <td><?php echo $no++; ?></td>
                                 <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white me-3 rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                            <?php echo strtoupper(substr($row['nama_lengkap'], 0, 1)); ?>
                                        </div>
                                        <div><h6 class="mb-0"><?php echo htmlspecialchars($row['nama_lengkap']); ?></h6></div>
                                    </div>
                                 </td>
                                 <td><?php echo htmlspecialchars($row['nama_jurusan'] ?? '-'); ?></td>
                                 <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height:8px;">
                                            <div class="progress-bar <?php echo $row['nilai'] >= 70 ? 'bg-success' : 'bg-danger'; ?>" style="width: <?php echo $row['nilai']; ?>%"></div>
                                        </div>
                                        <strong><?php echo $row['nilai']; ?></strong>
                                    </div>
                                 </td>
                                 <td>
                                    <?php if ($row['status'] == 'lulus'): ?>
                                    <span class="badge bg-success">LULUS</span>
                                    <?php else: ?>
                                    <span class="badge bg-danger">TIDAK LULUS</span>
                                    <?php endif; ?>
                                 </td>
                                 <td><?php echo formatTanggal($row['waktu_mulai'], true); ?></td>
                                 <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['id']; ?>"><i class="fas fa-eye"></i> Detail</button>
                                        <button class="btn btn-outline-success"><i class="fas fa-print"></i> Cetak</button>
                                    </div>
                                    <!-- Detail Modal -->
                                    <div class="modal fade" id="detailModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail Hasil Ujian</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row mb-4">
                                                        <div class="col-md-6">
                                                            <p><strong>Nama:</strong> <?php echo htmlspecialchars($row['nama_lengkap']); ?></p>
                                                            <p><strong>Jurusan:</strong> <?php echo htmlspecialchars($row['nama_jurusan'] ?? '-'); ?></p>
                                                            <p><strong>Tanggal Ujian:</strong> <?php echo formatTanggal($row['waktu_mulai'], true); ?></p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><strong>Nilai:</strong> <span class="badge bg-primary fs-6"><?php echo $row['nilai']; ?></span></p>
                                                            <p><strong>Status:</strong> <span class="badge <?php echo $row['status'] == 'lulus' ? 'bg-success' : 'bg-danger'; ?>"><?php echo strtoupper($row['status']); ?></span></p>
                                                            <p><strong>Durasi:</strong> <?php echo $row['waktu_selesai'] ? round((strtotime($row['waktu_selesai']) - strtotime($row['waktu_mulai'])) / 60, 0) : '?'; ?> menit</p>
                                                        </div>
                                                    </div>
                                                    <h6>Detail Jawaban</h6>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm">
                                                            <thead><tr><th>Soal</th><th>Jawaban</th><th>Kunci</th><th>Benar?</th></tr></thead>
                                                            <tbody>
                                                                <?php
                                                                $jawaban = fetchAll(
                                                                    "SELECT j.*, s.pertanyaan, s.jawaban_benar
                                                                     FROM jawaban_ujian j
                                                                     JOIN soal_ujian s ON j.soal_id = s.id
                                                                     WHERE j.hasil_ujian_id = ?",
                                                                    [$row['id']]
                                                                );
                                                                foreach ($jawaban as $j): ?>
                                                                <tr>
                                                                    <td><?php echo substr(htmlspecialchars($j['pertanyaan']), 0, 50); ?>...</td>
                                                                    <td><?php echo strtoupper($j['jawaban_peserta'] ?? '-'); ?></td>
                                                                    <td><?php echo strtoupper($j['jawaban_benar']); ?></td>
                                                                    <td><?php echo $j['is_benar'] ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>'; ?></td>
                                                                </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    <button class="btn btn-primary"><i class="fas fa-print me-2"></i> Cetak Sertifikat</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                 </td>
                             </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada data hasil ujian</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>