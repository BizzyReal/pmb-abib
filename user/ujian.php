<?php
// user/ujian.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('camaba');

$camaba = fetchOne(
    "SELECT b.*, j.nama_jurusan, j.kode_jurusan, j.jumlah_soal, j.waktu_ujian, j.passing_grade 
     FROM biodata_camaba b 
     LEFT JOIN jurusan j ON b.jurusan_id = j.id 
     WHERE b.user_id = ?",
    [$_SESSION['user_id']]
);

if (!$camaba || $camaba['status_verifikasi'] != 'verified') {
    setFlashMessage('warning', 'Biodata Anda belum terverifikasi.');
    header("Location: dashboard.php");
    exit();
}

// Cek apakah sudah pernah ujian
$existing_exam = fetchOne("SELECT id FROM hasil_ujian WHERE biodata_id = ?", [$camaba['id']]);
if ($existing_exam) {
    include 'includes/header.php';
    include 'includes/sidebar.php';
    ?>
    <div class="main-content">
        <div class="topbar"><h4 class="topbar-title">Ujian Online</h4></div>
        <div class="content-area">
            <div class="card text-center py-5">
                <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
                <h3>Anda Sudah Mengikuti Ujian</h3>
                <p class="text-muted">Anda sudah menyelesaikan ujian seleksi. Silakan lihat hasilnya di menu Hasil Ujian.</p>
                <a href="hasil.php" class="btn btn-primary">Lihat Hasil Ujian</a>
            </div>
        </div>
    </div>
    <?php include 'includes/footer.php'; exit();
}

$token = fetchOne(
    "SELECT * FROM token_ujian WHERE biodata_id = ? AND digunakan = '0' ORDER BY tanggal_dibuat DESC LIMIT 1",
    [$camaba['id']]
);

if (!$token) {
    $page_title = 'Ujian Online - Menunggu Token';
    include 'includes/header.php';
    include 'includes/sidebar.php';
    ?>
    <div class="main-content">
        <div class="topbar"><h4 class="topbar-title">Ujian Online</h4></div>
        <div class="content-area">
            <div class="card text-center py-5">
                <i class="fas fa-key fa-5x text-muted mb-4"></i>
                <h3>Menunggu Token Ujian</h3>
                <p class="text-muted">Anda belum memiliki token ujian. Silakan hubungi admin.</p>
                <a href="dashboard.php" class="btn btn-primary">Kembali</a>
            </div>
        </div>
    </div>
    <?php include 'includes/footer.php'; exit();
}

$soal_list = fetchAll(
    "SELECT s.*, m.nama_mapel 
     FROM soal_ujian s 
     JOIN mapel m ON s.mapel_id = m.id 
     JOIN jurusan_mapel jm ON jm.mapel_id = s.mapel_id 
     WHERE jm.jurusan_id = ? AND s.aktif = 1 
     ORDER BY RAND() LIMIT ?",
    [$camaba['jurusan_id'], $camaba['jumlah_soal']]
);

if (empty($soal_list)) {
    setFlashMessage('danger', 'Belum ada soal untuk jurusan ini. Hubungi admin.');
    header("Location: dashboard.php");
    exit();
}

$waktu_ujian = $camaba['waktu_ujian'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_ujian'])) {
    $jawaban = $_POST['jawaban'] ?? [];
    $waktu_mulai = $_POST['waktu_mulai'];

    $benar = $salah = $kosong = 0;
    $total_nilai = 0;
    foreach ($soal_list as $soal) {
        $jawab = $jawaban[$soal['id']] ?? null;
        if (is_null($jawab)) {
            $kosong++;
        } elseif ($jawab == $soal['jawaban_benar']) {
            $benar++;
            $total_nilai += $soal['poin'];
        } else {
            $salah++;
        }
    }
    $max_nilai = array_sum(array_column($soal_list, 'poin'));
    $nilai_akhir = $max_nilai > 0 ? round(($total_nilai / $max_nilai) * 100, 2) : 0;
    $status = $nilai_akhir >= $camaba['passing_grade'] ? 'lulus' : 'tidak_lulus';

    execute(
        "INSERT INTO hasil_ujian (biodata_id, jurusan_id, token_id, jumlah_soal, jawaban_benar, jawaban_salah, nilai, status, waktu_mulai, waktu_selesai) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
        [$camaba['id'], $camaba['jurusan_id'], $token['id'], count($soal_list), $benar, $salah, $nilai_akhir, $status, $waktu_mulai]
    );
    $hasil_id = lastInsertId();

    foreach ($soal_list as $soal) {
        $jawab = $jawaban[$soal['id']] ?? null;
        $is_benar = ($jawab == $soal['jawaban_benar']) ? 'benar' : 'salah';
        execute(
            "INSERT INTO jawaban_camaba (hasil_ujian_id, soal_id, jawaban_pilihan, status) VALUES (?, ?, ?, ?)",
            [$hasil_id, $soal['id'], $jawab, $is_benar]
        );
    }

    execute("UPDATE token_ujian SET digunakan = '1', tanggal_digunakan = NOW() WHERE id = ?", [$token['id']]);

    setFlashMessage('success', "Ujian selesai! Nilai Anda: $nilai_akhir");
    header("Location: hasil.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Online - PMB Universitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f7fb; }
        .timer-container { position: fixed; top: 0; left: 0; right: 0; background: #dc3545; color: white; padding: 15px; text-align: center; z-index: 1000; display: none; }
        .timer { font-size: 2rem; font-weight: bold; }
        .main-content { margin-top: 80px; padding: 20px; }
        .soal-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; }
        .soal-nomor { background: #4361ee; color: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 15px; }
        .jawaban-option { border: 2px solid #e9ecef; border-radius: 8px; padding: 12px 15px; margin-bottom: 10px; cursor: pointer; }
        .jawaban-option.selected { border-color: #4361ee; background: #e7f1ff; }
        .btn-submit { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border: none; padding: 15px 40px; font-size: 1.1rem; font-weight: 600; }
        .info-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; }
        #formUjian { display: none; }
    </style>
</head>
<body>
<div class="timer-container" id="timerContainer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 text-md-start"><small>Sisa Waktu</small></div>
            <div class="col-md-4"><div class="timer" id="timer">00:00:00</div></div>
            <div class="col-md-4 text-md-end"><small>Token: <strong><?php echo htmlspecialchars($token['token']); ?></strong></small></div>
        </div>
    </div>
</div>
<div class="main-content">
    <div class="container">
        <div class="info-card">
            <div class="row">
                <div class="col-md-6"><h5><i class="fas fa-user me-2 text-primary"></i><?php echo htmlspecialchars($camaba['nama_lengkap']); ?></h5><p class="mb-0 text-muted"><?php echo htmlspecialchars($camaba['nama_jurusan']); ?></p></div>
                <div class="col-md-6 text-md-end"><span class="badge bg-primary fs-6"><?php echo count($soal_list); ?> Soal</span><span class="badge bg-info fs-6 ms-2"><?php echo $waktu_ujian; ?> Menit</span></div>
            </div>
        </div>
        <form method="POST" id="formUjian">
            <input type="hidden" name="waktu_mulai" value="<?php echo date('Y-m-d H:i:s'); ?>">
            <?php $no = 1; foreach ($soal_list as $soal): ?>
            <div class="soal-card">
                <div class="soal-nomor"><?php echo $no; ?></div>
                <h5 class="mb-3"><?php echo nl2br(htmlspecialchars($soal['pertanyaan'])); ?></h5>
                <div class="jawaban-options">
                    <label class="jawaban-option d-block"><input type="radio" name="jawaban[<?php echo $soal['id']; ?>]" value="a"> <strong>A.</strong> <?php echo htmlspecialchars($soal['pilihan_a']); ?></label>
                    <label class="jawaban-option d-block"><input type="radio" name="jawaban[<?php echo $soal['id']; ?>]" value="b"> <strong>B.</strong> <?php echo htmlspecialchars($soal['pilihan_b']); ?></label>
                    <label class="jawaban-option d-block"><input type="radio" name="jawaban[<?php echo $soal['id']; ?>]" value="c"> <strong>C.</strong> <?php echo htmlspecialchars($soal['pilihan_c']); ?></label>
                    <label class="jawaban-option d-block"><input type="radio" name="jawaban[<?php echo $soal['id']; ?>]" value="d"> <strong>D.</strong> <?php echo htmlspecialchars($soal['pilihan_d']); ?></label>
                </div>
            </div>
            <?php $no++; endforeach; ?>
            <div class="text-center mb-5">
                <button type="button" class="btn btn-success btn-submit" id="submitBtn" style="display: none;">Kumpulkan Jawaban</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Mulai Ujian -->
<div class="modal fade" id="confirmStartModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Mulai Ujian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Pastikan Anda siap mengerjakan ujian ini.</p>
                <ul>
                    <li>Jumlah soal: <strong><?php echo count($soal_list); ?> soal</strong></li>
                    <li>Waktu: <strong><?php echo $waktu_ujian; ?> menit</strong></li>
                    <li>Ujian hanya dapat dilakukan <strong>sekali</strong>.</li>
                    <li>Jangan tinggalkan halaman ini selama ujian berlangsung.</li>
                </ul>
                <p class="text-danger">Jika Anda memulai, timer akan berjalan dan tidak dapat dihentikan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelBtn">Batal</button>
                <button type="button" class="btn btn-primary" id="startBtn">Mulai Ujian</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Kumpulkan Jawaban -->
<div class="modal fade" id="confirmSubmitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Pengumpulan Jawaban</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin mengumpulkan jawaban?</p>
                <p>Pastikan semua jawaban sudah Anda pilih. Setelah dikumpulkan, Anda tidak dapat mengubah jawaban lagi.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="confirmSubmitBtn">Ya, Kumpulkan</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Tampilkan modal konfirmasi mulai ujian
var confirmStartModal = new bootstrap.Modal(document.getElementById('confirmStartModal'), {
    backdrop: 'static',
    keyboard: false
});
confirmStartModal.show();

document.getElementById('cancelBtn').addEventListener('click', function() {
    window.location.href = 'dashboard.php';
});

document.getElementById('startBtn').addEventListener('click', function() {
    confirmStartModal.hide();
    document.getElementById('timerContainer').style.display = 'block';
    document.getElementById('formUjian').style.display = 'block';
    document.getElementById('submitBtn').style.display = 'inline-block';
    
    let waktuUjian = <?php echo $waktu_ujian; ?>;
    let totalDetik = waktuUjian * 60;
    function updateTimer() {
        let jam = Math.floor(totalDetik / 3600);
        let menit = Math.floor((totalDetik % 3600) / 60);
        let detik = totalDetik % 60;
        document.getElementById('timer').textContent = String(jam).padStart(2,'0')+':'+String(menit).padStart(2,'0')+':'+String(detik).padStart(2,'0');
        if (totalDetik <= 0) {
            // Timer habis, langsung submit tanpa konfirmasi
            document.getElementById('formUjian').submit();
        } else {
            totalDetik--;
        }
    }
    setInterval(updateTimer, 1000);
    updateTimer();

    // Pilihan jawaban
    document.querySelectorAll('.jawaban-option').forEach(opt => {
        opt.addEventListener('click', function() {
            this.parentElement.querySelectorAll('.jawaban-option').forEach(o => o.classList.remove('selected'));
            this.classList.add('selected');
            this.querySelector('input[type="radio"]').checked = true;
        });
    });

    // Peringatan jika meninggalkan halaman
    window.addEventListener('beforeunload', function(e) {
        e.preventDefault();
        e.returnValue = '';
    });

    // Submit dengan modal konfirmasi
    const submitBtn = document.getElementById('submitBtn');
    const confirmSubmitModal = new bootstrap.Modal(document.getElementById('confirmSubmitModal'));
    const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');

    submitBtn.addEventListener('click', function() {
        confirmSubmitModal.show();
    });

    confirmSubmitBtn.addEventListener('click', function() {
        confirmSubmitModal.hide();
        document.getElementById('formUjian').submit();
        window.removeEventListener('beforeunload', function(){});
    });
});
</script>
</body>
</html>