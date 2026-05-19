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

/* ========================================================
   1. KOTAK STATISTIK (Disesuaikan dengan nama tabel 'users')
   ======================================================== */
$total_anggota = 0;
$res_stat = $conn->query("SELECT COUNT(*) as total FROM users");
if ($res_stat) {
    $stat_data = $res_stat->fetch_assoc();
    $total_anggota = $stat_data['total'] ?? 0;
}

/* ========================================================
   2. LOGIKA PENCARIAN AMAN (Menggunakan tabel 'users')
   ======================================================== */
$keyword = "";
if (isset($_GET['search']) && trim($_GET['search']) !== "") {
    $keyword = trim($_GET['search']);
    $search_param = "%" . $keyword . "%";
    
    // Query diarahkan ke tabel 'users' agar sinkron dengan form tambah data
    $stmt = $conn->prepare("SELECT * FROM users WHERE nama LIKE ? OR email LIKE ? OR no_hp LIKE ? ORDER BY id DESC");
    $stmt->bind_param("sss", $search_param, $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Ambil semua data dari tabel 'users' urut berdasarkan yang terbaru
    $query = "SELECT * FROM users ORDER BY id DESC";
    $result = $conn->query($query);
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* =========================
   MAIN LAYOUT
========================= */
.main-content {
    margin-left: 260px;
    padding: 35px;
    background: #f8fafc;
    min-height: 100vh;
    font-family: 'Plus Jakarta Sans', sans-serif;
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
}

/* =========================
   HEADER & TOP BANNER
========================= */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    gap: 20px;
}

.title h2 { 
    margin: 0; 
    font-weight: 800; 
    color: #0f172a; 
    font-size: 24px;
    letter-spacing: -0.5px;
}
.title p { margin: 4px 0 0; color: #64748b; font-size: 14px; }

/* =========================
   STATS MINI CARDS
========================= */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 260px));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-mini-card {
    background: white;
    padding: 18px 22px;
    border-radius: 14px;
    border: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 1px 3px rgba(0,0,0,0.01), 0 4px 12px rgba(0,0,0,0.02);
}

.stat-mini-info h4 {
    font-size: 12px;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 0 0 4px 0;
}

.stat-mini-info p {
    font-size: 22px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.stat-mini-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}
.icon-indigo { background: #e0e7ff; color: #4f46e5; }

/* =========================
   TOOLBAR & CONTROLS
========================= */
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
    width: 100%;
    max-width: 360px;
}

.search-box input {
    width: 100%;
    padding: 11px 16px 11px 42px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    background: white;
    font-size: 14px;
    outline: none;
    transition: all 0.2s ease;
}

.search-box input:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
}

.search-box i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
}

.btn-add {
    background: #4f46e5;
    color: white;
    padding: 11px 22px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);
    transition: all 0.2s ease;
}

.btn-add:hover { 
    background: #4338ca; 
    transform: translateY(-1px); 
    box-shadow: 0 6px 16px rgba(79, 70, 229, 0.25);
    color: white; 
}

/* =========================
   TABLE STYLING
========================= */
.card-table {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    border: 1px solid #e2e8f0;
    overflow: hidden;
    width: 100%;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.table thead {
    background: #f8fafc;
}

.table th {
    padding: 16px;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #475569;
    font-weight: 700;
    border-bottom: 2px solid #e2e8f0;
}

.table td {
    padding: 16px;
    vertical-align: middle;
    color: #334155;
    font-size: 14px;
    border-bottom: 1px solid #f1f5f9;
}

.table tbody tr {
    transition: background-color 0.15s ease;
}

.table tbody tr:hover {
    background-color: #f8fafc;
}

/* User Info Profile Area */
.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar-circle {
    width: 38px;
    height: 38px;
    background: #f0fdf4;
    color: #16a34a;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    border: 1px solid #bbf7d0;
}

/* Status Badges */
.badge {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    display: inline-block;
}
.badge-active { background: #dcfce7; color: #15803d; }
.badge-inactive { background: #fee2e2; color: #b91c1c; }

/* Action Buttons */
.action-btns {
    display: flex;
    gap: 8px;
}

.btn-icon {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s ease;
}

.btn-edit { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.btn-edit:hover { background: #1d4ed8; color: white; }

.btn-delete { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
.btn-delete:hover { background: #dc2626; color: white; }

/* =========================
   TOAST ANIMATION
========================= */
.toast {
    position: fixed;
    top: 25px;
    right: 25px;
    background: #10b981;
    color: white;
    padding: 14px 24px;
    border-radius: 12px;
    z-index: 1000;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.3);
    transition: opacity 0.4s ease, transform 0.4s ease;
}

@media(max-width: 992px) {
    .main-content { margin-left: 0; padding: 20px; }
    .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
    .table-toolbar { flex-direction: column-reverse; align-items: stretch; }
    .search-box { max-width: 100%; }
    .btn-add { justify-content: center; }
}
</style>

<div class="main-content">

    <?php if(isset($_SESSION['success'])): ?>
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i> <?= $_SESSION['success']; ?>
    </div>
    <?php unset($_SESSION['success']); endif; ?>

    <div class="page-header">
        <div class="title">
            <h2>Data Anggota Pustaka</h2>
            <p>Kelola data profil, kontak aktif, serta data registrasi perpustakaan.</p>
        </div>
    </div>

    <div class="stats-container">
        <div class="stat-mini-card">
            <div class="stat-mini-info">
                <h4>Total Anggota</h4>
                <p><?= $total_anggota; ?> Orang</p>
            </div>
            <div class="stat-mini-icon icon-indigo">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="table-container">
        <div class="table-toolbar">
            <form action="" method="GET" class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari nama, email, atau kontak... lalu tekan Enter" value="<?= htmlspecialchars($keyword); ?>">
            </form>
            <a href="tambah.php" class="btn-add">
                <i class="fas fa-plus"></i> Tambah Anggota Baru
            </a>
        </div>
    </div>

    <div class="card-table">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th style="text-align: center;">No. Telepon</th>
                        <th>Alamat Rumah</th>
                        <th style="text-align: center;">Status</th>
                        <th style="width: 110px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && $result->num_rows > 0): ?>
                        <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td style="text-align: center; font-weight: 600; color: #64748b;"><?= $no++; ?></td>
                            <td>
                                <div class="user-info">
                                    <div class="avatar-circle"><i class="fas fa-user-tie"></i></div>
                                    <b style="color: #0f172a; font-size: 15px;"><?= htmlspecialchars($row['nama']); ?></b>
                                </div>
                            </td>
                            <td style="color: #475569; font-weight: 500;"><?= htmlspecialchars($row['email'] ?: '-'); ?></td>
                            <td style="text-align: center; color: #475569; font-family: monospace;"><?= htmlspecialchars($row['no_hp'] ?: '-'); ?></td>
                            <td style="color: #64748b; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?= htmlspecialchars($row['alamat'] ?: '-'); ?>
                            </td>
                            <td style="text-align: center;">
                                <?php if(isset($row['status']) && $row['status'] == 'aktif'): ?>
                                    <span class="badge badge-active">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-btns" style="justify-content: center;">
                                    <a href="update.php?id=<?= $row['id']; ?>" class="btn-icon btn-edit" title="Ubah Data">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete.php?id=<?= $row['id']; ?>" class="btn-icon btn-delete" title="Hapus Anggota" onclick="return confirm('Apakah Anda yakin ingin menghapus data anggota ini?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 60px; color: #94a3b8;">
                                <i class="fas fa-folder-open fa-3x" style="color: #cbd5e1; margin-bottom: 10px;"></i>
                                <p style="margin: 0; font-weight: 500;">Data anggota tidak ditemukan dalam sistem.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Animasi menghilangkan toast notification secara halus
    const toast = document.getElementById('toast');
    if(toast) {
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 400);
        }, 3000);
    }
</script>

<?php include "../layout/footer.php"; ?>