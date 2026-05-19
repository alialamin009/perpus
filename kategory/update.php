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

/* AMBIL DATA */
$data = $conn->query("SELECT * FROM kategory WHERE id='$id'");

if($data->num_rows == 0){
    header("Location: index.php");
    exit;
}

$row = $data->fetch_assoc();

/* UPDATE */
if(isset($_POST['submit'])){

    $nama = htmlspecialchars($_POST['nama_kategori']);

    $conn->query("
        UPDATE kategory
        SET nama_kategori='$nama'
        WHERE id='$id'
    ");

    $_SESSION['flash'] = "Kategory berhasil diupdate!";

    header("Location: index.php");
    exit;
}
?>

<?php include "../layout/header.php"; ?>
<?php include "../layout/sidebar.php"; ?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

/* BACKGROUND */
.main-content{
    margin-left:260px;
    min-height:100vh;
    background:linear-gradient(135deg,#f8fafc,#eef2ff);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
}

/* CARD CENTER */
.card{
    width:520px;
    background:#ffffff;
    border-radius:18px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    border:1px solid #e5e7eb;
}

/* HEADER */
.header{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:25px;
}

.icon{
    width:44px;
    height:44px;
    border-radius:12px;
    background:linear-gradient(135deg,#3b82f6,#6366f1);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:16px;
}

.header h2{
    font-size:20px;
    font-weight:700;
    color:#0f172a;
}

.header p{
    font-size:13px;
    color:#64748b;
}

/* LABEL */
label{
    font-size:13px;
    font-weight:600;
    color:#334155;
}

/* INPUT */
input{
    width:100%;
    padding:14px;
    margin-top:8px;
    margin-bottom:20px;
    border:1px solid #e2e8f0;
    border-radius:12px;
    outline:none;
    transition:.2s;
    font-size:14px;
}

input:focus{
    border-color:#6366f1;
    box-shadow:0 0 0 3px rgba(99,102,241,0.15);
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#3b82f6,#6366f1);
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:.2s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(99,102,241,0.25);
}

/* RESPONSIVE */
@media(max-width:768px){
    .card{
        width:100%;
    }
}

</style>

<div class="main-content">

    <div class="card">

        <!-- HEADER -->
        <div class="header">
            <div class="icon">
                <i class="fa-solid fa-pen"></i>
            </div>
            <div>
                <h2>Edit Kategori</h2>
                <p>Ubah data kategori buku</p>
            </div>
        </div>

        <!-- FORM -->
        <form method="POST">

            <label>Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   value="<?= htmlspecialchars($row['nama_kategori'] ?? '') ?>"
                   required>

            <button type="submit" name="submit">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>

        </form>

    </div>

</div>

<?php include "../layout/footer.php"; ?>