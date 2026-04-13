<?php
session_start();
require "koneksi.php";

// Ambil semua guru
$qGuru = mysqli_query($conn, "SELECT user_id, nama, email FROM users WHERE role='guru'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Konselor - SI-EDU</title>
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
    <h1 style="margin: 0 0 10px 0; font-size: 42px;">Konselor Kami</h1>
    <p style="margin: 0; font-size: 18px; opacity: 0.9;">Tim konselor profesional siap membantu Anda</p>
</div>

<!-- DAFTAR KONSELOR -->
<section class="section">
    <div class="guru-box">
        <?php $i = 0; while ($g = mysqli_fetch_assoc($qGuru)): ?>
        <?php $img = ($i % 2 == 0) ? 'fatur.jpg' : 'tama.jpg'; ?>
        <div class="guru-card">
            <img src="<?=htmlspecialchars($img)?>" alt="<?=htmlspecialchars($g['nama'])?>">
            <h3><?=htmlspecialchars($g['nama'])?></h3>
            <small><?=htmlspecialchars($g['email'])?></small>
            <p style="color: #666; font-size: 13px; margin: 10px 0;">Konselor BK</p>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'siswa'): ?>
                <a href="mulai_konseling.php?guru=<?=$g['user_id']?>" class="btn-mini">Pilih Konselor</a>
            <?php else: ?>
                <a href="login.php" class="btn-mini">Login untuk Konseling</a>
            <?php endif; ?>
        </div>
        <?php $i++; endwhile; ?>
    </div>
</section>

<footer class="footer">
    <p>© <?=date("Y")?> Educare. Semua hak dilindungi.</p>
</footer>

</body>
</html>