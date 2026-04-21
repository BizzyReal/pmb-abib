<?php
session_start();
require_once '../config/database.php';
$conn = getConnection();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mapel_id = (int)$_POST['mapel_id'];
    $jurusan_id = (int)$_POST['jurusan_id'];
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $pilihan_a = mysqli_real_escape_string($conn, $_POST['pilihan_a'] ?? '');
    $pilihan_b = mysqli_real_escape_string($conn, $_POST['pilihan_b'] ?? '');
    $pilihan_c = mysqli_real_escape_string($conn, $_POST['pilihan_c'] ?? '');
    $pilihan_d = mysqli_real_escape_string($conn, $_POST['pilihan_d'] ?? '');
    $jawaban_benar = mysqli_real_escape_string($conn, $_POST['jawaban_benar']);
    $poin = (int)$_POST['poin'];
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    $query = "INSERT INTO soal_ujian (mapel_id, jurusan_id, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_baru, poin, aktif) 
              VALUES ('$mapel_id', '$jurusan_id', '$pertanyaan', '$pilihan_a', '$pilihan_b', '$pilihan_c', '$pilihan_d', '$jawaban_benar', '$poin', '$aktif')";

    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Soal berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan soal: " . mysqli_error($conn);
    }
}

header("Location: ../soal_ujian.php");
exit();
?>