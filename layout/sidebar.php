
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

// DROPDOWN DATA
$books = $conn->query("SELECT id, judul FROM books ORDER BY judul ASC");
$anggota = $conn->query("SELECT id, nama FROM users WHERE status='aktif' ORDER BY nama ASC");

if (!$books || !$anggota) {
    die("Query gagal: " . $conn->error);
}

$error = "";

// PROSES SIMPAN
if (isset($_POST['proses_simpan'])) {
    $buku_id = $_POST['buku_id'];
    $id_anggota = $_POST['id_anggota'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    if (strtotime($tanggal_kembali) < strtotime($tanggal_pinjam)) {
        $error = "Tanggal kembali tidak valid!";
    } else {
        // CEK LIMIT PINJAM
        $cek = $conn->prepare("
            SELECT COUNT(*) AS total 
            FROM peminjaman 
            WHERE id_anggota=? AND status='dipinjam'
        ");
        $cek->bind_param("i", $id_anggota);
        $cek->execute();
        $res = $cek->get_result()->fetch_assoc();
        $cek->close();

        if ($res['total'] >= 3) {
            $error = "Maksimal hanya 3 buku dipinjam!";
        } else {
            // INSERT DATA
            $insert = $conn->prepare("
                INSERT INTO peminjaman 
                (buku_id, id_anggota, tanggal_pinjam, tanggal_kembali, status)
                VALUES (?, ?, ?, ?, 'dipinjam')
            ");

            if (!$insert) {
                die("Prepare gagal: " . $conn->error);
            }

            $insert->bind_param("iiss", $buku_id, $id_anggota, $tanggal_pinjam, $tanggal_kembali);

            if (!$insert->execute()) {
                die("Insert gagal: " . $insert->error);
            }

            $insert->close();
            header("Location: index.php?success=1");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan - Tambah Peminjaman</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-full font-sans text-gray-900 antialiased bg-gray-50">

<div class="min-h-screen flex flex-col md:flex-row">
    
    <?php include "../layout/sidebar.php"; ?>

    <main class="flex-1 min-h-screen flex items-center justify-center p-4 sm:p-6 md:p-12 ml-0 md:ml-64 transition-all duration-300">
        
        <div class="w-full max-w-lg my-auto">
            
            <div class="text-center mb-6">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Formulir Peminjaman</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1.5">Input data peminjaman buku ke dalam sistem perpustakaan.</p>
            </div>

            <?php if ($error): ?>
                <div class="mb-5 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl shadow-xs flex items-start">
                    <svg class="w-5 h-5 text-red-500 mr-3 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-semibold text-red-800"><?= $error ?></span>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 sm:p-8">
                <form method="POST" class="space-y-5">

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Judul Buku</label>
                        <select name="buku_id" required 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-all outline-none text-gray-700 cursor-pointer text-sm">
                            <option value="" disabled selected>Pilih judul buku...</option>
                            <?php while($b = $books->fetch_assoc()): ?>
                                <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['judul']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Nama Anggota</label>
                        <select name="id_anggota" required 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-all outline-none text-gray-700 cursor-pointer text-sm">
                            <option value="" disabled selected>Pilih anggota aktif...</option>
                            <?php while($a = $anggota->fetch_assoc()): ?>
                                <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nama']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required 
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-all outline-none text-gray-700 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required 
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-all outline-none text-gray-700 text-sm">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                        <a href="index.php" 
                           class="w-full sm:w-auto px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-colors text-sm text-center">
                            Batal
                        </a>
                        <button type="submit" name="proses_simpan" 
                                class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 shadow-md shadow-blue-100 focus:ring-4 focus:ring-blue-100 transition-all text-sm cursor-pointer text-center">
                            Simpan Data
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>
</div>

</body>
</html>