<?php
session_start();
require "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Kami - SI-EDU</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="brand">SI-EDU</div>

    <nav class="menu">
        <a href="index.php">Home</a>
        <a href="materi.php">Materi</a>
        <a href="list_guru.php">Konselor</a>
        <a href="about.php">About</a>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="login.php" class="btn">Login</a>
        <?php else: ?>
            <?php if ($_SESSION['role'] == "admin"): ?>
                <a href="dashboard_admin.php">Dashboard</a>
            <?php elseif ($_SESSION['role'] == "guru"): ?>
                <a href="dashboard_guru.php">Dashboard</a>
            <?php else: ?>
                <a href="dashboard_siswa.php">Profil</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-red">Logout</a>
        <?php endif; ?>
    </nav>
</header>

<!-- PAGE HEADER -->
<div style="background: linear-gradient(135deg, #1c8d62 0%, #15754f 100%); color: white; padding: 60px 20px; text-align: center;">
    <h1 style="margin: 0 0 10px 0; font-size: 42px;">👥 Tentang Kami</h1>
    <p style="margin: 0; font-size: 18px; opacity: 0.9;">Tim Pengembang Platform SI-EDU</p>
</div>

<!-- ABOUT CONTENT -->
<section class="section">
    <div class="container" style="max-width: 900px;">
        <div class="card" style="margin-bottom: 40px; text-align: center;">
            <h2 style="color: #1c8d62; margin-bottom: 15px;">Tentang SI-EDU</h2>
            <p style="line-height: 1.8; color: #555;">
                SI-EDU adalah platform konseling psikososial daring yang dirancang khusus untuk siswa SMA. 
                Kami menyediakan layanan konseling yang <strong>anonim</strong>, aman, dan ramah pengguna, 
                dengan didukung oleh konselor profesional dan materi literasi kesehatan mental yang berkualitas. Misi kami adalah membantu siswa mendapatkan dukungan psikososial yang mereka butuhkan 
                dalam lingkungan yang nyaman dan terpercaya.
            </p>
        </div>

        <h2 style="text-align: center; color: #1c8d62; margin-bottom: 30px;">Tim Kami</h2>

        <div class="team-avatar">
            <!-- Profil 1 -->
            <div class="team-card">
                <div class="team-avatar">
                    <img src="rifqi.jpg" alt="Team Member 1">
                </div>
                <h3>Muh. Rifqi Adika Ram</h3>
                <p class="team-role">24029501075</p>
                <p class="team-desc">
                    You don't have to see the whole staircase, just take the first step
                </p>
                <div class="team-contact">
                    <span></span>
                </div>
            </div>

            <!-- Profil 2 -->
            <div class="team-card">
                <div class="team-avatar">
                    <img src="caca.jpg" alt="Team Member 2">
                </div>
                <h3>Anastasya Ambalele</h3>
                <p class="team-role">240209501023</p>
                <p class="team-desc">Bukan tentang seberapa sering kamu jatuh, tapi seberapa sering kamu bangkit kembali
                </p>
                <div class="team-contact">

                </div>
            </div>

            <!-- Profil 3 -->
            <div class="team-card">
                <div class="team-avatar">
                    <img src="Fatur.jpg" alt="Team Member 3">
                </div>
                <h3>Tri Ahmad Fhatur Wahyu</h3>
                <p class="team-role">240209501080</p>
                <p class="team-desc">
                    You Only Live Once, so lakukan apa yang kamu mau
                </p>
                <div class="team-contact">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KONTAK -->
<section class="section" style="background: #e8f6ef; padding: 50px 20px;">
    <div class="container" style="max-width: 700px; text-align: center;">
        <h2 style="color: #1c8d62; margin-bottom: 20px;">Hubungi Kami</h2>
        <p style="color: #555; line-height: 1.8; margin-bottom: 30px;">
            Jika Anda memiliki pertanyaan, saran, atau ingin bekerja sama dengan kami, 
            jangan ragu untuk menghubungi tim SI-EDU.
        </p>
        <div style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap;">
            <div>
                <div style="font-size: 32px; margin-bottom: 10px;">📧</div>
                <strong>Email</strong><br>
                <a href="mailto:info@educare.id" style="color: #1c8d62;">info@educare.id</a>
            </div>
            <div>
                <div style="font-size: 32px; margin-bottom: 10px;">📱</div>
                <strong>WhatsApp</strong><br>
                <a href="https://wa.me/6281234567890" style="color: #1c8d62;">+62823456789</a>
            </div>
            <div>
                <div style="font-size: 32px; margin-bottom: 10px;">📍</div>
                <strong>Alamat</strong><br>
                <span style="color: #555;">Makassar, Indonesia</span>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <p>© <?=date("Y")?> Educare. Semua hak dilindungi.</p>
</footer>

</body>
</html>