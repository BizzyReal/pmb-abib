<?php
session_start();
require_once '../config/database.php';
$conn = getConnection();

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query = "DELETE FROM soal_ujian WHERE id = '$id'";
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Soal berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus soal: " . mysqli_error($conn);
    }
}
header("Location: ../soal_ujian.php");
exit();
?>