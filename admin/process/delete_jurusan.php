<?php
session_start();
require_once dirname(__DIR__) . '/../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Cek apakah jurusan masih digunakan di biodata_camaba
    $used = fetchOne("SELECT COUNT(*) as total FROM biodata_camaba WHERE jurusan_id = ?", [$id])['total'] ?? 0;
    if ($used > 0) {
        setFlashMessage('danger', 'Jurusan tidak dapat dihapus karena masih digunakan oleh calon mahasiswa!');
    } else {
        execute("DELETE FROM jurusan_mapel WHERE jurusan_id = ?", [$id]);
        execute("DELETE FROM jurusan WHERE id = ?", [$id]);
        setFlashMessage('success', 'Jurusan berhasil dihapus!');
    }
}

header("Location: ../jurusan.php");
exit();
?>