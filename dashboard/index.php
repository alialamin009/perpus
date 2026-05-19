<?php
session_start();

// Koneksi Database
$conn = new mysqli("localhost", "root", "", "perpustakaan");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Proteksi Halaman
if (!isset($_SESSION['nama'])) {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
    DATA DASHBOARD
========================= */
$countBooks = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'] ?? 0;
$countUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'] ?? 0;
$countKategori = $conn->query("SELECT COUNT(*) as total FROM kategory")->fetch_assoc()['total'] ?? 0;
$countPinjam = $conn->query("SELECT COUNT(*) as total FROM peminjaman WHERE status='pinjam'")->fetch_assoc()['total'] ?? 0;

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>
:root {
    --primary: #6366f1;
    --primary-dark: #4f46e5;
    --accent: #bc1fd3;
    --bg-main: #f1f5f9;
    --text-dark: #0f172a;
    --text-muted: #64748b;
    --white: #ffffff;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

body {
    background-color: var(--bg-main);
}

.main-content {
    margin-left: 280px;
    padding: 40px;
    min-height: 100vh;
    transition: all 0.3s ease;
}

/* TOPBAR */
.header-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
}

.welcome-text h1 {
    font-size: 32px;
    font-weight: 800;
    color: var(--text-dark);
    letter-spacing: -1px;
}

.time-pill {
    background: var(--white);
    padding: 12px 20px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    border: 1px solid rgba(255,255,255,1);
}

.time-pill i { color: var(--primary); }
.time-pill span { font-weight: 700; color: var(--text-dark); font-size: 14px; }

/* HERO BANNER - PREMIUM VERSION */
.hero-banner {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #bc1fd3 100%);
    position: relative;
    overflow: hidden;
    padding: 60px;
    border-radius: 35px;
    color: var(--white);
    margin-bottom: 40px;
    box-shadow: 0 20px 50px rgba(79, 70, 229, 0.2);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Background Shapes */
.hero-banner::before {
    content: '';
    position: absolute;
    top: -20%;
    left: -10%;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    z-index: 0;
}

.hero-banner::after {
    content: '';
    position: absolute;
    bottom: -10%;
    right: 5%;
    width: 300px;
    height: 300px;
    background: linear-gradient(45deg, rgba(255,255,255,0.2), transparent);
    z-index: 0;
    animation: morph 8s linear infinite;
}

@keyframes morph {
    0% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
    50% { border-radius: 50% 50% 20% 80% / 20% 50% 50% 80%; }
    100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
}

.hero-content { position: relative; z-index: 2; max-width: 65%; }

.sapaan-badge {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    padding: 8px 18px;
    border-radius: 100px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 20px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid rgba(255,255,255,0.3);
}

.hero-content h2 {
    font-size: 42px;
    font-weight: 800;
    letter-spacing: -1.5px;
    margin-bottom: 15px;
    text-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.hero-content p {
    font-size: 17px;
    line-height: 1.6;
    opacity: 0.9;
    font-weight: 400;
}

.hero-visual {
    position: relative;
    z-index: 2;
    padding-right: 20px;
}

.hero-visual i {
    font-size: 140px;
    opacity: 0.25;
    transform: rotate(12deg);
    filter: drop-shadow(0 20px 30px rgba(0,0,0,0.2));
}

/* STATS CARDS */
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; }

.card-link { text-decoration: none; color: inherit; }

.glass-card {
    background: var(--white);
    border-radius: 28px;
    padding: 30px;
    border: 1px solid rgba(255,255,255,1);
    box-shadow: 0 10px 25px rgba(0,0,0,0.02);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    display: flex;
    flex-direction: column;
}

.glass-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.08);
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 20px;
}

.icon-books { background: #eef2ff; color: #4f46e5; }
.icon-users { background: #f0fdf4; color: #16a34a; }
.icon-tags { background: #fff7ed; color: #ea580c; }
.icon-loan { background: #fef2f2; color: #dc2626; }

.card-title { color: var(--text-muted); font-size: 14px; font-weight: 600; margin-bottom: 5px; }
.card-value { font-size: 34px; font-weight: 800; color: var(--text-dark); }

.card-badge {
    margin-top: 15px;
    padding: 8px 14px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f8fafc;
    color: var(--text-muted);
    transition: 0.3s;
}

.glass-card:hover .card-badge { background: var(--primary); color: white; }

@media (max-width: 1200px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 768px) {
    .main-content { margin-left: 0; padding: 20px; }
    .hero-banner { padding: 40px; flex-direction: column; text-align: center; }
    .hero-content { max-width: 100%; margin-bottom: 30px; }
    .hero-visual { display: none; }
    .stats-grid { grid-template-columns: 1fr; }
}
</style>

<div class="main-content">
    <div class="header-wrapper" data-aos="fade-down">
        <div class="welcome-text">
            <h1>Dashboard</h1>
            <p>Pusat kendali operasional perpustakaan digital.</p>
        </div>
        <div class="time-pill">
            <i class="fa-solid fa-calendar-check"></i>
            <span id="real-time"><?= date('l, d M Y'); ?></span>
        </div>
    </div>

    <div class="hero-banner" data-aos="zoom-in-up">
        <div class="hero-content">
            <div class="sapaan-badge">
                <i class="fa-solid fa-sparkles"></i> Overview System
            </div>
            <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</h2>
            <p>
                Akses penuh dasbor tersedia. Pantau ketersediaan koleksi, 
                kelola basis data anggota, dan tinjau laporan peminjaman dalam satu platform terintegrasi.
            </p>
        </div>
        <div class="hero-visual">
            <i class="fa-solid fa-book-open-reader"></i>
        </div>
    </div>

    <div class="stats-grid">
        
        <a href="../buku/index.php" class="card-link" data-aos="fade-up" data-aos-delay="100">
            <div class="glass-card">
                <div class="card-icon icon-books">
                    <i class="fa-solid fa-book"></i>
                </div>
                <div class="card-title">Koleksi Buku</div>
                <div class="card-value"><?= number_format($countBooks); ?></div>
                <div class="card-badge">Kelola Inventaris <i class="fa-solid fa-chevron-right"></i></div>
            </div>
        </a>

        <a href="../anggota/index.php" class="card-link" data-aos="fade-up" data-aos-delay="200">
            <div class="glass-card">
                <div class="card-icon icon-users">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="card-title">Data Anggota</div>
                <div class="card-value"><?= number_format($countUsers); ?></div>
                <div class="card-badge">Lihat Member <i class="fa-solid fa-chevron-right"></i></div>
            </div>
        </a>

        <a href="../kategory/index.php" class="card-link" data-aos="fade-up" data-aos-delay="300">
            <div class="glass-card">
                <div class="card-icon icon-tags">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <div class="card-title">Kategory</div>
                <div class="card-value"><?= number_format($countKategori); ?></div>
                <div class="card-badge">Cek Kategori <i class="fa-solid fa-chevron-right"></i></div>
            </div>
        </a>

        <a href="../peminjaman/index.php" class="card-link" data-aos="fade-up" data-aos-delay="400">
            <div class="glass-card">
                <div class="card-icon icon-loan">
                    <i class="fa-solid fa-hand-holding-hand"></i>
                </div>
                <div class="card-title">Peminjaman Aktif</div>
                <div class="card-value"><?= number_format($countPinjam); ?></div>
                <div class="card-badge">Pantau Pinjaman <i class="fa-solid fa-chevron-right"></i></div>
            </div>
        </a>

    </div>
</div>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });

    function updateClock() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' };
        document.getElementById('real-time').innerText = now.toLocaleDateString('id-ID', options);
    }
    updateClock();
</script>

<?php include "../layout/footer.php"; ?>