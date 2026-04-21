<?php
// mahasiswa/profil.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('mahasiswa');

$page_title = 'Pengaturan Akun';

$user = fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action == 'update_profile') {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        if (empty($username) || empty($email)) {
            $error = "Username dan email harus diisi!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid!";
        } else {
            $existing = fetchOne("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?", [$username, $email, $_SESSION['user_id']]);
            if ($existing) {
                $error = "Username atau email sudah digunakan!";
            } else {
                $update = execute("UPDATE users SET username = ?, email = ? WHERE id = ?", [$username, $email, $_SESSION['user_id']]);
                if ($update) {
                    $_SESSION['username'] = $username;
                    $_SESSION['email'] = $email;
                    setFlashMessage('success', 'Profil berhasil diperbarui!');
                    header("Location: profil.php");
                    exit();
                } else {
                    $error = "Gagal memperbarui profil.";
                }
            }
        }
    } elseif ($action == 'update_password') {
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];
        $confirm = $_POST['confirm_password'];
        if (empty($current) || empty($new) || empty($confirm)) {
            $error = "Semua field password harus diisi!";
        } elseif ($new !== $confirm) {
            $error = "Password baru tidak cocok!";
        } elseif (strlen($new) < 6) {
            $error = "Password baru minimal 6 karakter!";
        } elseif (!password_verify($current, $user['password'])) {
            $error = "Password saat ini salah!";
        } else {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $update = execute("UPDATE users SET password = ? WHERE id = ?", [$hashed, $_SESSION['user_id']]);
            if ($update) {
                setFlashMessage('success', 'Password berhasil diubah!');
                header("Location: profil.php");
                exit();
            } else {
                $error = "Gagal mengubah password.";
            }
        }
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main-content">
    <div class="topbar">
        <button class="btn-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h4 class="topbar-title">Pengaturan Akun</h4>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="content-area">
        <?php showFlashMessage(); ?>
        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">Update Profil</div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="update_profile">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <input type="text" class="form-control" value="Mahasiswa" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Terdaftar Sejak</label>
                                <input type="text" class="form-control" value="<?php echo formatTanggal($user['created_at'], true); ?>" disabled>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">Ganti Password</div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="update_password">
                            <div class="mb-3">
                                <label class="form-label">Password Saat Ini</label>
                                <input type="password" class="form-control" name="current_password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" class="form-control" name="new_password" required minlength="6">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" name="confirm_password" required>
                            </div>
                            <button type="submit" class="btn btn-warning">Ubah Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>