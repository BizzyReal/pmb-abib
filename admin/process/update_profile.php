<?php
session_start();
require_once '../config/database.php';
$conn = getConnection();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_id = $_SESSION['user_id'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $query = "UPDATE users SET email = '$email' WHERE id = '$admin_id'";
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Profil berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Gagal memperbarui profil: " . mysqli_error($conn);
    }
}
header("Location: ../profile.php");
exit();
?>