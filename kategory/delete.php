<?php
session_start();

$conn = new mysqli("localhost","root","","perpustakaan");

if(!isset($_SESSION['nama'])){
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'] ?? null;

if(!$id){
    header("Location: index.php");
    exit;
}

/* CEK DATA */
$cek = $conn->query("SELECT * FROM kategory WHERE id='$id'");

if($cek->num_rows == 0){
    header("Location: index.php");
    exit;
}

/* DELETE */
$conn->query("DELETE FROM kategory WHERE id='$id'");

$_SESSION['flash'] = "Kategory berhasil dihapus!";

header("Location: index.php");
exit;