<?php
// user/dashboard.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('camaba');

$page_title = 'Dashboard';

// Ambil data camaba
$camaba = fetchOne(
    "SELECT b.*, j.nama_jurusan, j.kode_jurusan, j.passing_grade 
     FROM biodata_camaba b 
     LEFT JOIN jurusan j ON b.jurusan_id = j.id 
     WHERE b.user_id = ?",
    [$_SESSION['user_id']]
);

if (!$camaba) {
    $camaba = [
        'id' => null,
        'nama_lengkap' => null,
        'tempat_lahir' => null,
        'tanggal_lahir' => null,
        'jenis_kelamin' => null,
        'alamat' => null,
        'no_hp' => null,
        'asal_sekolah' => null,
        'tahun_lulus' => null,
        'nama_ortu' => null,
        'pekerjaan_ortu' => null,
        'jurusan_id' => null,
        'status_verifikasi' => 'pending',
        'nama_jurusan' => null,
        'kode_jurusan' => null,
        'passing_grade' => null
    ];
}

// Ambil hasil ujian
$hasil = null;
if ($camaba['id']) {
    $hasil = fetchOne(
        "SELECT h.*, j.passing_grade as pg 
         FROM hasil_ujian h 
         LEFT JOIN jurusan j ON h.jurusan_id = j.id 
         WHERE h.biodata_id = ? 
         ORDER BY h.waktu_mulai DESC LIMIT 1",
        [$camaba['id']]
    );
}

$passing_grade = $camaba['passing_grade'] ?? 70;
if ($hasil && !empty($hasil['pg'])) {
    $passing_grade = $hasil['pg'];
}
$nilai = $hasil ? ($hasil['nilai'] ?? '-') : '-';

$token_aktif = null;
if ($camaba['id']) {
    $token_aktif = fetchOne(
        "SELECT id FROM token_ujian WHERE biodata_id = ? AND digunakan = '0'",
        [$camaba['id']]
    );
}

$daftar_ulang = null;
if ($camaba['id']) {
    $daftar_ulang = fetchOne(
        "SELECT * FROM daftar_ulang WHERE biodata_id = ?",
        [$camaba['id']]
    );
}

// Cek kelengkapan biodata
$biodata_lengkap = false;
if ($camaba['id']) {
    $biodata_lengkap = !empty($camaba['tempat_lahir']) && !empty($camaba['tanggal_lahir']) && 
                       !empty($camaba['alamat']) && !empty($camaba['no_hp']) && 
                       !empty($camaba['asal_sekolah']) && !empty($camaba['nama_ortu']);
}

// Status steps
$status_steps = [
    'register' => ['label' => 'Registrasi', 'done' => true],
    'biodata' => ['label' => 'Lengkapi Biodata', 'done' => $biodata_lengkap],
    'verifikasi' => ['label' => 'Verifikasi', 'done' => $camaba['id'] && $camaba['status_verifikasi'] == 'verified'],
    'ujian' => ['label' => 'Ujian', 'done' => !empty($hasil)],
    'hasil' => ['label' => 'Hasil Ujian', 'done' => !empty($hasil) && $hasil['status'] != ''],
    'daftar_ulang' => ['label' => 'Daftar Ulang', 'done' => !empty($daftar_ulang)]
];

$completed = 0;
foreach ($status_steps as $step) if ($step['done']) $completed++;
$progress = ($completed / count($status_steps)) * 100;

// ==================== NOTIFIKASI DINAMIS ====================
$notifications = [];

// 1. Token aktif
if ($token_aktif) {
    $notifications[] = [
        'type' => 'info',
        'message' => '🎯 Anda memiliki token ujian aktif! Silakan klik menu Ujian Online untuk memulai.',
        'dismissible' => true
    ];
}

// 2. Hasil ujian (jika sudah ada)
if ($hasil) {
    if ($hasil['status'] == 'lulus') {
        if (!$daftar_ulang) {
            $notifications[] = [
                'type' => 'success',
                'message' => '🏆 Selamat! Anda LULUS ujian seleksi. Silakan segera melakukan daftar ulang.',
                'dismissible' => true
            ];
        }
    } else {
        $notifications[] = [
            'type' => 'danger',
            'message' => '😢 Maaf, Anda TIDAK LULUS ujian seleksi. Silakan coba lagi di gelombang berikutnya.',
            'dismissible' => true
        ];
    }
}

// 3. Status verifikasi – hanya jika biodata lengkap
if ($camaba['id']) {
    if ($camaba['status_verifikasi'] == 'pending') {
        if ($biodata_lengkap) {
            // Biodata sudah lengkap, menunggu verifikasi admin
            $notifications[] = [
                'type' => 'warning',
                'message' => '⏳ Biodata Anda sedang diverifikasi oleh admin. Mohon tunggu.',
                'dismissible' => false
            ];
        } else {
            // Biodata belum lengkap – sudah ditangani di bawah
            // Tidak perlu notifikasi tambahan
        }
    } elseif ($camaba['status_verifikasi'] == 'rejected') {
        $notifications[] = [
            'type' => 'danger',
            'message' => '❌ Biodata Anda ditolak. Silakan perbaiki dan kirim ulang.',
            'dismissible' => false
        ];
    }
}

// 4. Daftar ulang
if ($daftar_ulang) {
    if ($daftar_ulang['status'] == 'approved') {
        $notifications[] = [
            'type' => 'success',
            'message' => '✅ Daftar ulang Anda telah disetujui! Selamat menjadi mahasiswa baru.',
            'dismissible' => true
        ];
    } elseif ($daftar_ulang['status'] == 'pending') {
        $notifications[] = [
            'type' => 'warning',
            'message' => '📝 Daftar ulang Anda sedang diproses. Tunggu konfirmasi admin.',
            'dismissible' => true
        ];
    }
}

// 5. Biodata belum lengkap (prioritas rendah)
if (!$biodata_lengkap) {
    $notifications[] = [
        'type' => 'secondary',
        'message' => '✏️ Biodata Anda belum lengkap. Silakan lengkapi untuk melanjutkan.',
        'dismissible' => false
    ];
}
// ========================================================

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Dashboard</h4>
        <div class="topbar-actions">
            <span class="text-muted">Selamat datang, <strong><?php echo htmlspecialchars($camaba['nama_lengkap'] ?? $_SESSION['username']); ?></strong>!</span>
        </div>
    </div>
    <div class="content-area">
        <?php showFlashMessage(); ?>

        <?php if (isset($_GET['info']) && $_GET['info'] == 'belum_lulus'): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> Anda belum lulus ujian seleksi. Silakan ikuti ujian terlebih dahulu.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php foreach ($notifications as $notif): ?>
            <div class="alert alert-<?php echo $notif['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $notif['message']; ?>
                <?php if ($notif['dismissible']): ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="welcome-card card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2">Selamat Datang!</h2>
                        <p class="mb-0 opacity-75">Tahun Akademik 2024/2025 - Gelombang 1</p>
                        <p class="mt-2 mb-0">Lengkapi biodata Anda dan ikuti ujian seleksi.</p>
                    </div>
                    <div class="col-md-4 text-end"><i class="fas fa-graduation-cap fa-4x opacity-25"></i></div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-tasks me-2 text-primary"></i>Progress Pendaftaran</h5>
                <div class="progress mb-3" style="height: 20px;">
                    <div class="progress-bar bg-success" style="width: <?php echo $progress; ?>%"><?php echo round($progress); ?>%</div>
                </div>
                <div class="row text-center">
                    <?php foreach ($status_steps as $step): ?>
                    <div class="col-4 col-md-2 mb-2">
                        <div class="p-2 rounded <?php echo $step['done'] ? 'bg-success text-white' : 'bg-light'; ?>">
                            <i class="fas fa-<?php echo $step['done'] ? 'check' : 'clock'; ?> mb-1 d-block"></i>
                            <small><?php echo $step['label']; ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Biodata</h6>
                        <h5 class="mb-0"><?php echo $biodata_lengkap ? '<span class="text-success">Lengkap</span>' : '<span class="text-secondary">Belum Lengkap</span>'; ?></h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Verifikasi</h6>
                        <h5 class="mb-0">
                            <?php if ($camaba['id'] && $camaba['status_verifikasi'] == 'verified'): ?>
                                <span class="text-success">Terverifikasi</span>
                            <?php elseif ($camaba['id'] && $camaba['status_verifikasi'] == 'pending'): ?>
                                <span class="text-warning">Menunggu</span>
                            <?php else: ?>
                                <span class="text-secondary">-</span>
                            <?php endif; ?>
                        </h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Ujian</h6>
                        <h5 class="mb-0"><?php echo $hasil ? '<span class="text-success">Selesai</span>' : ($token_aktif ? '<span class="text-info">Token Tersedia</span>' : '<span class="text-secondary">Belum</span>'); ?></h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Daftar Ulang</h6>
                        <h5 class="mb-0"><?php echo $daftar_ulang ? ($daftar_ulang['status'] == 'approved' ? '<span class="text-success">Disetujui</span>' : '<span class="text-warning">Menunggu</span>') : '<span class="text-secondary">Belum</span>'; ?></h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">Informasi Akademik</div>
                    <div class="card-body">
                        <table class="table table-borderless">
                              <tr><th width="30%">Nama Lengkap</th><td><?php echo htmlspecialchars($camaba['nama_lengkap'] ?? '-'); ?></td></tr>
                              <tr><th>Jurusan Pilihan</th><td><?php echo htmlspecialchars($camaba['nama_jurusan'] ?? 'Belum memilih'); ?></td></tr>
                              <tr><th>Passing Grade</th><td><?php echo $passing_grade; ?></td></tr>
                              <tr><th>Nilai Ujian</th><td><?php echo $nilai; ?></td></tr>
                              <tr><th>Status Kelulusan</th><td><?php echo $hasil ? ($hasil['status'] == 'lulus' ? '<span class="badge bg-success">LULUS</span>' : '<span class="badge bg-danger">TIDAK LULUS</span>') : '-'; ?></td></tr>
                         </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">Akses Cepat</div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="biodata.php" class="btn btn-outline-primary">Lengkapi Biodata</a>
                            <a href="ujian.php" class="btn btn-outline-success <?php echo (!$camaba['id'] || $camaba['status_verifikasi'] != 'verified') ? 'disabled' : ''; ?>">Ujian Online</a>
                            <a href="hasil.php" class="btn btn-outline-info <?php echo !$hasil ? 'disabled' : ''; ?>">Lihat Hasil</a>
                            <a href="daftar_ulang.php" class="btn btn-outline-danger <?php echo (!$hasil || $hasil['status'] != 'lulus') ? 'disabled' : ''; ?>">Daftar Ulang</a>
                        </div>
                    </div>
                </div>
                <div class="card mt-4">
                    <div class="card-header">Pengumuman</div>
                    <div class="card-body p-0">
                        <?php
                        $pengumuman = fetchAll("SELECT * FROM pengumuman ORDER BY created_at DESC LIMIT 3");
                        if ($pengumuman):
                        ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($pengumuman as $p): ?>
                            <div class="list-group-item">
                                <h6 class="mb-1"><?php echo htmlspecialchars($p['judul']); ?></h6>
                                <p class="mb-1 small text-muted"><?php echo substr(htmlspecialchars($p['isi']), 0, 100); ?>...</p>
                                <small class="text-muted"><?php echo formatTanggal($p['created_at']); ?></small>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <p class="text-muted text-center py-3">Belum ada pengumuman</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>