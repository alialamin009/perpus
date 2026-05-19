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

/* SIMPAN BUKU */
if (isset($_POST['simpan'])) {

    $judul     = $conn->real_escape_string($_POST['judul']);
    $penulis   = $conn->real_escape_string($_POST['penulis']);
    $penerbit  = $conn->real_escape_string($_POST['penerbit']);
    $tahun     = $conn->real_escape_string($_POST['tahun']);
    $stok      = $conn->real_escape_string($_POST['stok']);

    $query = "
        INSERT INTO books (judul, penulis, penerbit, tahun, stok)
        VALUES ('$judul', '$penulis', '$penerbit', '$tahun', '$stok')
    ";

    if ($conn->query($query)) {
        header("Location: index.php");
        exit;
    } else {
        die("Gagal menambahkan buku: " . $conn->error);
    }
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* (CSS kamu tetap, tidak diubah) */

*{
    box-sizing:border-box;
    font-family: "Poppins", sans-serif;
}

body{
    background:#f4f6fb;
}

.main-content{
    margin-left:260px;
    padding:35px;
    min-height:100vh;
    background: linear-gradient(135deg,#f4f6fb,#eef2ff);
}

.page-header{
    margin-bottom:22px;
}

.page-header h3{
    margin:0;
    font-size:26px;
    font-weight:800;
    color:#0f172a;
}

.page-header p{
    margin-top:6px;
    color:#64748b;
    font-size:14px;
}

.form-card{
    background:white;
    border-radius:20px;
    padding:28px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:16px;
}

label{
    display:block;
    font-size:13px;
    font-weight:600;
    margin-bottom:6px;
}

input{
    width:100%;
    padding:12px;
    border-radius:12px;
    border:1px solid #e2e8f0;
}

.btn-save{
    background:#2563eb;
    color:white;
    padding:12px 18px;
    border:none;
    border-radius:12px;
    font-weight:700;
    margin-top:20px;
    cursor:pointer;
}

.btn-back{
    margin-left:10px;
}
</style>

<div class="main-content">

    <div class="page-header">
        <h3><i class="fas fa-book-medical"></i> Tambah Buku</h3>
        <p>Kelola koleksi buku perpustakaan</p>
    </div>

    <div class="form-card">

        <form method="POST">

            <div class="form-grid">

                <div>
                    <label>Judul Buku</label>
                    <input type="text" name="judul" required>
                </div>

                <div>
                    <label>Penulis</label>
                    <input type="text" name="penulis" required>
                </div>

                <div>
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" required>
                </div>

                <div>
                    <label>Tahun</label>
                    <input type="number" name="tahun" required>
                </div>

                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" required>
                </div>

            </div>

            <button type="submit" name="simpan" class="btn-save">
                Simpan Buku
            </button>

            <a href="index.php" class="btn-back">Kembali</a>

        </form>

    </div>

</div>

<?php include "../layout/footer.php"; ?>