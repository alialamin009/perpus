<?php
session_start();
$conn = new mysqli("localhost", "root", "", "perpustakaan");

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

$error = "";
$success = false;

// =========================
// PROSES TAMBAH 
// =========================
if (isset($_POST['submit'])) {

    $nama_kategori = trim($_POST['nama_kategori']);

    if ($nama_kategori == "") {
        $error = "Nama kategori wajib diisi!";
    } else {

        $stmt = $conn->prepare("INSERT INTO kategory (nama_kategori) VALUES (?)");

        if (!$stmt) {
            die("Prepare gagal: " . $conn->error);
        }

        $stmt->bind_param("s", $nama_kategori);

        if ($stmt->execute()) {
            $stmt->close();
            // Set flag sukses ke true agar JavaScript mendeteksi redirect
            $success = true; 
        } else {
            $error = "Gagal menyimpan data: " . $stmt->error;
        }
    }
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<div style="margin-left: 280px; padding: 50px 60px; font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #f3f4f6; min-height: 100vh; box-sizing: border-box; position: relative;">

    <?php if ($success): ?>
        <div id="success-toast" style="position: fixed; top: 30px; right: 30px; z-index: 9999; background: #059669; color: #ffffff; padding: 16px 24px; border-radius: 12px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 12px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); transition: all 0.5s ease-in-out; transform: translateY(0); opacity: 1;">
            <div style="background: rgba(255,255,255,0.2); width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px;">✓</div>
            <div>
                <span style="display: block; margin-bottom: 2px;">Sukses Tersimpan!</span>
                <span style="font-weight: 400; font-size: 13px; color: #d1fae5;">Mengalihkan kembali ke data kategori...</span>
            </div>
        </div>

        <script>
            // Jalankan timer untuk menyembunyikan notifikasi dan redirect setelah 3 detik
            setTimeout(function() {
                var toast = document.getElementById('success-toast');
                if(toast) {
                    toast.style.transform = 'translateY(-20px)';
                    toast.style.opacity = '0';
                }
                
                // Pindah halaman tepat setelah 3 detik
                setTimeout(function() {
                    window.location.href = 'index.php';
                }, 300); 
            }, 2700); // Mulai animasi memudar sebelum genap 3 detik
        </script>
    <?php endif; ?>

    <div style="max-width: 650px; margin-bottom: 35px; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 500; color: #9ca3af; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
                <span>Katalog Buku</span>
                <span style="color: #d1d5db;">/</span>
                <a href="index.php" style="color: #6b7280; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#4f46e5'" onmouseout="this.style.color='#6b7280'">Kategori</a>
                <span style="color: #d1d5db;">/</span>
                <span style="color: #4f46e5;">Baru</span>
            </div>
            <h1 style="color: #111827; margin: 0; font-size: 28px; font-weight: 800; letter-spacing: -0.03em;">Tambah Kategori</h1>
        </div>
        
        <a href="index.php" style="display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 10px; color: #4b5563; text-decoration: none; box-shadow: 0 1px 2px rgba(0,0,0,0.05); transition: all 0.2s;" onmouseover="this.style.background='#f9fafb'; this.style.borderColor='#d1d5db';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e5e7eb';" title="Kembali ke Daftar">
            ←
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div style="max-width: 650px; background: #fff5f5; padding: 16px 20px; border: 1px solid #fed7d7; color: #9b1c1c; border-radius: 12px; font-size: 14px; font-weight: 500; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.05);">
            <div style="background: #dc2626; color: #fff; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold;">!</div>
            <span><?= $error; ?></span>
        </div>
    <?php endif; ?>

    <div style="max-width: 650px; background: #ffffff; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.02), 0 4px 6px -2px rgba(0,0,0,0.02), 0 0 0 1px rgba(0,0,0,0.04); overflow: hidden;">
        
        <form method="POST" style="margin: 0;">
            
            <div style="padding: 35px 40px;">
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <label for="nama_kategori" style="color: #1f2937; font-weight: 600; font-size: 14px; letter-spacing: -0.01em;">
                        Nama Kategori Master <span style="color: #ef4444;">*</span>
                    </label>
                    
                    <input 
                        type="text" 
                        id="nama_kategori"
                        name="nama_kategori" 
                        placeholder="Ketik nama kategori di sini (cth: Biografi, Komik)"
                        style="width: 100%; padding: 14px 18px; border: 1px solid #d1d5db; border-radius: 10px; font-size: 15px; color: #111827; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); box-sizing: border-box; background-color: #ffffff;"
                        onfocus="this.style.borderColor='#4f46e5'; this.style.boxShadow='0 0 0 4px rgba(79, 70, 229, 0.12)';"
                        onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='none';"
                        autocomplete="off"
                        required
                    >
                    
                    <p style="color: #9ca3af; font-size: 13px; margin: 4px 0 0 0; line-height: 1.5;">
                        Sistem mendeteksi sensitivitas huruf. Pastikan ejaan benar untuk mempermudah pencarian buku oleh pustakawan.
                    </p>
                </div>
            </div>

            <div style="padding: 24px 40px; background: #f9fafb; border-top: 1px solid #f3f4f6; display: flex; align-items: center; justify-content: flex-end; gap: 16px;">
                
                <a href="index.php" 
                   style="color: #4b5563; text-decoration: none; font-size: 14px; font-weight: 600; padding: 12px 24px; border-radius: 10px; border: 1px solid #e5e7eb; transition: all 0.2s; background: #ffffff; text-align: center; box-shadow: 0 1px 2px rgba(0,0,0,0.05);"
                   onmouseover="this.style.background='#f3f4f6'; this.style.borderColor='#d1d5db'; this.style.color='#111827'"
                   onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e5e7eb'; this.style.color='#4b5563'">
                   Batal
                </a>

                <button 
                    type="submit" 
                    name="submit"
                    style="background: #4f46e5; color: #ffffff; padding: 12px 28px; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2), 0 2px 4px -1px rgba(79, 70, 229, 0.1);"
                    onmouseover="this.style.background='#4338ca'; this.style.transform='translateY(-1px)';"
                    onmouseout="this.style.background='#4f46e5'; this.style.transform='translateY(0)';"
                    onmousedown="this.style.transform='translateY(1px)';">
                    Simpan Data
                </button>
                
            </div>

        </form>
    </div>

</div>

<?php include "../layout/footer.php"; ?>