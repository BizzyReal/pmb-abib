<?php
// user/biodata.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('camaba');

$page_title = 'Biodata Saya';

$camaba = fetchOne(
    "SELECT b.*, j.nama_jurusan, j.kode_jurusan 
     FROM biodata_camaba b 
     LEFT JOIN jurusan j ON b.jurusan_id = j.id 
     WHERE b.user_id = ?",
    [$_SESSION['user_id']]
);

if (!$camaba) {
    $camaba = [
        'id' => null,
        'nama_lengkap' => '',
        'nik' => '',
        'tempat_lahir' => '',
        'tanggal_lahir' => '',
        'jenis_kelamin' => '',
        'alamat' => '',
        'no_hp' => '',
        'asal_sekolah' => '',
        'tahun_lulus' => '',
        'nama_ortu' => '',
        'pekerjaan_ortu' => '',
        'jurusan_id' => null,
        'status_verifikasi' => 'pending',
        'nama_jurusan' => null,
        'kode_jurusan' => null,
    ];
}

$biodata_lengkap = !empty($camaba['nama_lengkap']) && !empty($camaba['tempat_lahir']) && 
                   !empty($camaba['tanggal_lahir']) && !empty($camaba['jenis_kelamin']) && 
                   !empty($camaba['alamat']) && !empty($camaba['no_hp']) && 
                   !empty($camaba['asal_sekolah']) && !empty($camaba['tahun_lulus']) && 
                   !empty($camaba['nama_ortu']) && !empty($camaba['jurusan_id']);

// Status dan kunci
if ($camaba['status_verifikasi'] == 'verified') {
    $alert_class = 'success';
    $status_text = 'Terverifikasi';
    $status_message = 'Biodata Anda telah diverifikasi. Anda dapat mengikuti ujian.';
    $is_locked = true;
    $lock_message = 'Biodata telah terverifikasi, tidak dapat diubah.';
} elseif ($camaba['status_verifikasi'] == 'pending' && $biodata_lengkap) {
    $alert_class = 'warning';
    $status_text = 'Menunggu Verifikasi';
    $status_message = 'Biodata Anda sedang dalam proses verifikasi oleh admin.';
    $is_locked = true;
    $lock_message = 'Biodata sedang dalam proses verifikasi, tidak dapat diubah.';
} elseif ($camaba['status_verifikasi'] == 'pending' && !$biodata_lengkap) {
    $alert_class = 'info';
    $status_text = 'Belum Lengkap';
    $status_message = 'Silakan lengkapi biodata Anda.';
    $is_locked = false;
} else {
    $alert_class = 'danger';
    $status_text = 'Ditolak';
    $status_message = 'Biodata Anda ditolak. Silakan perbaiki data.';
    $is_locked = false;
}

$jurusan_list = fetchAll("SELECT * FROM jurusan WHERE aktif = 1 ORDER BY nama_jurusan");

// Proses simpan (hanya jika tidak terkunci)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$is_locked) {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $nik = trim($_POST['nik'] ?? '');
    $tempat_lahir = trim($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);
    $asal_sekolah = trim($_POST['asal_sekolah']);
    $tahun_lulus = (int)$_POST['tahun_lulus'];
    $nama_ortu = trim($_POST['nama_ortu']);
    $pekerjaan_ortu = trim($_POST['pekerjaan_ortu'] ?? '');
    $jurusan_id = (int)$_POST['jurusan_id'];

    $errors = [];
    if (empty($nama_lengkap)) $errors[] = "Nama lengkap harus diisi";
    if (empty($tempat_lahir)) $errors[] = "Tempat lahir harus diisi";
    if (empty($tanggal_lahir)) $errors[] = "Tanggal lahir harus diisi";
    if (empty($jenis_kelamin)) $errors[] = "Jenis kelamin harus dipilih";
    if (empty($alamat)) $errors[] = "Alamat harus diisi";
    if (empty($no_hp)) $errors[] = "No. HP harus diisi";
    if (empty($asal_sekolah)) $errors[] = "Asal sekolah harus diisi";
    if (empty($tahun_lulus)) $errors[] = "Tahun lulus harus diisi";
    if (empty($nama_ortu)) $errors[] = "Nama orang tua harus diisi";
    if (empty($jurusan_id)) $errors[] = "Jurusan harus dipilih";

    if (empty($errors)) {
        $update = execute(
            "UPDATE biodata_camaba SET 
                nama_lengkap = ?, nik = ?, tempat_lahir = ?, tanggal_lahir = ?, 
                jenis_kelamin = ?, alamat = ?, no_hp = ?, asal_sekolah = ?, 
                tahun_lulus = ?, nama_ortu = ?, pekerjaan_ortu = ?, jurusan_id = ?,
                status_verifikasi = 'pending'
             WHERE user_id = ?",
            [$nama_lengkap, $nik, $tempat_lahir, $tanggal_lahir, $jenis_kelamin,
             $alamat, $no_hp, $asal_sekolah, $tahun_lulus, $nama_ortu,
             $pekerjaan_ortu, $jurusan_id, $_SESSION['user_id']]
        );
        if ($update) {
            setFlashMessage('success', 'Biodata berhasil disimpan! Menunggu verifikasi admin.');
            header("Location: biodata.php");
            exit();
        } else {
            $error = "Gagal menyimpan biodata. Coba lagi.";
        }
    } else {
        $error = implode("<br>", $errors);
    }
    // Refresh data
    $camaba = fetchOne(
        "SELECT b.*, j.nama_jurusan, j.kode_jurusan 
         FROM biodata_camaba b 
         LEFT JOIN jurusan j ON b.jurusan_id = j.id 
         WHERE b.user_id = ?",
        [$_SESSION['user_id']]
    );
    if (!$camaba) $camaba = [];
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Biodata Saya</h4>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="content-area">
        <?php showFlashMessage(); ?>
        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="alert alert-<?php echo $alert_class; ?> mb-4">
            <h6 class="mb-1">Status Verifikasi: <?php echo $status_text; ?></h6>
            <p class="mb-0"><?php echo $status_message; ?></p>
        </div>

        <?php if ($is_locked): ?>
        <div class="alert alert-info"><i class="fas fa-lock me-2"></i><?php echo $lock_message; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">Form Biodata</div>
            <div class="card-body">
                <form method="POST" id="biodataForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_lengkap" value="<?php echo htmlspecialchars($camaba['nama_lengkap'] ?? ''); ?>" <?php echo $is_locked ? 'disabled' : ''; ?> required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-control" name="nik" maxlength="16" value="<?php echo htmlspecialchars($camaba['nik'] ?? ''); ?>" <?php echo $is_locked ? 'disabled' : ''; ?>>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="tempat_lahir" value="<?php echo htmlspecialchars($camaba['tempat_lahir'] ?? ''); ?>" <?php echo $is_locked ? 'disabled' : ''; ?> required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                            <?php
                            $tgl_lahir = $camaba['tanggal_lahir'] ?? '';
                            if (in_array($tgl_lahir, ['0000-00-00', '2000-01-01'])) $tgl_lahir = '';
                            ?>
                            <input type="date" class="form-control" name="tanggal_lahir" value="<?php echo $tgl_lahir; ?>" <?php echo $is_locked ? 'disabled' : ''; ?> required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" name="jenis_kelamin" <?php echo $is_locked ? 'disabled' : ''; ?> required>
                                <option value="">Pilih</option>
                                <option value="L" <?php echo ($camaba['jenis_kelamin'] ?? '') == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                                <option value="P" <?php echo ($camaba['jenis_kelamin'] ?? '') == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP/WA <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" name="no_hp" value="<?php echo htmlspecialchars($camaba['no_hp'] ?? ''); ?>" <?php echo $is_locked ? 'disabled' : ''; ?> required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Alamat <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="alamat" rows="2" <?php echo $is_locked ? 'disabled' : ''; ?> required><?php echo htmlspecialchars($camaba['alamat'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Asal Sekolah <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="asal_sekolah" value="<?php echo htmlspecialchars($camaba['asal_sekolah'] ?? ''); ?>" <?php echo $is_locked ? 'disabled' : ''; ?> required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tahun Lulus <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="tahun_lulus" min="2000" max="<?php echo date('Y'); ?>" value="<?php echo htmlspecialchars($camaba['tahun_lulus'] ?? ''); ?>" <?php echo $is_locked ? 'disabled' : ''; ?> required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Orang Tua <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_ortu" value="<?php echo htmlspecialchars($camaba['nama_ortu'] ?? ''); ?>" <?php echo $is_locked ? 'disabled' : ''; ?> required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pekerjaan Orang Tua</label>
                            <input type="text" class="form-control" name="pekerjaan_ortu" value="<?php echo htmlspecialchars($camaba['pekerjaan_ortu'] ?? ''); ?>" <?php echo $is_locked ? 'disabled' : ''; ?>>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Pilih Jurusan <span class="text-danger">*</span></label>
                            <div class="row">
                                <?php foreach ($jurusan_list as $jurusan): ?>
                                <div class="col-md-6 mb-2">
                                    <div class="border rounded p-2 <?php echo ($camaba['jurusan_id'] ?? 0) == $jurusan['id'] ? 'bg-primary text-white' : ''; ?>" style="cursor:pointer;" onclick="selectJurusan(this, <?php echo $jurusan['id']; ?>)">
                                        <input type="radio" name="jurusan_id" value="<?php echo $jurusan['id']; ?>" <?php echo ($camaba['jurusan_id'] ?? 0) == $jurusan['id'] ? 'checked' : ''; ?> <?php echo $is_locked ? 'disabled' : ''; ?> class="d-none">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($jurusan['nama_jurusan']); ?></h6>
                                        <small>Kode: <?php echo $jurusan['kode_jurusan']; ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                        <?php if (!$is_locked): ?>
                        <button type="button" class="btn btn-primary" id="confirmSaveBtn">
                            <i class="fas fa-save me-2"></i> Simpan Biodata
                        </button>
                        <?php else: ?>
                        <button type="button" class="btn btn-secondary" disabled><i class="fas fa-lock me-2"></i>Terkunci</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Simpan Biodata</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin data yang diisi sudah benar?</p>
                <p class="text-warning">Setelah disimpan, biodata akan dikunci dan tidak dapat diubah sampai diverifikasi oleh admin.</p>
                <p class="text-danger">Pastikan semua data sudah lengkap dan benar!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="submitFormBtn">Ya, Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
function selectJurusan(element, id) {
    document.querySelectorAll('.border.rounded').forEach(el => el.classList.remove('bg-primary', 'text-white'));
    element.classList.add('bg-primary', 'text-white');
    element.querySelector('input[type="radio"]').checked = true;
}

document.getElementById('confirmSaveBtn').addEventListener('click', function() {
    // Validasi sederhana
    const form = document.getElementById('biodataForm');
    const required = form.querySelectorAll('[required]');
    let valid = true;
    required.forEach(field => {
        if (!field.value.trim()) valid = false;
    });
    if (!valid) {
        alert('Harap lengkapi semua field yang bertanda *');
        return;
    }
    // Tampilkan modal konfirmasi
    new bootstrap.Modal(document.getElementById('confirmSaveModal')).show();
});

document.getElementById('submitFormBtn').addEventListener('click', function() {
    document.getElementById('biodataForm').submit();
});
</script>

<?php include 'includes/footer.php'; ?>