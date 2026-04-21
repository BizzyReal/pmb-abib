<?php
session_start();
require_once '../config/database.php';
$conn = getConnection();

if(isset($_POST['verify'])) {
    $id = (int)$_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $query = "UPDATE biodata_camaba SET status_verifikasi = '$status', verified_at = NOW() WHERE id = '$id'";
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Status verifikasi berhasil diubah!";
    } else {
        $_SESSION['error'] = "Gagal mengubah status: " . mysqli_error($conn);
    }
}
header("Location: ../verifikasi_camaba.php");
exit();
?>