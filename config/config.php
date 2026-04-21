<?php
// config/config.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

$app_config = [
    'nama_aplikasi' => 'PMB Universitas',
    'nama_universitas' => 'Universitas Teknologi Indonesia',
    'tahun_akademik' => '2024/2025',
    'gelombang' => 'Gelombang 1',
    'email_admin' => 'admin@pmbuniv.ac.id',
    'telepon' => '(021) 1234-5678',
    'alamat' => 'Jl. Pendidikan No. 123, Kota Akademik'
];

require_once __DIR__ . '/database.php';

// =============== FUNGSI DATABASE ===============
function fetchOne($sql, $params = []) {
    $conn = getConnection();
    $stmt = $conn->prepare($sql);
    if (!$stmt) return null;
    if (!empty($params)) {
        $types = '';
        foreach ($params as $p) {
            if (is_int($p)) $types .= 'i';
            elseif (is_float($p)) $types .= 'd';
            else $types .= 's';
        }
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    return $data;
}

function fetchAll($sql, $params = []) {
    $conn = getConnection();
    $stmt = $conn->prepare($sql);
    if (!$stmt) return [];
    if (!empty($params)) {
        $types = '';
        foreach ($params as $p) {
            if (is_int($p)) $types .= 'i';
            elseif (is_float($p)) $types .= 'd';
            else $types .= 's';
        }
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $data;
}

function execute($sql, $params = []) {
    $conn = getConnection();
    $stmt = $conn->prepare($sql);
    if (!$stmt) return false;
    if (!empty($params)) {
        $types = '';
        foreach ($params as $p) {
            if (is_int($p)) $types .= 'i';
            elseif (is_float($p)) $types .= 'd';
            else $types .= 's';
        }
        $stmt->bind_param($types, ...$params);
    }
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

function lastInsertId() {
    $conn = getConnection();
    return $conn->insert_id;
}

// =============== FUNGSI HELPER ===============
function requireLogin($role = null) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false ? '../auth/login.php' : 'auth/login.php'));
        exit();
    }
    if ($role !== null && (!isset($_SESSION['role']) || $_SESSION['role'] !== $role)) {
        header("Location: " . (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false ? '../auth/login.php' : 'auth/login.php'));
        exit();
    }
}

function formatTanggal($date, $with_time = false) {
    if (empty($date)) return '-';
    $timestamp = strtotime($date);
    $format = 'd F Y';
    if ($with_time) $format .= ' H:i:s';
    return date($format, $timestamp);
}

function generateToken($length = 10) {
    return substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/10))), 1, $length);
}

function generateNIM($kode_jurusan) {
    $tahun = date('y');
    $nomor_urut = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
    return $tahun . strtoupper($kode_jurusan) . $nomor_urut;
}

function logAktivitas($aktivitas, $detail = '') {
    $user_id = $_SESSION['user_id'] ?? null;
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
    execute("INSERT INTO log_aktivitas (user_id, aktivitas, detail, ip_address) VALUES (?, ?, ?, ?)", [$user_id, $aktivitas, $detail, $ip_address]);
}

function setFlashMessage($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $icons = [
            'success' => 'check-circle',
            'error' => 'exclamation-circle',
            'warning' => 'exclamation-triangle',
            'info' => 'info-circle'
        ];
        $icon = $icons[$flash['type']] ?? 'info-circle';
        echo "<div class='alert alert-{$flash['type']} alert-dismissible fade show' role='alert'>
                <i class='fas fa-{$icon} me-2'></i>{$flash['message']}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
    }
}
?>