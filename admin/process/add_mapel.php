<?php
session_start();
require_once '../config/database.php';
$conn = getConnection();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_mapel = mysqli_real_escape_string($conn, $_POST['kode_mapel']);
    $nama_mapel = mysqli_real_escape_string($conn, $_POST['nama_mapel']);
    $bobot_nilai = (int)$_POST['bobot_nilai'];
    
    $check = mysqli_query($conn, "SELECT id FROM mapel WHERE kode_mapel = '$kode_mapel'");
    if(mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = "Kode mata pelajaran sudah ada!";
    } else {
        $query = "INSERT INTO mapel (kode_mapel, nama_mapel, bobot_nilai) 
                  VALUES ('$kode_mapel', '$nama_mapel', '$bobot_nilai')";
        if(mysqli_query($conn, $query)) {
            $mapel_id = mysqli_insert_id($conn);
            if(isset($_POST['jurusan_ids']) && is_array($_POST['jurusan_ids'])) {
                foreach($_POST['jurusan_ids'] as $jurusan_id) {
                    $jurusan_id = (int)$jurusan_id;
                    if($jurusan_id > 0) {
                        mysqli_query($conn, 
                            "INSERT INTO jurusan_mapel (jurusan_id, mapel_id) 
                             VALUES ('$jurusan_id', '$mapel_id')");
                    }
                }
            }
            $_SESSION['success'] = "Mata pelajaran berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan mata pelajaran: " . mysqli_error($conn);
        }
    }
}
header("Location: ../mapel.php");
exit();
?>