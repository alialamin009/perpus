<?php
session_start();

include '../koneksi.php';

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (!isset($_SESSION['nama'])) {
    header("Location: ../auth/login.php");
    exit;
}

/* KAKULASI KOTAK STATISTIK (Dinamis dari Database) */
$total_judul = 0;
$total_stok = 0;
$res_stat = $conn->query("SELECT COUNT(*) as total_buku, SUM(stok) as total_stok FROM books");
if ($res_stat) {
    $stat_data = $res_stat->fetch_assoc();
    $total_judul = $stat_data['total_buku'] ?? 0;
    $total_stok = $stat_data['total_stok'] ?? 0;
}

/* AMBIL DATA UTAMA BUKU */
$result = $conn->query("SELECT * FROM books ORDER BY id DESC");

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* Kontainer Utama Dashboard */
.main-content {
    margin-left: 260px;
    padding: 35px;
    background: #f4f7fa; /* Abu-abu terang dengan sedikit sentuhan biru */
    min-height: 100vh;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

/* Top Header Dashboard */
.header-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    background: linear-gradient(135deg, #e0e7ff 0%, #e0f2fe 100%); /* Gradasi pastel lembut */
    padding: 24px;
    border-radius: 16px;
    border: 1px solid #dbeafe;
}

.header-info h2 {
    font-size: 24px;
    color: #1e3a8a;
    font-weight: 700;
    letter-spacing: -0.5px;
}

.header-info p {
    color: #475569;
    font-size: 14px;
    margin-top: 4px;
}

/* Kotak Statistik Berwarna Lembut (Soft Pastels) */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    padding: 20px 24px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    transition: transform 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
}

/* Variasi Warna Card Statistik */
.card-biru { background: #e0f2fe; border: 1px solid #bae6fd; }
.card-ungu { background: #f3e8ff; border: 1px solid #e9d5ff; }

.stat-card-info h4 {
    font-size: 13px;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
    font-weight: 600;
}

.stat-card-info p {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
}

.stat-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    background: white;
}

.icon-blue { color: #0284c7; }
.icon-purple { color: #7c3aed; }

/* Bagian Kontrol Tabel & Input Pencarian */
.table-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.search-box {
    position: relative;
    width: 320px;
}

.search-box input {
    width: 100%;
    padding: 11px 16px 11px 42px;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    font-size: 14px;
    outline: none;
    background: white;
    transition: all 0.2s ease;
}

.search-box input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
}

.search-box i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    font-size: 14px;
}

/* Tombol Tambah Lembut */
.btn-add-premium {
    background: #2563eb;
    color: white;
    padding: 11px 22px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    border: none;
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.15);
}

.btn-add-premium:hover {
    background: #1d4ed8;
    box-shadow: 0 6px 14px rgba(37, 99, 235, 0.25);
}

/* Panel Kontainer Tabel */
.table-container {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    border: 1px solid #e2e8f0;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

table th {
    background: #f8fafc;
    color: #334155;
    padding: 16px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.75px;
    border-bottom: 2px solid #e2e8f0;
}

table td {
    padding: 16px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 14px;
    color: #334155;
    vertical-align: middle;
}

table tbody tr {
    transition: background-color 0.15s ease;
}

table tbody tr:hover {
    background-color: #f0fdf4; /* Sorotan hijau pastel sangat tipis saat baris disentuh */
}

/* Nomor Urut Bulat */
.badge-count {
    background: #e2e8f0;
    color: #334155;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
}

/* Label Status Stok Berwarna Pastel Lembut */
.stok-box {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    display: inline-block;
}
.badge-stok-aman { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.badge-stok-tipis { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
.badge-stok-habis { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

/* Kelompok Aksi Tombol (Action Buttons) */
.action-group {
    display: flex;
    gap: 8px;
}

.action-btn {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s ease;
}

.edit-btn { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
.edit-btn:hover { background: #0284c7; color: white; }

.delete-btn { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
.delete-btn:hover { background: #dc2626; color: white; }

/* Penyesuaian Responsif Layar */
@media (max-width: 768px) {
    .main-content { margin-left: 0; padding: 20px; }
    .header-box { flex-direction: column; align-items: flex-start; gap: 15px; }
    .table-toolbar { flex-direction: column-reverse; align-items: stretch; }
    .search-box { width: 100%; }
    .btn-add-premium { width: 100%; justify-content: center; }
}
</style>

<div class="main-content">
    
    <div class="header-box">
        <div class="header-info">
            <h2>Pusat Data Katalog Buku</h2>
            <p>Kelola koleksi pustaka, nomor klasifikasi ISBN, serta ketersediaan stok fisik secara real-time.</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card card-biru">
            <div class="stat-card-info">
                <h4>Total Judul Buku</h4>
                <p><?= $total_judul; ?> Judul</p>
            </div>
            <div class="stat-card-icon icon-blue">
                <i class="fa-solid fa-book-bookmark"></i>
            </div>
        </div>
        <div class="stat-card card-ungu">
            <div class="stat-card-info">
                <h4>Total Eksemplar</h4>
                <p><?= number_format($total_stok, 0, ',', '.'); ?> Buku</p>
            </div>
            <div class="stat-card-icon icon-purple">
                <i class="fa-solid fa-layer-group"></i>
            </div>
        </div>
    </div>

    <div class="table-container">
        
        <div class="table-toolbar">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="inputCariBuku" onkeyup="cariBukuFungsi()" placeholder="Cari judul, penulis, atau penerbit...">
            </div>
            <a href="tambah.php" class="btn-add-premium">
                <i class="fa-solid fa-plus"></i> Tambah Buku Baru
            </a>
        </div>

        <div class="table-responsive">
            <table id="tabelBukuUtama">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No</th>
                        <th>Informasi Buku</th>
                        <th>Penerbit</th>
                        <th>Nomor ISBN</th>
                        <th style="width: 120px; text-align: center;">Ketersediaan</th>
                        <th style="width: 90px; text-align: center;">Tahun</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if($result && $result->num_rows > 0): ?>
                    <?php $no = 1; while($row = $result->fetch_assoc()): 
                        // Penentuan warna indikator stok otomatis secara pastel halus
                        $stok_badge = 'badge-stok-aman';
                        if ($row['stok'] == 0) {
                            $stok_badge = 'badge-stok-habis';
                        } elseif ($row['stok'] <= 3) {
                            $stok_badge = 'badge-stok-tipis';
                        }
                    ?>
                    <tr>
                        <td style="text-align: center;"><span class="badge-count"><?= $no++; ?></span></td>

                        <td>
                            <div>
                                <b style="color: #0f172a; font-size: 15px; display: block; margin-bottom: 3px;"><?= htmlspecialchars($row['judul']); ?></b>
                                <span style="color: #64748b; font-size: 13px; display: inline-flex; align-items: center; gap: 5px;">
                                    <i class="fa-solid fa-feather-pointed" style="font-size: 11px; color: #3b82f6;"></i> <?= htmlspecialchars($row['penulis']); ?>
                                </span>
                            </div>
                        </td>

                        <td style="color: #475569; font-weight: 500;"><?= htmlspecialchars($row['penerbit']); ?></td>

                        <td style="font-family: monospace; color: #475569; font-size: 13px;">
                            <?= !empty($row['isbn']) ? htmlspecialchars($row['isbn']) : '<span style="color: #cbd5e1;">-</span>' ?>
                        </td>

                        <td style="text-align: center;">
                            <span class="stok-box <?= $stok_badge; ?>">
                                <?= $row['stok']; ?> eks
                            </span>
                        </td>

                        <td style="text-align: center; color: #64748b; font-weight: 500;"><?= $row['tahun']; ?></td>

                        <td>
                            <div class="action-group" style="justify-content: center;">
                                <a href="update.php?id=<?= $row['id']; ?>" class="action-btn edit-btn" title="Ubah Data Buku">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a href="delete.php?id=<?= $row['id']; ?>" class="action-btn delete-btn" title="Hapus Buku" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:60px; color: #94a3b8;">
                            <i class="fa-solid fa-box-open" style="font-size: 36px; margin-bottom: 12px; display: block; color: #cbd5e1;"></i>
                            Tidak ditemukan data buku di dalam sistem.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>

<script>
function cariBukuFungsi() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("inputCariBuku");
    filter = input.value.toUpperCase();
    table = document.getElementById("tabelBukuUtama");
    tr = table.getElementsByTagName("tr");

    for (i = 1; i < tr.length; i++) {
        tr[i].style.display = "none";
        for (var j = 1; j <= 2; j++) {
            td = tr[i].getElementsByTagName("td")[j];
            if (td) {
                txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                    break;
                }
            }
        }
    }
}
</script>

<?php include "../layout/footer.php"; ?>