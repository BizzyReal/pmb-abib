<?php
// user/includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
require_once dirname(__DIR__) . '/../config/config.php';

$camaba = fetchOne("SELECT b.*, j.nama_jurusan FROM biodata_camaba b LEFT JOIN jurusan j ON b.jurusan_id = j.id WHERE b.user_id = ?", [$_SESSION['user_id']]);
$nama = $camaba['nama_lengkap'] ?? $_SESSION['username'];
$jurusan = $camaba['nama_jurusan'] ?? 'Calon Mahasiswa';

// Cek status kelulusan
$lulus = false;
if ($camaba && $camaba['id']) {
    $hasil = fetchOne("SELECT status FROM hasil_ujian WHERE biodata_id = ? ORDER BY waktu_mulai DESC LIMIT 1", [$camaba['id']]);
    $lulus = ($hasil && $hasil['status'] == 'lulus');
}

// Hitung jumlah token aktif untuk badge
$token_count = 0;
if ($camaba && $camaba['id']) {
    $token_data = fetchOne("SELECT COUNT(*) as total FROM token_ujian WHERE biodata_id = ? AND digunakan = '0'", [$camaba['id']]);
    $token_count = $token_data['total'] ?? 0;
}
?>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="sidebar-brand">
            <i class="fas fa-user-graduate me-2"></i>PMB UNIV
        </a>
    </div>
    <div class="sidebar-user">
        <div class="avatar"><i class="fas fa-user"></i></div>
        <h6><?php echo htmlspecialchars($nama); ?></h6>
        <small class="text-white-50"><?php echo htmlspecialchars($jurusan); ?></small>
        <div class="mt-2">
            <?php if ($camaba && $camaba['status_verifikasi'] == 'verified'): ?>
                <span class="badge bg-success"><i class="fas fa-check me-1"></i>Terverifikasi</span>
            <?php elseif ($camaba && $camaba['status_verifikasi'] == 'pending'): ?>
                <span class="badge bg-warning"><i class="fas fa-clock me-1"></i>Menunggu</span>
            <?php else: ?>
                <span class="badge bg-secondary">Belum Lengkap</span>
            <?php endif; ?>
        </div>
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="biodata.php" class="<?php echo $current_page == 'biodata.php' ? 'active' : ''; ?>"><i class="fas fa-user"></i> Biodata Saya</a></li>
        <li><a href="ujian.php" class="<?php echo $current_page == 'ujian.php' ? 'active' : ''; ?>"><i class="fas fa-file-alt"></i> Ujian Online
            <?php if ($token_count > 0): ?>
                <span class="badge bg-danger ms-2"><?php echo $token_count; ?></span>
            <?php endif; ?>
        </a></li>
        <li><a href="hasil.php" class="<?php echo $current_page == 'hasil.php' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Hasil Ujian</a></li>
        <li>
            <?php if ($lulus): ?>
                <a href="daftar_ulang.php" class="<?php echo $current_page == 'daftar_ulang.php' ? 'active' : ''; ?>">
                    <i class="fas fa-clipboard-check"></i> Daftar Ulang
                </a>
            <?php else: ?>
                <a href="#" onclick="showDaftarUlangWarning(); return false;" style="cursor: pointer;">
                    <i class="fas fa-clipboard-check"></i> Daftar Ulang
                </a>
            <?php endif; ?>
        </li>
        <li><a href="pengumuman.php" class="<?php echo $current_page == 'pengumuman.php' ? 'active' : ''; ?>"><i class="fas fa-bullhorn"></i> Pengumuman</a></li>
        <li><a href="profil.php" class="<?php echo $current_page == 'profil.php' ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Pengaturan Akun</a></li>
        <li class="mt-3"><a href="../auth/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</aside>

<!-- Modal Peringatan Daftar Ulang -->
<div class="modal fade" id="daftarUlangWarningModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">⛔ Akses Ditolak</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Anda belum dapat mengakses halaman Daftar Ulang.</p>
                <p>Silakan selesaikan alur pendaftaran berikut:</p>
                <ul>
                    <li>✅ <strong>Lengkapi Biodata</strong> (pastikan semua field terisi)</li>
                    <li>✅ <strong>Verifikasi oleh Admin</strong> (status menjadi "Terverifikasi")</li>
                    <li>✅ <strong>Ikuti Ujian Online</strong> dan dapatkan token</li>
                    <li>✅ <strong>Dinyatakan LULUS</strong> (nilai ≥ passing grade)</li>
                </ul>
                <p class="text-warning">Setelah semua tahap selesai, menu Daftar Ulang akan aktif.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="dashboard.php" class="btn btn-primary">Lihat Status Pendaftaran</a>
            </div>
        </div>
    </div>
</div>

<script>
function showDaftarUlangWarning() {
    new bootstrap.Modal(document.getElementById('daftarUlangWarningModal')).show();
}
</script>