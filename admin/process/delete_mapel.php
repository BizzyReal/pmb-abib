<?php
session_start();
require_once '../config/database.php';
$conn = getConnection();

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $check = mysqli_query($conn, "SELECT COUNT(*) as total FROM soal_ujian WHERE mapel_id = '$id'");
    $result = mysqli_fetch_assoc($check);
    if($result['total'] > 0) {
        $_SESSION['error'] = "Mata pelajaran tidak dapat dihapus karena masih digunakan oleh soal!";
    } else {
        mysqli_query($conn, "DELETE FROM jurusan_mapel WHERE mapel_id = '$id'");
        $query = "DELETE FROM mapel WHERE id = '$id'";
        if(mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Mata pelajaran berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus mapel: " . mysqli_error($conn);
        }
    }
}
header("Location: ../mapel.php");
exit();
?>