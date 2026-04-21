<?php
// admin/process/delete_camaba.php
session_start();
require_once dirname(__DIR__) . '/../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Hapus token yang terkait
    execute("DELETE FROM token_ujian WHERE biodata_id = (SELECT id FROM biodata_camaba WHERE id = ?)", [$id]);
    
    // Hapus biodata
    $deleted = execute("DELETE FROM biodata_camaba WHERE id = ?", [$id]);
    
    if ($deleted) {
        setFlashMessage('success', 'Data calon mahasiswa berhasil dihapus!');
    } else {
        setFlashMessage('danger', 'Gagal menghapus data.');
    }
}

// Redirect ke halaman data camaba, bukan verifikasi
header("Location: ../data_camaba.php");
exit();
?>