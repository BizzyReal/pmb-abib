<?php
session_start();
require_once '../config/database.php';
$conn = getConnection();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $kode = mysqli_real_escape_string($conn, $_POST['kode_jurusan']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_jurusan']);
    $kuota = (int)$_POST['kuota'];
    $jumlah_soal = (int)$_POST['jumlah_soal'];
    $waktu_ujian = (int)$_POST['waktu_ujian'];
    $passing_grade = (int)$_POST['passing_grade'];
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    $query = "UPDATE jurusan SET kode_jurusan='$kode', nama_jurusan='$nama', kuota='$kuota', 
              jumlah_soal='$jumlah_soal', waktu_ujian='$waktu_ujian', passing_grade='$passing_grade', 
              aktif='$aktif' WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Jurusan berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Gagal memperbarui jurusan: " . mysqli_error($conn);
    }
}
header("Location: ../jurusan.php");
exit();
?>