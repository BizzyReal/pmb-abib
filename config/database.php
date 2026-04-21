<?php
// config/database.php
function getConnection() {
    static $conn = null;
    if ($conn === null) {
        $host = 'localhost';
        $username = 'root';
        $password = '';
        $database = 'universitas_pmb'; // sesuaikan dengan nama database Anda
        $conn = new mysqli($host, $username, $password, $database);
        if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
        }
    }
    return $conn;
}
?>