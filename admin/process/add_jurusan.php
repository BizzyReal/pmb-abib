<?php
session_start();
require_once '../config/database.php';
$conn = getConnection();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code_jurusan = mysqli_real_escape_string($conn, $_POST['code_jurusan']);
    $nama_jurusan = mysqli_real_escape_string($conn, $_POST['nama_jurusan']);
    $kuota = (int)$_POST['kuota'];
    $jumlah_soal = (int)$_POST['jumlah_soal'];
    $waktu_ujian = (int)$_POST['waktu_ujian'];
    $passing_grade = (int)($_POST['passing_grade'] ?? 0);
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    $check = mysqli_query($conn, "SELECT id FROM jurusan WHERE code_jurusan = '$code_jurusan'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = "Kode jurusan sudah ada!";
    } else {
        $query = "INSERT INTO jurusan (code_jurusan, nama_jurusan, kuota, jumlah_soal, waktu_ujian, passing_grade, aktif) 
                  VALUES ('$code_jurusan', '$nama_jurusan', '$kuota', '$jumlah_soal', '$waktu_ujian', '$passing_grade', '$aktif')";
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Jurusan berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan jurusan: " . mysqli_error($conn);
        }
    }
}

header("Location: ../jurusan.php");
exit();
?>