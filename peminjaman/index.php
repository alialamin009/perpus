<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['nama'])) {
    header("Location: ../auth/login.php");
    exit;
}

$query = "
SELECT 
    p.id,
    p.buku_id,
    p.id_anggota,
    p.tanggal_pinjam,
    p.tanggal_kembali,
    p.status,
    COALESCE(b.judul,'Buku hilang') AS judul_buku,
    COALESCE(u.nama,'User hilang') AS nama_anggota
FROM peminjaman p
LEFT JOIN books b ON p.buku_id = b.id
LEFT JOIN users u ON p.id_anggota = u.id
ORDER BY p.id DESC
";

$data = $conn->query($query);

if (!$data) {
    die("Query error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Peminjaman</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50">

<?php include "../layout/sidebar.php"; ?>

<div class="ml-0 md:ml-64 p-6">

<div class="flex justify-between items-center mb-5">
    <h2 class="text-2xl font-bold">Data Peminjaman</h2>
    <a href="tambah.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Tambah
    </a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
        Data berhasil ditambahkan
    </div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow overflow-x-auto">

<table class="w-full text-sm">
    <thead class="bg-gray-100 text-left">
        <tr>
            <th class="p-3">No</th>
            <th class="p-3">Anggota</th>
            <th class="p-3">Buku</th>
            <th class="p-3">Pinjam</th>
            <th class="p-3">Kembali</th>
            <th class="p-3">Status</th>
        </tr>
    </thead>

    <tbody>
    <?php if ($data->num_rows > 0): ?>
        <?php $no = 1; while($row = $data->fetch_assoc()): ?>
        <tr class="border-t hover:bg-gray-50">
            <td class="p-3"><?= $no++ ?></td>
            <td class="p-3"><?= htmlspecialchars($row['nama_anggota']) ?></td>
            <td class="p-3"><?= htmlspecialchars($row['judul_buku']) ?></td>
            <td class="p-3"><?= $row['tanggal_pinjam'] ?></td>
            <td class="p-3"><?= $row['tanggal_kembali'] ?></td>
            <td class="p-3">
                <?php if ($row['status'] == 'dipinjam'): ?>
                    <span class="text-yellow-600 font-semibold">Dipinjam</span>
                <?php else: ?>
                    <span class="text-green-600 font-semibold">Kembali</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" class="p-4 text-center text-gray-500">Tidak ada data</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

</div>

</div>
</body>
</html>