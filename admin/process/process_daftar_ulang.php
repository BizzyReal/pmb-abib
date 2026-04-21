<?php
session_start();
require_once '../config/database.php';
$conn = getConnection();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim'] ?? '');
    
    if($status == 'approved' && empty($nim)) {
        $_SESSION['error'] = "NIM harus diisi untuk persetujuan!";
    } else {
        $query = "UPDATE daftar_ulang SET status = '$status', nim = '$nim'";
        if($status == 'approved') {
            $query .= ", tanggal_approved = NOW()";
        }
        $query .= " WHERE id = '$id'";
        
        if(mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Status daftar ulang berhasil diperbarui!";
        } else {
            $_SESSION['error'] = "Gagal memperbarui status: " . mysqli_error($conn);
        }
    }
}
header("Location: ../daftar_ulang.php");
exit();
?>