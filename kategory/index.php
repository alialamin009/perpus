<?php
session_start();
include '../koneksi.php';

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// =========================
// PROTEKSI LOGIN
// =========================
if (!isset($_SESSION['nama'])) {
    header("Location: ../auth/login.php");
    exit;
}

// =========================
// SEARCH & QUERY (PREPARED STATEMENTS)
// =========================
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    $stmt = $conn->prepare("SELECT id, nama_kategori FROM kategory WHERE nama_kategori LIKE ? ORDER BY id DESC");
    $search_param = "%" . $search . "%";
    $stmt->bind_param("s", $search_param);
    $stmt->execute();
    $data = $stmt->get_result();
} else {
    $data = $conn->query("SELECT id, nama_kategori FROM kategory ORDER BY id DESC");
}

if (!$data) {
    die("Query error: " . $conn->error);
}

// TOTAL KATEGORI
$count = $conn->query("SELECT COUNT(*) as total FROM kategory");
$total_kategori = $count->fetch_assoc()['total'];

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

<style>
:root {
    --bg-main: #f8fafc;
    --bg-surface: #ffffff;
    --border-color: #e2e8f0;
    
    --text-primary: #0f172a;
    --text-secondary: #475569;
    --text-muted: #94a3b8;
    
    --brand-primary: #4f46e5;
    --brand-primary-light: #eeebff;
    --brand-dark: #3730a3;
    
    --accent-danger: #ef4444;
    --accent-danger-light: #fef2f2;
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background-color: var(--bg-main);
    color: var(--text-primary);
    -webkit-font-smoothing: antialiased;
}

.main-content {
    margin-left: 270px;
    padding: 40px;
    max-width: 1400px;
}

/* TOP VIEW HEADER */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
}

.page-title h1 {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--text-primary);
}

.page-title p {
    margin: 4px 0 0;
    font-size: 14px;
    color: var(--text-secondary);
}

/* BUTTONS */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid transparent;
    cursor: pointer;
}

.btn-primary {
    background-color: var(--brand-primary);
    color: white;
}

.btn-primary:hover {
    background-color: var(--brand-dark);
}

/* STATS WIDGET */
.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}

.metric-card {
    background: var(--bg-surface);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
}

.metric-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: var(--brand-primary-light);
    color: var(--brand-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.metric-info h3 {
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    color: var(--text-primary);
}

.metric-info p {
    margin: 2px 0 0;
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 500;
}

/* CONTROL BAR (SEARCH) */
.control-bar {
    background: var(--bg-surface);
    border: 1px solid var(--border-color);
    border-radius: 12px 12px 0 0;
    padding: 16px 24px;
    border-bottom: none;
}

.search-form {
    display: flex;
    max-width: 420px;
    position: relative;
}

.search-form i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
    font-size: 16px;
}

.search-form input {
    width: 100%;
    padding: 10px 16px 10px 40px;
    font-family: inherit;
    font-size: 14px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    outline: none;
    transition: border-color 0.15s ease;
}

.search-form input:focus {
    border-color: var(--brand-primary);
}

/* DATA TABLE */
.table-container {
    background: var(--bg-surface);
    border: 1px solid var(--border-color);
    border-radius: 0 0 12px 12px;
    overflow: hidden;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    background: #f8fafc;
    padding: 14px 24px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text-secondary);
    border-bottom: 1px solid var(--border-color);
}

.data-table td {
    padding: 16px 24px;
    border-bottom: 1px solid var(--border-color);
    font-size: 14px;
    color: var(--text-primary);
}

.data-table tr:last-child td {
    border-bottom: none;
}

.data-table tr:hover td {
    background-color: #f8fafc;
}

/* TABLE ACTIONS */
.action-links {
    display: flex;
    gap: 8px;
}

.action-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 16px;
    transition: all 0.15s ease;
}

.action-links .btn-edit {
    color: var(--brand-primary);
    background: var(--brand-primary-light);
}

.action-links .btn-edit:hover {
    background: var(--brand-primary);
    color: white;
}

.action-links .btn-delete {
    color: var(--accent-danger);
    background: var(--accent-danger-light);
}

.action-links .btn-delete:hover {
    background: var(--accent-danger);
    color: white;
}

.empty-state {
    text-align: center;
    padding: 48px 0;
    color: var(--text-secondary);
}

.empty-state i {
    font-size: 40px;
    color: var(--text-muted);
    display: block;
    margin-bottom: 12px;
}
</style>

<div class="main-content">

    <div class="page-header">
        <div class="page-title">
            <h1>Data Kategori</h1>
            <p>Kelola dan strukturkan rumpun kategori buku perpustakaan</p>
        </div>
        <a href="tambah.php" class="btn btn-primary">
            <i class="ri-add-line"></i> Tambah Kategori
        </a>
    </div>

    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-icon">
                <i class="ri-folder-open-line"></i>
            </div>
            <div class="metric-info">
                <h3><?= number_format($total_kategori); ?></h3>
                <p>Total Entri Kategori</p>
            </div>
        </div>
    </div>

    <div class="control-bar">
        <form class="search-form" method="GET">
            <i class="ri-search-line"></i>
            <input type="text" name="search" placeholder="Cari entri kategori..." value="<?= htmlspecialchars($search); ?>">
        </form>
    </div>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 80px;">No</th>
                    <th>Nama Kategori</th>
                    <th style="width: 120px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data->num_rows > 0): ?>
                    <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td style="color: var(--text-muted);"><?= $no++; ?></td>
                            <td style="font-weight: 500;"><?= htmlspecialchars($row['nama_kategori']); ?></td>
                            <td>
                                <div class="action-links" style="justify-content: center;">
                                    <a class="btn-edit" href="update.php?id=<?= $row['id']; ?>" title="Ubah">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                    <a class="btn-delete" href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" title="Hapus">
                                        <i class="ri-delete-bin-line"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">
                            <div class="empty-state">
                                <i class="ri-inbox-archive-line"></i>
                                <p style="margin: 0; font-weight: 600;">Data tidak ditemukan</p>
                                <span style="font-size: 13px; color: var(--text-muted);">Kata kunci tidak cocok dengan entri manapun.</span>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "../layout/footer.php"; ?>