<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (!isset($_SESSION['nama'])) {
    header("Location: ../auth/login.php");
    exit;
}

$books = $conn->query("SELECT id, judul FROM books ORDER BY judul ASC");
$anggota = $conn->query("SELECT id, nama FROM users WHERE status='aktif' ORDER BY nama ASC");

$error = "";

if (isset($_POST['proses_simpan'])) {

    $buku_id = $_POST['buku_id'];
    $id_anggota = $_POST['id_anggota'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    if (strtotime($tanggal_kembali) < strtotime($tanggal_pinjam)) {
        $error = "Tanggal kembali tidak valid!";
    } else {

        $cek = $conn->prepare("
            SELECT COUNT(*) as total 
            FROM peminjaman 
            WHERE id_anggota=? AND status='dipinjam'
        ");
        $cek->bind_param("i", $id_anggota);
        $cek->execute();
        $res = $cek->get_result()->fetch_assoc();
        $cek->close();

        if ($res['total'] >= 3) {
            $error = "Maksimal 3 buku dipinjam!";
        } else {

            $insert = $conn->prepare("
                INSERT INTO peminjaman 
                (buku_id, id_anggota, tanggal_pinjam, tanggal_kembali, status)
                VALUES (?, ?, ?, ?, 'dipinjam')
            ");

            $insert->bind_param("iiss", $buku_id, $id_anggota, $tanggal_pinjam, $tanggal_kembali);

            if (!$insert->execute()) {
                die("Gagal insert: " . $insert->error);
            }

            header("Location: index.php?success=1");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Peminjaman</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50">

<?php include "../layout/sidebar.php"; ?>

<div class="ml-0 md:ml-64 p-6 flex justify-center">

<div class="bg-white w-full max-w-xl p-6 rounded-xl shadow">

<h2 class="text-xl font-bold mb-4">Tambah Peminjaman</h2>

<?php if ($error): ?>
    <div class="mb-3 text-red-600 font-semibold">
        <?= $error ?>
    </div>
<?php endif; ?>

<form method="POST" class="space-y-4">

    <div>
        <label>Buku</label>
        <select name="buku_id" class="w-full border p-2 rounded" required>
            <option value="">Pilih Buku</option>
            <?php while($b = $books->fetch_assoc()): ?>
                <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['judul']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div>
        <label>Anggota</label>
        <select name="id_anggota" class="w-full border p-2 rounded" required>
            <option value="">Pilih Anggota</option>
            <?php while($a = $anggota->fetch_assoc()): ?>
                <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nama']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div>
        <label>Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam"
               value="<?= date('Y-m-d') ?>"
               class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label>Tanggal Kembali</label>
        <input type="date" name="tanggal_kembali"
               value="<?= date('Y-m-d', strtotime('+7 days')) ?>"
               class="w-full border p-2 rounded" required>
    </div>

    <button type="submit" name="proses_simpan"
            class="bg-blue-600 text-white px-4 py-2 rounded w-full">
        Simpan
    </button>

</form>

</div>

</div>

</body>
</html>