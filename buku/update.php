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

/* AMBIL DATA */
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    $_SESSION['msg'] = "Data tidak ditemukan!";
    header("Location: index.php");
    exit;
}

/* UPDATE */
if (isset($_POST['update'])) {

    $judul   = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun   = $_POST['tahun'];

    $stmt = $conn->prepare("
        UPDATE books 
        SET judul=?, penulis=?, tahun=? 
        WHERE id=?
    ");

    $stmt->bind_param("ssii", $judul, $penulis, $tahun, $id);
    $stmt->execute();

    $_SESSION['msg'] = "Data buku berhasil diupdate!";
    header("Location: index.php");
    exit;
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<style>
/* ===== FIX LAYOUT BIAR TIDAK KELUAR SIDEBAR ===== */

body{
    background:#f1f5f9;
}

.main-content{
    margin-left:260px;
    padding:40px;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:flex-start;
}

.card{
    width:100%;
    max-width:700px;
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

.card-header{
    background:linear-gradient(135deg,#4f46e5,#2563eb);
    color:white;
    padding:22px;
}

.card-body{
    padding:25px;
}

label{
    display:block;
    font-weight:600;
    margin-bottom:6px;
    font-size:13px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:14px;
    border-radius:12px;
    border:1px solid #e2e8f0;
    background:#f8fafc;
}

input:focus{
    outline:none;
    border-color:#6366f1;
    background:white;
}

.btn{
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:white;
    border:none;
    padding:12px 18px;
    border-radius:12px;
    font-weight:700;
    cursor:pointer;
}

.btn-back{
    display:inline-block;
    margin-top:12px;
    color:#64748b;
    text-decoration:none;
}
</style>

<div class="main-content">

    <div class="card">

        <div class="card-header">
            <h2>✏️ Edit Buku</h2>
            <p>Perbarui data buku</p>
        </div>

        <div class="card-body">

            <form method="POST">

                <label>Judul Buku</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']); ?>" required>

                <label>Penulis</label>
                <input type="text" name="penulis" value="<?= htmlspecialchars($data['penulis']); ?>" required>

                <label>Tahun</label>
                <input type="number" name="tahun" value="<?= htmlspecialchars($data['tahun']); ?>" required>

                <button type="submit" name="update" class="btn">
                    💾 Update
                </button>

                <br>
                <a href="index.php" class="btn-back">← Kembali</a>

            </form>

        </div>

    </div>

</div>

<?php include "../layout/footer.php"; ?>