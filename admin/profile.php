<?php
$page_title = 'Profil Admin';
$page_subtitle = 'Kelola profil administrator';
require_once 'includes/config.php';

// Get admin data from users table
$admin_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id='$admin_id' AND role='admin'";
$admin = mysqli_fetch_assoc(mysqli_query($conn, $query));

// Update profile
if(isset($_POST['update_profile'])) {
    $email = sanitize($_POST['email']);
    
    $query = "UPDATE users SET email='$email' WHERE id='$admin_id'";
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Profil berhasil diperbarui!";
        header("Location: profile.php");
        exit();
    }
}

// Change password
if(isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    
    // Verify current password
    $check = mysqli_query($conn, "SELECT password FROM users WHERE id='$admin_id'");
    $admin_data = mysqli_fetch_assoc($check);
    
    if(password_verify($current, $admin_data['password'])) {
        if($new === $confirm) {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $query = "UPDATE users SET password='$hashed' WHERE id='$admin_id'";
            if(mysqli_query($conn, $query)) {
                $_SESSION['success'] = "Password berhasil diubah!";
                header("Location: profile.php");
                exit();
            }
        } else {
            $error = "Password baru tidak cocok!";
        }
    } else {
        $error = "Password saat ini salah!";
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';
?>

<div class="content-area p-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">Profil Administrator</h2>
            <p class="text-muted mb-0">Kelola profil dan pengaturan akun</p>
        </div>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Profile Info -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar-lg mx-auto mb-3">
                        <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; font-size: 2.5rem;">
                            <?php echo strtoupper(substr($admin['nama'] ?? $_SESSION['username'], 0, 1)); ?>
                        </div>
                    </div>
                    <h4 class="mb-2"><?php echo $admin['nama'] ?? $_SESSION['username']; ?></h4>
                    <p class="text-muted mb-3">Administrator</p>
                    
                    <div class="list-group list-group-flush text-start">
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Username</span>
                            <strong><?php echo $_SESSION['username']; ?></strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Email</span>
                            <strong><?php echo $admin['email'] ?? '-'; ?></strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>No. HP</span>
                            <strong><?php echo $admin['no_hp'] ?? '-'; ?></strong>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Terdaftar</span>
                            <strong><?php echo date('d/m/Y', strtotime($admin['created_at'] ?? date('Y-m-d'))); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Aktivitas</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Login Terakhir</span>
                            <span class="fw-bold"><?php echo date('d/m/Y H:i'); ?></span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Total Login</span>
                            <span class="fw-bold">156</span>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Aktivitas Hari Ini</span>
                            <span class="fw-bold text-primary">23</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Edit Profile -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Profil</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" value="<?php echo htmlspecialchars($admin['nama'] ?? $_SESSION['username']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" value="<?php echo $_SESSION['username']; ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. HP</label>
                                <input type="tel" class="form-control" name="no_hp" value="<?php echo htmlspecialchars($admin['no_hp'] ?? ''); ?>">
                            </div>
                            <div class="col-12">
                                <button type="submit" name="update_profile" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Change Password -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Ubah Password</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Password Saat Ini</label>
                                <input type="password" class="form-control" name="current_password" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password Baru</label>
                                <input type="password" class="form-control" name="new_password" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" name="confirm_password" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="change_password" class="btn btn-danger">
                                    <i class="fas fa-key me-2"></i> Ubah Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Session & Security -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Keamanan & Sesi</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Sesi Anda akan berakhir dalam <strong>30 menit</strong>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-0">Sesi Aktif</h6>
                            <small class="text-muted">Browser: Chrome, IP: 192.168.1.1</small>
                        </div>
                        <span class="badge bg-success">Aktif</span>
                    </div>
                    
                    <div class="d-grid">
                        <button class="btn btn-outline-danger" onclick="confirmLogoutAll()">
                            <i class="fas fa-sign-out-alt me-2"></i> Keluar dari Semua Perangkat
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function confirmLogoutAll() {
    if(confirm('Apakah Anda yakin ingin keluar dari semua perangkat?')) {
        // Implement logout all functionality
    }
}
</script>