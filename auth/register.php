<?php
// auth/register.php
session_start();

// Cek apakah sudah login, jika ya redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit();
}

require_once '../config/database.php';

$error = '';
$success = '';

// Proses form pendaftaran
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $jurusan_id = $_POST['jurusan_id'];
    
    // Validasi
    $errors = [];
    if (empty($nama_lengkap)) $errors[] = "Nama lengkap harus diisi";
    if (empty($username)) $errors[] = "Username harus diisi";
    if (empty($email)) $errors[] = "Email harus diisi";
    if (empty($password)) $errors[] = "Password harus diisi";
    if (empty($jurusan_id)) $errors[] = "Jurusan harus dipilih";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Format email tidak valid";
    if (strlen($password) < 6) $errors[] = "Password minimal 6 karakter";
    if ($password !== $confirm_password) $errors[] = "Password tidak cocok";
    
    if (empty($errors)) {
        $conn = getConnection();
        
        // Cek duplikat username/email
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $error = "Username atau email sudah terdaftar!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_user = $conn->prepare("INSERT INTO users (username, email, password, role, status, created_at) VALUES (?, ?, ?, 'camaba', 'active', NOW())");
            $insert_user->bind_param("sss", $username, $email, $hashed_password);
            
            if ($insert_user->execute()) {
                $user_id = $conn->insert_id;
                
                // Insert biodata dengan nilai default (aman untuk kolom NOT NULL)
                $biodata_sql = "INSERT INTO biodata_camaba 
                (user_id, nama_lengkap, nik, jurusan_id, tempat_lahir, tanggal_lahir, jenis_kelamin, 
                 alamat, no_hp, asal_sekolah, tahun_lulus, nama_ortu, pekerjaan_ortu, status_verifikasi) 
                VALUES (?, ?, NULL, ?, '', NULL, '', '', '', '', 0, '', NULL, 'pending')";
                $biodata_stmt = $conn->prepare($biodata_sql);
                $biodata_stmt->bind_param("isi", $user_id, $nama_lengkap, $jurusan_id);
                $biodata_stmt->execute();
                $biodata_stmt->close();
                                
                $success = "Pendaftaran berhasil! Silakan login.";
                $_POST = []; // reset form
            } else {
                $error = "Gagal mendaftar: " . $conn->error;
            }
            $insert_user->close();
        }
        $check_stmt->close();
        // Jangan tutup $conn di sini – static connection akan tetap digunakan untuk mengambil jurusan
    } else {
        $error = implode("<br>", $errors);
    }
}

// Ambil data jurusan untuk dropdown – gunakan koneksi yang sama (masih terbuka)
$jurusan_list = [];
$conn = getConnection(); // ambil static connection yang sudah ada
$result = $conn->query("SELECT * FROM jurusan WHERE aktif = '1' ORDER BY nama_jurusan");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $jurusan_list[] = $row;
    }
}
// Tidak perlu menutup koneksi; PHP akan menutupnya saat script selesai
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PMB Universitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        .register-header {
            background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 25px;
            text-align: center;
        }
        .register-body {
            padding: 25px;
        }
        .form-control:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 0.2rem rgba(67,97,238,0.15);
        }
        .btn-primary {
            background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
            border: none;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67,97,238,0.3);
        }
        .back-link {
            color: #6c757d;
            text-decoration: none;
        }
        .back-link:hover {
            color: #4361ee;
        }
    </style>
</head>
<body>
<div class="register-container">
    <div class="register-header">
        <h3><i class="fas fa-user-plus"></i> Pendaftaran Calon Mahasiswa</h3>
        <p class="mb-0">Isi formulir berikut untuk mendaftar</p>
    </div>
    
    <div class="register-body">
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                <div class="mt-2">
                    <a href="login.php" class="btn btn-sm btn-success">Login Sekarang</a>
                </div>
            </div>
        <?php else: ?>
        
        <form method="POST" action="" id="registerForm">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama_lengkap" value="<?php echo htmlspecialchars($_POST['nama_lengkap'] ?? ''); ?>" required>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="password" id="passwordField" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="confirm_password" id="confirmPasswordField" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Pilih Jurusan <span class="text-danger">*</span></label>
                <select class="form-select" name="jurusan_id" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <?php foreach ($jurusan_list as $jurusan): ?>
                    <option value="<?php echo $jurusan['id']; ?>" <?php echo (isset($_POST['jurusan_id']) && $_POST['jurusan_id'] == $jurusan['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($jurusan['nama_jurusan']); ?> (Kode: <?php echo $jurusan['kode_jurusan']; ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                <label class="form-check-label" for="agreeTerms">
                    Saya menyetujui <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">syarat dan ketentuan</a> yang berlaku
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 mb-3">
                <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
            </button>
            
            <div class="text-center">
                <p class="mb-2">Sudah punya akun? <a href="login.php">Login di sini</a></p>
                <a href="../index.php" class="back-link"><i class="fas fa-home me-1"></i> Kembali ke Beranda</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Syarat dan Ketentuan -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="termsModalLabel">Syarat dan Ketentuan Penerimaan Mahasiswa Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6>1. Ketentuan Umum</h6>
                <p>Dengan mendaftar sebagai calon mahasiswa (camaba) di Universitas Teknologi Indonesia, Anda menyatakan telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang berlaku. Pendaftaran hanya dapat dilakukan melalui sistem online resmi universitas.</p>

                <h6>2. Persyaratan Pendaftaran</h6>
                <ul>
                    <li>Pendaftar adalah lulusan SMA/SMK/MA atau sederajat, dengan tahun lulus maksimal 3 tahun terakhir atau sesuai ketentuan yang berlaku.</li>
                    <li>Mengisi data pribadi dengan benar, lengkap, dan dapat dipertanggungjawabkan.</li>
                    <li>Memilih program studi yang sesuai dengan minat dan kemampuan.</li>
                    <li>Mengunggah dokumen pendukung yang diminta (apabila ada).</li>
                </ul>

                <h6>3. Data Pribadi dan Privasi</h6>
                <ul>
                    <li>Data yang diberikan akan digunakan untuk keperluan administrasi penerimaan, komunikasi, dan verifikasi.</li>
                    <li>Universitas berhak memverifikasi kebenaran data melalui pihak terkait.</li>
                    <li>Data pribadi dilindungi sesuai dengan peraturan perundang-undangan yang berlaku.</li>
                </ul>

                <h6>4. Proses Seleksi</h6>
                <ul>
                    <li>Seleksi dilakukan melalui ujian online yang menggunakan token akses yang diberikan oleh universitas.</li>
                    <li>Ujian wajib diikuti secara mandiri, jujur, dan tanpa bantuan pihak lain.</li>
                    <li>Token ujian bersifat rahasia dan tidak boleh dibagikan kepada siapapun.</li>
                    <li>Hasil ujian bersifat final dan tidak dapat diganggu gugat.</li>
                </ul>

                <h6>5. Verifikasi dan Daftar Ulang</h6>
                <ul>
                    <li>Biodata yang telah diisi akan diverifikasi oleh admin. Jika ditemukan data tidak sesuai, pendaftaran dapat dibatalkan.</li>
                    <li>Camaba yang dinyatakan lulus wajib melakukan daftar ulang sesuai jadwal yang ditentukan.</li>
                    <li>NIM yang diberikan bersifat sementara hingga proses daftar ulang selesai.</li>
                </ul>

                <h6>6. Sanksi</h6>
                <ul>
                    <li>Pemalsuan data atau kecurangan dalam ujian akan dikenakan sanksi berupa pembatalan pendaftaran dan/atau pencabutan status kelulusan.</li>
                    <li>Universitas berhak menolak pendaftar yang tidak memenuhi persyaratan atau terbukti melakukan pelanggaran.</li>
                </ul>

                <h6>7. Perubahan Ketentuan</h6>
                <p>Universitas berhak mengubah ketentuan ini sewaktu-waktu tanpa pemberitahuan terlebih dahulu. Perubahan akan diumumkan melalui website resmi universitas.</p>

                <h6>8. Lain-lain</h6>
                <p>Segala keputusan panitia PMB bersifat mutlak dan tidak dapat diganggu gugat. Dengan menyetujui ketentuan ini, pendaftar tunduk pada hukum yang berlaku di Republik Indonesia.</p>

                <p class="text-muted mt-4">Dokumen ini berlaku sejak tanggal ditetapkan.</p>
                <p class="mt-2">Jakarta, <?php echo date('d F Y'); ?><br>Panitia Penerimaan Mahasiswa Baru<br>Universitas Teknologi Indonesia</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" id="acceptTermsBtn">Saya Setuju</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Password validation
    function validatePassword() {
        const password = document.getElementById('passwordField').value;
        const confirm = document.getElementById('confirmPasswordField').value;
        if (password.length < 6) {
            document.getElementById('passwordField').classList.add('is-invalid');
            return false;
        } else {
            document.getElementById('passwordField').classList.remove('is-invalid');
        }
        if (password !== confirm) {
            document.getElementById('confirmPasswordField').classList.add('is-invalid');
            return false;
        } else {
            document.getElementById('confirmPasswordField').classList.remove('is-invalid');
        }
        return true;
    }
    
    document.getElementById('passwordField').addEventListener('input', validatePassword);
    document.getElementById('confirmPasswordField').addEventListener('input', validatePassword);
    
    // Form validation
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        if (!validatePassword()) {
            e.preventDefault();
            alert('Password minimal 6 karakter dan harus sama dengan konfirmasi password!');
            return false;
        }
        if (!document.getElementById('agreeTerms').checked) {
            e.preventDefault();
            alert('Anda harus menyetujui syarat dan ketentuan!');
            return false;
        }
        return true;
    });
    
    // Auto-check checkbox when clicking "Saya Setuju" in modal
    document.getElementById('acceptTermsBtn').addEventListener('click', function() {
        document.getElementById('agreeTerms').checked = true;
    });
</script>
</body>
</html>