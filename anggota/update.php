<?php
session_start();

$conn = new mysqli("localhost", "root", "", "perpustakaan");

if (!isset($_SESSION['nama'])) {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
   AMBIL DATA
========================= */
$id = $_GET['id'] ?? null;

if (!$id) {
    $_SESSION['error'] = "ID anggota tidak ditemukan!";
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM users WHERE id='$id'");

if ($result->num_rows == 0) {
    $_SESSION['error'] = "Data anggota tidak ditemukan!";
    header("Location: index.php");
    exit;
}

$row = $result->fetch_assoc();

/* =========================
   UPDATE
========================= */
if (isset($_POST['update'])) {

    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $no_hp  = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $status = $_POST['status'];

    $update = $conn->query("
        UPDATE users SET 
            nama='$nama',
            email='$email',
            no_hp='$no_hp',
            alamat='$alamat',
            status='$status'
        WHERE id='$id'
    ");

    if ($update) {
        $_SESSION['success'] = "Data anggota berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Gagal memperbarui data!";
    }

    header("Location: index.php");
    exit;
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* =========================
   MAIN
========================= */
.main-content{
    margin-left:260px;
    padding:40px;
    min-height:100vh;
    background: linear-gradient(135deg,#eef2ff,#f8fafc);
}

@media(max-width:992px){
    .main-content{
        margin-left:0;
        padding:20px;
    }
}

/* =========================
   NOTIFIKASI PREMIUM
========================= */
.alert-box{
    padding:18px 20px;
    border-radius:16px;
    margin-bottom:25px;
    font-weight:700;
    font-size:15px;
    display:flex;
    align-items:center;
    gap:12px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
    animation: slideDown .5s ease;
    position:relative;
    overflow:hidden;
}

.alert-success{
    background: linear-gradient(135deg,#dcfce7,#bbf7d0);
    color:#14532d;
}

.alert-danger{
    background: linear-gradient(135deg,#fee2e2,#fecaca);
    color:#7f1d1d;
}

/* animasi masuk */
@keyframes slideDown{
    from{opacity:0; transform:translateY(-20px);}
    to{opacity:1; transform:translateY(0);}
}

/* progress bar 5 detik */
.alert-box::after{
    content:"";
    position:absolute;
    bottom:0;
    left:0;
    height:4px;
    width:100%;
    background:rgba(0,0,0,0.15);
    animation: progress 5s linear forwards;
}

@keyframes progress{
    from{width:100%;}
    to{width:0%;}
}

/* =========================
   CENTER CARD
========================= */
.center-box{
    display:flex;
    justify-content:center;
}

/* CARD */
.form-card{
    width:100%;
    max-width:650px;
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

/* HEADER */
.card-header{
    background:linear-gradient(135deg,#4f46e5,#2563eb);
    color:white;
    padding:25px;
    position:relative;
}

.card-header h3{
    margin:0;
    font-weight:800;
}

.card-header p{
    margin:5px 0 0;
    font-size:13px;
    opacity:0.9;
}

/* ICON DECOR */
.icon{
    position:absolute;
    right:20px;
    top:20px;
    font-size:45px;
    opacity:0.2;
}

/* BODY */
.card-body{
    padding:25px;
}

/* FORM */
label{
    font-weight:600;
    font-size:13px;
    margin-bottom:6px;
    display:block;
}

input, select{
    width:100%;
    padding:12px 14px;
    border-radius:12px;
    border:1px solid #e2e8f0;
    background:#f8fafc;
    transition:.2s;
}

input:focus, select:focus{
    outline:none;
    border-color:#4f46e5;
    box-shadow:0 0 0 3px rgba(79,70,229,0.15);
    background:white;
}

/* BUTTON */
.btn-save{
    width:100%;
    background:linear-gradient(135deg,#4f46e5,#2563eb);
    color:white;
    border:none;
    padding:12px;
    border-radius:12px;
    font-weight:800;
    cursor:pointer;
    transition:.3s;
}

.btn-save:hover{
    transform:translateY(-2px);
}

/* BACK */
.btn-back{
    display:block;
    text-align:center;
    margin-top:10px;
    padding:10px;
    border-radius:12px;
    background:#e2e8f0;
    text-decoration:none;
    color:#334155;
    font-weight:600;
}

.btn-back:hover{
    background:#cbd5e1;
}

</style>

<div class="main-content">

<!-- =========================
     NOTIFIKASI
========================= -->
<?php if(isset($_SESSION['success'])) { ?>
    <div class="alert-box alert-success" id="alertBox">
        <i class="fas fa-circle-check"></i>
        <?= $_SESSION['success']; ?>
    </div>
<?php unset($_SESSION['success']); } ?>

<?php if(isset($_SESSION['error'])) { ?>
    <div class="alert-box alert-danger" id="alertBox">
        <i class="fas fa-circle-xmark"></i>
        <?= $_SESSION['error']; ?>
    </div>
<?php unset($_SESSION['error']); } ?>

<!-- FORM -->
<div class="center-box">

    <div class="form-card">

        <div class="card-header">
            <i class="fas fa-user-pen icon"></i>
            <h3>Edit Anggota</h3>
            <p>Perbarui data anggota perpustakaan</p>
        </div>

        <div class="card-body">

            <form method="POST">

                <label>Nama</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required>

                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($row['email']); ?>" required>

                <label>No HP</label>
                <input type="text" name="no_hp" value="<?= htmlspecialchars($row['no_hp']); ?>" required>

                <label>Alamat</label>
                <input type="text" name="alamat" value="<?= htmlspecialchars($row['alamat']); ?>" required>

                <label>Status</label>
                <select name="status">
                    <option value="aktif" <?= ($row['status']=='aktif')?'selected':''; ?>>Aktif</option>
                    <option value="nonaktif" <?= ($row['status']=='nonaktif')?'selected':''; ?>>Non Aktif</option>
                </select>

                <br><br>

                <button type="submit" name="update" class="btn-save">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn-back">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</div>

<!-- AUTO HIDE NOTIF 5 DETIK -->
<script>
setTimeout(() => {
    const alert = document.getElementById("alertBox");
    if(alert){
        alert.style.transition = "0.5s";
        alert.style.opacity = "0";
        alert.style.transform = "translateY(-20px)";
        setTimeout(() => alert.remove(), 500);
    }
}, 5000);
</script>

<?php include "../layout/footer.php"; ?>