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

$id = $_GET['id'] ?? null;

if (!$id) {
    $_SESSION['error'] = "ID tidak ditemukan!";
    header("Location: index.php");
    exit;
}

$hapus = $conn->query("DELETE FROM users WHERE id='$id'");

if ($hapus) {
    $_SESSION['success'] = "Anggota berhasil dihapus!";
} else {
    $_SESSION['error'] = "Gagal menghapus anggota!";
}

header("Location: index.php");
exit;