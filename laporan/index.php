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

// --- LOGIKA FILTER STATUS (Untuk Laporan Lebih Spesifik) ---
$status_filter = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';
$keyword = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$where_clauses = [];
if (!empty($status_filter)) {
    $where_clauses[] = "status = '$status_filter'";
}
if (!empty($keyword)) {
    $where_clauses[] = "(nama LIKE '%$keyword%' OR email LIKE '%$keyword%' OR no_hp LIKE '%$keyword%')";
}

$where_statement = "";
if (count($where_clauses) > 0) {
    $where_statement = "WHERE " . implode(' AND ', $where_clauses);
}

$query = "SELECT * FROM users $where_statement ORDER BY nama ASC";
$result = $conn->query($query);

// Hitung total untuk ringkasan laporan
$total_rows = $result ? $result->num_rows : 0;

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* =========================
   LAYOUT UTAMA & DESAIN LAYAR
========================= */
.main-content {
    margin-left: 260px;
    padding: 35px;
    background: #f8fafc;
    min-height: 100vh;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.report-header-box {
    background: white;
    padding: 24px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.report-title h2 { margin: 0; font-weight: 800; color: #0f172a; font-size: 22px; }
.report-title p { margin: 4px 0 0; color: #64748b; font-size: 14px; }

/* KOP SURAT (Hanya muncul saat dicetak) */
.print-kop {
    display: none;
    text-align: center;
    margin-bottom: 30px;
    border-bottom: 3px double #000;
    padding-bottom: 15px;
}
.print-kop h1 { margin: 0; font-size: 24px; text-transform: uppercase; font-weight: 800; }
.print-kop p { margin: 5px 0 0; color: #334155; font-size: 12px; }

/* PANEL FILTER & TOMBOL */
.no-print-toolbar {
    background: white;
    padding: 20px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.filter-form { display: flex; gap: 12px; flex-grow: 1; max-width: 700px; }
.filter-form input, .filter-form select {
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
    outline: none;
    background: white;
}
.filter-form input { flex-grow: 2; }
.filter-form select { flex-grow: 1; }

.btn-control {
    padding: 10px 20px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    text-decoration: none;
    transition: all 0.2s ease;
}
.btn-filter { background: #f1f5f9; color: #334155; }
.btn-filter:hover { background: #e2e8f0; }
.btn-print { background: #10b981; color: white; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2); }
.btn-print:hover { background: #059669; }

/* TABEL LAPORAN */
.report-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.01);
    overflow: hidden;
}

.table-responsive { width: 100%; overflow-x: auto; }
.report-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
.report-table th {
    background: #f8fafc;
    color: #475569;
    padding: 14px 16px;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 0.05em;
    border-bottom: 2px solid #e2e8f0;
}
.report-table td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; color: #334155; }
.report-table tr:hover { background-color: #f8fafc; }

/* BADGE STATUS */
.badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; display: inline-block; }
.badge-aktif { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
.badge-nonaktif { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

/* RINGKASAN DATA ATAS TABEL */
.report-meta { padding: 15px 20px; background: #fafafa; border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #64748b; font-weight: 500; }

/* TANDA TANGAN (Hanya muncul saat dicetak) */
.print-signature-area {
    display: none;
    justify-content: flex-end;
    margin-top: 50px;
    padding-right: 50px;
}
.signature-box { text-align: center; font-size: 14px; }
.signature-space { height: 70px; }

/* =========================
   STYLING KHUSUS CETAK (PRINT)
========================= */
@media print {
    /* Sembunyikan elemen dashboard bawaan */
    body { background: white; color: black; font-size: 12px; }
    .main-content { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
    
    /* Sembunyikan komponen navigasi dan tombol */
    header, .sidebar, .no-print-toolbar, .report-header-box, title, .action-column { 
        display: none !important; 
    }
    
    /* Tampilkan komponen dokumen resmi */
    .print-kop, .print-signature-area { display: flex !important; display: block !important; }
    
    /* Atur layout tabel agar rapi di kertas */
    .report-card { border: none !important; box-shadow: none !important; }
    .report-table th { background: #e2e8f0 !important; color: black !important; border-bottom: 2px solid black !important; }
    .report-table td { border-bottom: 1px solid #cbd5e1 !important; }
    
    /* Hilangkan warna background badge saat dicetak, ganti ke teks tegas */
    .badge { background: none !important; border: none !important; padding: 0 !important; font-size: 12px !important; }
    .badge-aktif { color: green !important; }
    .badge-nonaktif { color: red !important; }
}

@media (max-width: 768px) {
    .main-content { margin-left: 0; padding: 20px; }
    .report-header-box { flex-direction: column; align-items: flex-start; gap: 15px; }
    .no-print-toolbar { flex-direction: column; align-items: stretch; }
    .filter-form { flex-direction: column; }
    .btn-print { width: 100%; justify-content: center; }
}
</style>

<div class="main-content">

    <div class="print-kop">
        <h1>Perpustakaan Digital Utama</h1>
        <p>Jl. Jenderal Sudirman No. 123, Jakarta Pusat | Telp: (021) 555-4321 | Email: info@perpustakaan.id</p>
    </div>

    <div class="report-header-box">
        <div class="report-title">
            <h2>Laporan Indeks Anggota</h2>
            <p>Rekapitulasi resmi data seluruh civitas dan anggota aktif perpustakaan.</p>
        </div>
    </div>

    <div class="no-print-toolbar">
        <form action="" method="GET" class="filter-form">
            <input type="text" name="search" placeholder="Cari nama, email, atau no telepon..." value="<?= htmlspecialchars($keyword); ?>">
            <select name="status">
                <option value="">-- Semua Status --</option>
                <option value="aktif" <?= ($status_filter == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                <option value="tidak aktif" <?= ($status_filter == 'tidak aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
            </select>
            <button type="submit" class="btn-control btn-filter">
                <i class="fas fa-filter"></i> Saring Data
            </button>
        </form>
        
        <button onclick="window.print()" class="btn-control btn-print">
            <i class="fas fa-print"></i> Cetak Laporan / PDF
        </button>
    </div>

    <div class="report-card">
        <div class="report-meta">
            <i class="fas fa-file-alt" style="margin-right: 6px; color: #3b82f6;"></i>
            Ditemukan <strong><?= $total_rows; ?></strong> data keanggotaan yang sesuai kriteria laporan.
            <span style="float: right;" class="no-print-toolbar-inline">Tanggal Cetak: <?= date('d/m/Y'); ?></span>
        </div>

        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No</th>
                        <th>Nama Lengkap</th>
                        <th>Alamat Email</th>
                        <th style="text-align: center;">No. Telepon</th>
                        <th>Alamat Tinggal</th>
                        <th style="width: 120px; text-align: center;">Status Akun</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && $result->num_rows > 0): ?>
                        <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td style="text-align: center; font-weight: 600; color: #64748b;"><?= $no++; ?></td>
                            <td><strong style="color: #0f172a;"><?= htmlspecialchars($row['nama']); ?></strong></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td style="text-align: center; font-family: monospace;"><?= htmlspecialchars($row['no_hp']); ?></td>
                            <td><?= htmlspecialchars($row['alamat']); ?></td>
                            <td style="text-align: center;">
                                <span class="badge <?= ($row['status'] == 'aktif') ? 'badge-aktif' : 'badge-nonaktif'; ?>">
                                    <?= htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 50px; color: #94a3b8;">
                                <i class="fas fa-comment-slash fa-2x" style="margin-bottom: 10px; display: block; color: #cbd5e1;"></i>
                                Tidak ada data laporan yang cocok dengan filter yang dipilih.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="print-signature-area">
        <div class="signature-box">
            <p>Jakarta, <?= date('d F Y'); ?></p>
            <p><strong>Kepala Pustakawan,</strong></p>
            <div class="signature-space"></div>
            <p><u>________________________</u></p>
            <p>NIP. 19920824 201503 1 002</p>
        </div>
    </div>

</div>

<?php include "../layout/footer.php"; ?>