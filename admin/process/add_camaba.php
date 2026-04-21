<?php
session_start();
require_once '../config/database.php';
$conn = getConnection();

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id'] ?? '');
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir'] ?? '');
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir'] ?? '');
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin'] ?? '');
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp'] ?? '');
    $asal_sekolah = mysqli_real_escape_string($conn, $_POST['asal_sekolah'] ?? '');
    $tahun_lulus = mysqli_real_escape_string($conn, $_POST['tahun_lulus'] ?? '');
    $nama_ortu = mysqli_real_escape_string($conn, $_POST['nama_ortu'] ?? '');
    $pekerjaan_ortu = mysqli_real_escape_string($conn, $_POST['pekerjaan_ortu'] ?? '');
    $jurusan_id = mysqli_real_escape_string($conn, $_POST['jurusan_id'] ?? 'NULL');
    
    // Jika user_id kosong, buat user baru
    if(empty($user_id)) {
        // Generate username dari nama
        $username = strtolower(str_replace(' ', '', $nama_lengkap));
        $email = $username . '@example.com';
        $password = password_hash('password123', PASSWORD_DEFAULT);
        
        // Insert ke tabel users
        $user_query = "INSERT INTO users (username, password, email, role, status) 
                       VALUES ('$username', '$password', '$email', 'camaba', 'active')";
        
        if(mysqli_query($conn, $user_query)) {
            $user_id = mysqli_insert_id($conn);
        } else {
            $_SESSION['error'] = "Gagal membuat user: " . mysqli_error($conn);
            header("Location: ../data_camaba.php");
            exit();
        }
    }
    
    // Insert ke tabel biodata_camaba
    $query = "INSERT INTO biodata_camaba (user_id, jurusan_id, nama_lengkap, tempat_lahir, tanggal_lahir, 
              jenis_kelamin, alamat, no_hp, asal_sekolah, tahun_lulus, nama_ortu, pekerjaan_ortu, status_verifikasi) 
              VALUES ('$user_id', $jurusan_id, '$nama_lengkap', '$tempat_lahir', '$tanggal_lahir', 
              '$jenis_kelamin', '$alamat', '$no_hp', '$asal_sekolah', '$tahun_lulus', 
              '$nama_ortu', '$pekerjaan_ortu', 'pending')";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Data calon mahasiswa berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan data: " . mysqli_error($conn);
    }
    
    header("Location: ../data_camaba.php");
    exit();
}
?>