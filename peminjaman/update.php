<?php
session_start();

$conn = new mysqli("localhost", "root", "", "perpustakaan");

if (!isset($_SESSION['nama'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

// Ambil data lama
$data = $conn->query("
    SELECT * FROM peminjaman WHERE id=$id
")->fetch_assoc();

// Data untuk dropdown
$books = $conn->query("SELECT * FROM books");
$users = $conn->query("SELECT * FROM users");

// UPDATE DATA
if (isset($_POST['update'])) {

    $id_buku = $_POST['id_buku'];
    $id_anggota = $_POST['id_anggota'];
    $status = $_POST['status'];

    $conn->query("
        UPDATE peminjaman
        SET id_buku='$id_buku',
            id_anggota='$id_anggota',
            status='$status'
        WHERE id=$id
    ");

    header("Location: index.php");
    exit;
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<style>
.main-content{
    margin-left:260px;
    padding:30px;
    background:#f4f7fe;
    min-height:100vh;
}

.form-box{
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}
</style>

<div class="main-content">

    <h3>✏️ Update Peminjaman</h3>

    <div class="form-box">

        <form method="POST">

            <!-- BUKU -->
            <label>Buku</label>
            <select name="id_buku" class="form-control" required>
                <?php while($b = $books->fetch_assoc()){ ?>
                    <option value="<?= $b['id']; ?>"
                        <?= ($b['id'] == $data['id_buku']) ? 'selected' : '' ?>>
                        <?= $b['judul']; ?>
                    </option>
                <?php } ?>
            </select>

            <br>

            <!-- ANGGOTA -->
            <label>Anggota</label>
            <select name="id_anggota" class="form-control" required>
                <?php while($u = $users->fetch_assoc()){ ?>
                    <option value="<?= $u['id']; ?>"
                        <?= ($u['id'] == $data['id_anggota']) ? 'selected' : '' ?>>
                        <?= $u['nama']; ?>
                    </option>
                <?php } ?>
            </select>

            <br>

            <!-- STATUS -->
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pinjam" <?= ($data['status']=='pinjam')?'selected':''; ?>>
                    Pinjam
                </option>
                <option value="kembali" <?= ($data['status']=='kembali')?'selected':''; ?>>
                    Kembali
                </option>
            </select>

            <br>

            <button name="update" class="btn btn-primary">
                Update
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

<?php include "../layout/footer.php"; ?>