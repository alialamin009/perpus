<?php
session_start();

$conn = new mysqli("localhost", "root", "", "perpustakaan");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (!isset($_SESSION['nama'])) {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
   VALIDASI ID
========================= */
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    $_SESSION['msg'] = [
        'type' => 'error',
        'text' => 'ID tidak valid!'
    ];
    header("Location: index.php");
    exit;
}

/* =========================
   CEK DATA
========================= */
$cek = $conn->query("SELECT id FROM peminjaman WHERE id = $id");

if ($cek->num_rows == 0) {
    $_SESSION['msg'] = [
        'type' => 'error',
        'text' => 'Data tidak ditemukan!'
    ];
    header("Location: index.php");
    exit;
}

/* =========================
   DELETE
========================= */
$delete = $conn->query("DELETE FROM peminjaman WHERE id = $id");

if ($delete) {
    $_SESSION['msg'] = [
        'type' => 'success',
        'text' => 'Data berhasil dihapus!'
    ];
} else {
    $_SESSION['msg'] = [
        'type' => 'error',
        'text' => 'Gagal menghapus data!'
    ];
}

/* redirect */
header("Location: index.php");
exit;