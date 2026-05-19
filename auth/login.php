<?php
session_start();

$conn = new mysqli("localhost", "root", "", "perpustakaan");

$error = "";

if (isset($_POST['login'])) {

    $nama = $_POST['nama'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE nama='$nama'");

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();

        if ($password == $data['password']) {

            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = $data['role'];

            header("Location: ../dashboard/index.php");
            exit;

        } else {
            $error = "Password salah";
        }

    } else {
        $error = "Akun tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Perpustakaan</title>

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<!-- ICON -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- AOS ANIMATION -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    font-family:'Inter', sans-serif;
    box-sizing:border-box;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;

    background: #0f172a;
}

/* =========================
   ANIMATED BACKGROUND
========================= */
.bg{
    position:absolute;
    width:100%;
    height:100%;
    overflow:hidden;
}

.circle{
    position:absolute;
    border-radius:50%;
    filter:blur(80px);
    opacity:0.6;
    animation: float 8s infinite ease-in-out alternate;
}

.circle1{
    width:300px;
    height:300px;
    background:#6366f1;
    top:10%;
    left:10%;
}

.circle2{
    width:400px;
    height:400px;
    background:#22c55e;
    bottom:10%;
    right:10%;
    animation-delay:2s;
}

.circle3{
    width:250px;
    height:250px;
    background:#f97316;
    top:50%;
    left:60%;
    animation-delay:4s;
}

@keyframes float{
    from{ transform:translateY(0px) scale(1);}
    to{ transform:translateY(-40px) scale(1.1);}
}

/* =========================
   LOGIN BOX
========================= */
.box{
    width:380px;
    padding:40px;
    border-radius:18px;

    background:rgba(255,255,255,0.07);
    backdrop-filter: blur(20px);

    border:1px solid rgba(255,255,255,0.1);
    box-shadow:0 30px 80px rgba(0,0,0,0.4);

    z-index:10;
}

/* TITLE */
.title{
    color:white;
    font-size:24px;
    font-weight:700;
}

.sub{
    color:#94a3b8;
    font-size:13px;
    margin-bottom:25px;
}

/* ERROR */
.error{
    background:rgba(239,68,68,0.15);
    color:#fca5a5;
    padding:10px;
    border-radius:8px;
    font-size:13px;
    margin-bottom:12px;
}

/* INPUT */
.input-group{
    position:relative;
    margin-bottom:15px;
}

.input-group i{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    color:#94a3b8;
}

input{
    width:100%;
    padding:12px 12px 12px 38px;
    border-radius:10px;

    border:1px solid rgba(255,255,255,0.1);
    background:rgba(255,255,255,0.05);
    color:white;

    outline:none;
}

input:focus{
    border-color:#6366f1;
    box-shadow:0 0 0 3px rgba(99,102,241,0.2);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;

    border:none;
    border-radius:10px;

    background:linear-gradient(135deg,#6366f1,#22c55e);
    color:white;
    font-weight:600;

    cursor:pointer;
    transition:0.2s;
}

button:hover{
    transform:translateY(-2px);
    opacity:0.9;
}

/* FOOTER TEXT */
.footer{
    text-align:center;
    margin-top:15px;
    color:#94a3b8;
    font-size:12px;
}

</style>
</head>

<body>

<!-- BACKGROUND -->
<div class="bg">
    <div class="circle circle1"></div>
    <div class="circle circle2"></div>
    <div class="circle circle3"></div>
</div>

<!-- LOGIN BOX -->
<div class="box" data-aos="zoom-in">

    <div class="title" data-aos="fade-down">Login Admin</div>
    <div class="sub" data-aos="fade-up">Perpustakaan Management System</div>

    <?php if($error != "") { ?>
        <div class="error" data-aos="shake"><?= $error; ?></div>
    <?php } ?>

    <form method="POST">

        <div class="input-group" data-aos="fade-right">
            <i class="fas fa-user"></i>
            <input type="text" name="nama" placeholder="Username" required>
        </div>

        <div class="input-group" data-aos="fade-left">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button name="login" data-aos="zoom-in-up">
            Masuk
        </button>

    </form>

    <div class="footer">
        © Perpustakaan System
    </div>

</div>

<!-- AOS SCRIPT -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 800,
    once: true
});
</script>

</body>
</html>