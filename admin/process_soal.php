<?php
// admin/process_soal.php
require_once dirname(__DIR__) . '/config/config.php';
requireLogin('admin');

// Handle ADD via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['action']) && $_GET['action'] == 'add') {
    $mapel_id = (int)$_POST['mapel_id'];
    $jurusan_id = !empty($_POST['jurusan_id']) ? (int)$_POST['jurusan_id'] : null;
    $pertanyaan = trim($_POST['pertanyaan']);
    $pilihan_a = $_POST['pilihan_a'] ?? '';
    $pilihan_b = $_POST['pilihan_b'] ?? '';
    $pilihan_c = $_POST['pilihan_c'] ?? '';
    $pilihan_d = $_POST['pilihan_d'] ?? '';
    $jawaban_benar = $_POST['jawaban_benar'];      // kolom jawaban_benar
    $poin = (int)$_POST['poin'];                   // kolom poin
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    $inserted = execute(
        "INSERT INTO soal_ujian (mapel_id, jurusan_id, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar, poin, aktif)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
        [$mapel_id, $jurusan_id, $pertanyaan, $pilihan_a, $pilihan_b, $pilihan_c, $pilihan_d, $jawaban_benar, $poin, $aktif]
    );

    if ($inserted) {
        setFlashMessage('success', 'Soal berhasil ditambahkan!');
    } else {
        setFlashMessage('danger', 'Gagal menambahkan soal.');
    }
    header("Location: soal_ujian.php");
    exit();
}

// Handle EDIT via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['action']) && $_GET['action'] == 'edit') {
    $id = (int)$_POST['id'];
    $mapel_id = (int)$_POST['mapel_id'];
    $jurusan_id = !empty($_POST['jurusan_id']) ? (int)$_POST['jurusan_id'] : null;
    $pertanyaan = trim($_POST['pertanyaan']);
    $pilihan_a = $_POST['pilihan_a'] ?? '';
    $pilihan_b = $_POST['pilihan_b'] ?? '';
    $pilihan_c = $_POST['pilihan_c'] ?? '';
    $pilihan_d = $_POST['pilihan_d'] ?? '';
    $jawaban_benar = $_POST['jawaban_benar'];
    $poin = (int)$_POST['poin'];
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    $updated = execute(
        "UPDATE soal_ujian SET mapel_id = ?, jurusan_id = ?, pertanyaan = ?, pilihan_a = ?, pilihan_b = ?, pilihan_c = ?, pilihan_d = ?, jawaban_benar = ?, poin = ?, aktif = ? WHERE id = ?",
        [$mapel_id, $jurusan_id, $pertanyaan, $pilihan_a, $pilihan_b, $pilihan_c, $pilihan_d, $jawaban_benar, $poin, $aktif, $id]
    );

    if ($updated) {
        setFlashMessage('success', 'Soal berhasil diperbarui!');
    } else {
        setFlashMessage('danger', 'Gagal memperbarui soal.');
    }
    header("Location: soal_ujian.php");
    exit();
}

// Handle DELETE via GET
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $deleted = execute("DELETE FROM soal_ujian WHERE id = ?", [$id]);
    if ($deleted) {
        setFlashMessage('success', 'Soal berhasil dihapus!');
    } else {
        setFlashMessage('danger', 'Gagal menghapus soal.');
    }
    header("Location: soal_ujian.php");
    exit();
}
?>