<?php
session_start();

// Inisialisasi koneksi ke database
$conn = new mysqli("localhost", "root", "", "perpustakaan");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Proteksi halaman admin
if (!isset($_SESSION['nama'])) {
    header("Location: ../auth/login.php");
    exit;
}

$error = "";
$success = false;

/* ========================================================
   PROSES SIMPAN DATA ANGGOTA (MENGGUNAKAN PREPARED STATEMENT)
   ======================================================== */
if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $no_hp  = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $status = $_POST['status'];

    // Menggunakan Prepared Statement agar 100% aman dari SQL Injection
    $stmt = $conn->prepare("INSERT INTO users (nama, email, no_hp, alamat, status) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt) {
        $stmt->bind_param("sssss", $nama, $email, $no_hp, $alamat, $status);
        
        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = "Gagal menambahkan anggota baru: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Terjadi gangguan pada sistem database: " . $conn->error;
    }
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #3730a3;
        --accent: #6366f1;
        --slate-50: #f8fafc;
        --slate-100: #f1f5f9;
        --slate-200: #e2e8f0;
        --slate-400: #94a3b8;
        --slate-700: #334155;
        --slate-900: #0f172a;
    }

    .main-content {
        margin-left: 280px;
        padding: 50px 20px;
        min-height: 100vh;
        background-color: #f1f5f9;
        background-image: radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.05) 0px, transparent 50%), 
                          radial-gradient(at 100% 0%, rgba(99, 102, 241, 0.05) 0px, transparent 50%);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.7);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }

    .form-header {
        background: var(--slate-900);
        padding: 35px;
        color: white;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .header-icon {
        width: 56px;
        height: 56px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--accent);
    }

    .header-text h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .header-text p {
        margin: 4px 0 0;
        font-size: 14px;
        color: var(--slate-400);
    }

    .form-body {
        padding: 40px;
    }

    .input-group {
        margin-bottom: 24px;
    }

    .input-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--slate-700);
        margin-bottom: 8px;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--slate-400);
        transition: 0.3s;
        pointer-events: none;
    }

    .input-control {
        width: 100%;
        padding: 13px 16px 13px 48px;
        background: var(--slate-50);
        border: 1.5px solid var(--slate-200);
        border-radius: 12px;
        font-size: 15px;
        color: var(--slate-900);
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    /* Khusus select box agar dropdown bawaan OS tidak menutupi icon */
    select.input-control {
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'></polyline></svg>");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 16px;
    }

    .input-control:focus {
        outline: none;
        background: white;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    .input-control:focus + i {
        color: var(--primary);
    }

    textarea.input-control {
        padding-top: 14px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    /* Penataan Footer Baru: Sejajar & Rapi */
    .footer-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 16px;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid var(--slate-200);
    }

    .btn-submit {
        background: var(--primary);
        color: white;
        border: none;
        padding: 13px 28px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
    }

    .btn-submit:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
    }

    .btn-cancel {
        background: white;
        color: var(--slate-700);
        text-decoration: none;
        text-align: center;
        padding: 12px 24px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 12px;
        border: 1px solid var(--slate-200);
        transition: 0.2s;
    }

    .btn-cancel:hover {
        background: var(--slate-100);
        color: var(--slate-900);
    }

    .error-alert {
        background: #fff5f5;
        padding: 16px 20px;
        border: 1px solid #fed7d7;
        color: #9b1c1c;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .admin-badge {
        background: rgba(99, 102, 241, 0.15);
        color: #a5b4fc;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 8px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-block;
        margin-bottom: 8px;
    }

    @media (max-width: 768px) {
        .main-content { margin-left: 0; padding: 20px; }
        .form-grid { grid-template-columns: 1fr; gap: 0; }
        .footer-actions { flex-direction: column-reverse; align-items: stretch; }
        .btn-cancel { text-align: center; }
    }
</style>

<div class="main-content">

    <?php if ($success): ?>
        <div id="success-toast" style="position: fixed; top: 30px; right: 30px; z-index: 9999; background: #059669; color: #ffffff; padding: 16px 24px; border-radius: 12px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 12px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); transition: all 0.4s ease; transform: translateY(0); opacity: 1;">
            <div style="background: rgba(255,255,255,0.2); width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px;">✓</div>
            <div>
                <span style="display: block; margin-bottom: 2px;">Pendaftaran Berhasil!</span>
                <span style="font-weight: 400; font-size: 13px; color: #d1fae5;">Memperbarui master data anggota...</span>
            </div>
        </div>

        <script>
            setTimeout(function() {
                var toast = document.getElementById('success-toast');
                if(toast) {
                    toast.style.transform = 'translateY(-20px)';
                    toast.style.opacity = '0';
                }
                setTimeout(function() {
                    window.location.href = 'index.php';
                }, 300);
            }, 2000);
        </script>
    <?php endif; ?>

    <div class="form-container">
        <div class="form-header">
            <div class="header-icon">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <div class="header-text">
                <span class="admin-badge"><i class="fa-solid fa-shield-halved"></i> Admin Sirkulasi</span>
                <h2>Registrasi Anggota</h2>
                <p>Silakan lengkapi informasi di bawah untuk pendaftaran anggota baru.</p>
            </div>
        </div>

        <div class="form-body">
            
            <?php if (!empty($error)): ?>
                <div class="error-alert">
                    <div style="background: #dc2626; color: #fff; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold;">!</div>
                    <span><?= $error; ?></span>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-grid">
                    <div class="input-group">
                        <label class="input-label">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <input type="text" name="nama" class="input-control" placeholder="Contoh: John Doe" required>
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                    </div>

                    <div class="input-group">
                        <label class="input-label">Alamat Email</label>
                        <div class="input-wrapper">
                            <input type="email" name="email" class="input-control" placeholder="john@example.com">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                    </div>

                    <div class="input-group">
                        <label class="input-label">Nomor Telepon</label>
                        <div class="input-wrapper">
                            <input type="text" name="no_hp" class="input-control" placeholder="0812xxxx">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                    </div>

                    <div class="input-group">
                        <label class="input-label">Status Keanggotaan</label>
                        <div class="input-wrapper">
                            <select name="status" class="input-control">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Non-Aktif</option>
                            </select>
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                </div>

                <div class="input-group">
                    <label class="input-label">Alamat Rumah</label>
                    <div class="input-wrapper">
                        <textarea name="alamat" class="input-control" rows="3" placeholder="Masukkan alamat lengkap..."></textarea>
                        <i class="fa-solid fa-map-location-dot" style="top: 22px; transform: none;"></i>
                    </div>
                </div>

                <div class="footer-actions">
                    <a href="index.php" class="btn-cancel">Batal</a>
                    <button type="submit" name="simpan" class="btn-submit">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Anggota
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>