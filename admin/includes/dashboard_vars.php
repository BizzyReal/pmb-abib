<?php
// File: admin/includes/dashboard_vars.php

function getDashboardStats($conn) {
    $stats = [];
    
    // Total Calon Maba
    $sql = "SELECT COUNT(*) as total FROM camaba";
    $result = mysqli_query($conn, $sql);
    $stats['total_camaba'] = mysqli_fetch_assoc($result)['total'] ?? 0;
    
    // Terverifikasi
    $sql = "SELECT COUNT(*) as total FROM camaba WHERE status_verifikasi = 'terverifikasi'";
    $result = mysqli_query($conn, $sql);
    $stats['terverifikasi'] = mysqli_fetch_assoc($result)['total'] ?? 0;
    
    // Menunggu verifikasi (pending)
    $sql = "SELECT COUNT(*) as total FROM camaba WHERE status_verifikasi = 'menunggu' OR status_verifikasi IS NULL";
    $result = mysqli_query($conn, $sql);
    $stats['pending'] = mysqli_fetch_assoc($result)['total'] ?? 0;
    
    // Lulus Ujian
    $sql = "SELECT COUNT(*) as total FROM camaba WHERE status_ujian = 'lulus'";
    $result = mysqli_query($conn, $sql);
    $stats['lulus_ujian'] = mysqli_fetch_assoc($result)['total'] ?? 0;
    
    // Daftar Ulang
    $sql = "SELECT COUNT(*) as total FROM camaba WHERE status_daftar_ulang = 'selesai'";
    $result = mysqli_query($conn, $sql);
    $stats['daftar_ulang'] = mysqli_fetch_assoc($result)['total'] ?? 0;
    
    // Menunggu daftar ulang
    $sql = "SELECT COUNT(*) as total FROM camaba WHERE status_daftar_ulang = 'menunggu'";
    $result = mysqli_query($conn, $sql);
    $stats['pending_du'] = mysqli_fetch_assoc($result)['total'] ?? 0;
    
    return $stats;
}
?>