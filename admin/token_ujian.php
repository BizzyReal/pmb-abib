<?php
// admin/token_ujian.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('admin');

$page_title = 'Token Ujian';

// Generate token (now handled by modal, but keep GET for backup)
if (isset($_GET['generate']) && isset($_GET['biodata_id'])) {
    $biodata_id = (int)$_GET['biodata_id'];
    $sudah_ujian = fetchOne("SELECT id FROM hasil_ujian WHERE biodata_id = ?", [$biodata_id]);
    if ($sudah_ujian) {
        setFlashMessage('danger', 'Camaba ini sudah pernah mengikuti ujian. Tidak dapat generate token baru.');
    } else {
        $existing = fetchOne("SELECT id FROM token_ujian WHERE biodata_id = ? AND digunakan = '0'", [$biodata_id]);
        if ($existing) {
            setFlashMessage('warning', 'Camaba ini masih memiliki token aktif!');
        } else {
            $token = generateToken(10);
            execute("INSERT INTO token_ujian (biodata_id, token, digunakan) VALUES (?, ?, '0')", [$biodata_id, $token]);
            setFlashMessage('success', 'Token berhasil digenerate: ' . $token);
        }
    }
    header("Location: token_ujian.php");
    exit();
}

// Ambil camaba yang eligible (terverifikasi, belum ujian, belum punya token aktif)
$camaba_list = fetchAll(
    "SELECT b.*, u.email, j.nama_jurusan,
            (SELECT token FROM token_ujian WHERE biodata_id = b.id AND digunakan = '0' ORDER BY tanggal_dibuat DESC LIMIT 1) as token_aktif
     FROM biodata_camaba b
     JOIN users u ON b.user_id = u.id
     LEFT JOIN jurusan j ON b.jurusan_id = j.id
     WHERE b.status_verifikasi = 'verified'
       AND NOT EXISTS (SELECT 1 FROM hasil_ujian WHERE biodata_id = b.id)
     ORDER BY b.tanggal_daftar DESC"
);

// Ambil semua token (riwayat)
$token_list = fetchAll(
    "SELECT t.*, b.nama_lengkap, u.email
     FROM token_ujian t
     JOIN biodata_camaba b ON t.biodata_id = b.id
     JOIN users u ON b.user_id = u.id
     ORDER BY t.tanggal_dibuat DESC LIMIT 50"
);

$total_token = fetchOne("SELECT COUNT(*) as total FROM token_ujian")['total'] ?? 0;
$token_aktif = fetchOne("SELECT COUNT(*) as total FROM token_ujian WHERE digunakan = '0'")['total'] ?? 0;
$token_digunakan = fetchOne("SELECT COUNT(*) as total FROM token_ujian WHERE digunakan = '1'")['total'] ?? 0;

include 'includes/header.php';
include 'includes/admin_sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Token Ujian</h4>
    </div>
    <div class="content-area">
        <?php showFlashMessage(); ?>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Total Token</h6>
                        <h3><?php echo $total_token; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Token Aktif</h6>
                        <h3><?php echo $token_aktif; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <h6 class="text-muted">Token Digunakan</h6>
                        <h3><?php echo $token_digunakan; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2 text-success"></i> Generate Token</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                             <tr>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Token Aktif</th>
                                <th>Aksi</th>
                             </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($camaba_list as $c): ?>
                             <tr>
                                 <td>
                                    <h6 class="mb-0"><?php echo htmlspecialchars($c['nama_lengkap']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($c['email']); ?></small>
                                 </td>
                                 <td><?php echo htmlspecialchars($c['nama_jurusan'] ?: '-'); ?></td>
                                 <td>
                                    <?php if ($c['token_aktif']): ?>
                                        <code class="bg-light px-2 py-1 rounded"><?php echo $c['token_aktif']; ?></code>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                 </td>
                                 <td>
                                    <?php if (!$c['token_aktif']): ?>
                                        <button class="btn btn-primary btn-sm generate-token-btn" 
                                                data-id="<?php echo $c['id']; ?>" 
                                                data-name="<?php echo htmlspecialchars($c['nama_lengkap']); ?>"
                                                data-bs-toggle="modal" data-bs-target="#confirmTokenModal">
                                            <i class="fas fa-key me-1"></i> Generate
                                        </button>
                                    <?php else: ?>
                                        <span class="badge bg-success"><i class="fas fa-check me-1"></i> Sudah Ada</span>
                                    <?php endif; ?>
                                 </td>
                             </tr>
                            <?php endforeach; ?>
                            <?php if (empty($camaba_list)): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">Tidak ada camaba yang memenuhi syarat untuk generate token.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history me-2 text-info"></i> Riwayat Token</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                             <tr>
                                <th>Token</th>
                                <th>Nama</th>
                                <th>Dibuat</th>
                                <th>Status</th>
                             </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($token_list as $t): ?>
                             <tr>
                                 <td><code><?php echo $t['token']; ?></code></td>
                                 <td><?php echo htmlspecialchars($t['nama_lengkap']); ?></td>
                                 <td><?php echo formatTanggal($t['tanggal_dibuat'], true); ?></td>
                                 <td>
                                    <?php if ($t['digunakan'] == '1'): ?>
                                        <span class="badge bg-info">Digunakan</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Aktif</span>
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

<!-- Modal Konfirmasi Generate Token -->
<div class="modal fade" id="confirmTokenModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Generate Token</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin generate token untuk <strong id="tokenName"></strong>?</p>
                <p class="text-warning">Token akan digunakan untuk ujian online dan hanya bisa digunakan satu kali.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="confirmGenerateBtn" class="btn btn-primary">Ya, Generate</a>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.generate-token-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const name = this.dataset.name;
        document.getElementById('tokenName').innerText = name;
        const confirmBtn = document.getElementById('confirmGenerateBtn');
        confirmBtn.href = 'token_ujian.php?generate=1&biodata_id=' + id;
    });
});
</script>

<?php include 'includes/footer.php'; ?>