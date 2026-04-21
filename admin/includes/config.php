<?php
// Start session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database
require_once '../config/database.php';

// Cek login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Current page untuk active menu
$current_page = basename($_SERVER['PHP_SELF']);

// Fungsi untuk stats dashboard - DIPERBAIKI
function getDashboardStats($conn) {
    $stats = [];
    
    try {
        // Total camaba dari users dengan role camaba
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='camaba'");
        $stats['total_camaba'] = $result ? mysqli_fetch_assoc($result)['total'] : 0;
        
        // Verified dari biodata_camaba
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi='verified'");
        $stats['verified'] = $result ? mysqli_fetch_assoc($result)['total'] : 0;
        
        // Lulus ujian dari hasil_ujian - DIPERBAIKI: gunakan 'id' atau 'biodata_id' yang benar
        // Cek struktur tabel terlebih dahulu
        $result = mysqli_query($conn, "SHOW COLUMNS FROM hasil_ujian LIKE 'biodata'");
        if(mysqli_num_rows($result) > 0) {
            // Jika kolom 'biodata' ada
            $result = mysqli_query($conn, "SELECT COUNT(DISTINCT biodata) as total FROM hasil_ujian WHERE status='lulus'");
        } else {
            // Jika kolom 'biodata' tidak ada, coba kolom lain
            $result = mysqli_query($conn, "SELECT COUNT(DISTINCT id) as total FROM hasil_ujian WHERE status='lulus'");
        }
        $stats['lulus'] = $result ? mysqli_fetch_assoc($result)['total'] : 0;
        
        // Daftar ulang approved
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM daftar_ulang WHERE status='approved'");
        $stats['daftar_ulang'] = $result ? mysqli_fetch_assoc($result)['total'] : 0;
        
        // Total soal aktif
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM soal_ujian WHERE aktif=1");
        $stats['total_soal'] = $result ? mysqli_fetch_assoc($result)['total'] : 0;
        
        // Pending verifikasi
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi='pending'");
        $stats['pending_verifikasi'] = $result ? mysqli_fetch_assoc($result)['total'] : 0;
        
        // Pending daftar ulang
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM daftar_ulang WHERE status='pending'");
        $stats['pending_daftar_ulang'] = $result ? mysqli_fetch_assoc($result)['total'] : 0;
        
    } catch (Exception $e) {
        // Tangani error dengan memberikan nilai default
        $stats = [
            'total_camaba' => 0,
            'verified' => 0,
            'lulus' => 0,
            'daftar_ulang' => 0,
            'total_soal' => 0,
            'pending_verifikasi' => 0,
            'pending_daftar_ulang' => 0
        ];
    }
    
    return $stats;
}

// Fungsi untuk mendapatkan notifikasi - DIPERBAIKI
function getNotifications($conn) {
    $notifications = [];
    
    try {
        // Pending verifikasi
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM biodata_camaba WHERE status_verifikasi='pending'");
        $notifications['pending_verifikasi'] = $result ? mysqli_fetch_assoc($result)['total'] : 0;
        
        // Pending daftar ulang
        $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM daftar_ulang WHERE status='pending'");
        $notifications['pending_daftar_ulang'] = $result ? mysqli_fetch_assoc($result)['total'] : 0;
        
    } catch (Exception $e) {
        $notifications = [
            'pending_verifikasi' => 0,
            'pending_daftar_ulang' => 0
        ];
    }
    
    return $notifications;
}

// Fungsi sanitasi
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Fungsi untuk debugging - tampilkan error
function showError($message) {
    if (isset($_SESSION['debug']) && $_SESSION['debug'] === true) {
        echo "<div class='alert alert-danger'>Error: $message</div>";
    }
}
?>