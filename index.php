<?php
session_start();
require "koneksi.php";

// Ambil beberapa guru untuk ditampilkan (tampilkan 2 guru berbeda)
$qGuru = mysqli_query($conn, "SELECT user_id, nama, email FROM users WHERE role='guru' LIMIT 2");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SI-EDU - Platform Konseling Psikososial Daring</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="brand">SI-EDU</div>

    <nav class="menu">
        <a href="index.php">Home</a>
        <a href="<?= !isset($_SESSION['user_id']) ? 'login.php' : 'materi.php' ?>">Materi</a>
        <a href="<?= !isset($_SESSION['user_id']) ? 'login.php' : 'list_guru.php' ?>">Konselor</a>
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

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-text">
        <h1>Selamat Datang di SI-EDU</h1>
        <p>
            Platform konseling psikososial bagi siswa SMA.  
            Layanan <b>anonim</b>, aman, dan ramah pengguna.
        </p>

        <div class="hero-action">
            <a href="<?= !isset($_SESSION['user_id']) ? 'login.php' : 'mulai_konseling.php' ?>" class="btn-big">Mulai Konseling</a>
            <a href="<?= !isset($_SESSION['user_id']) ? 'login.php' : 'materi.php' ?>" class="btn-outline">Materi Literasi</a>
        </div>
    </div>

    <div class="hero-img">
        <img src="illustration.png" alt="Illustration">
    </div>
</section>

<!-- FITUR -->
<section class="section">
    <h2>Fitur SI-EDU</h2>

    <div class="feature-box">
        <div class="feature-card">
            <div class="icon">💬</div>
            <h3>Konseling Anonim</h3>
            <p>Sesi konseling menggunakan anon_token sehingga identitas siswa aman.</p>
        </div>

        <div class="feature-card">
            <div class="icon">🔀</div>
            <h3>Sesi Konseling</h3>
            <p>Siswa dapat memilih guru BK lalu membuka sesi konseling pribadi.</p>
        </div>

        <div class="feature-card">
            <div class="icon">📨</div>
            <h3>Chat Konseling</h3>
            <p>Guru dan siswa dapat berkomunikasi melalui sistem chat di platform.</p>
        </div>

        <div class="feature-card">
            <div class="icon">📚</div>
            <h3>Materi Literasi</h3>
            <p>Tersedia materi kesehatan mental beserta sistem penilaian materi.</p>
        </div>

        <div class="feature-card">
            <div class="icon">📝</div>
            <h3>Penilaian Materi</h3>
            <p>Siswa dapat memberi penilaian dari 1-5 serta komentar.</p>
        </div>

        <div class="feature-card">
            <div class="icon">🛡️</div>
            <h3>Log Aktivitas</h3>
            <p>Setiap aktivitas user tercatat otomatis untuk keamanan & monitoring.</p>
        </div>
    </div>
</section>

<!-- DAFTAR KONSELOR -->
<section class="section">
    <h2>Konselor</h2>

    <div class="guru-box">
        <?php $i = 0; while ($g = mysqli_fetch_assoc($qGuru)): ?>
        <?php $img = ($i % 2 == 0) ? 'fatur.jpg' : 'tama.jpg'; ?>
        <div class="guru-card">
            <img src="<?=htmlspecialchars($img)?>" alt="<?=htmlspecialchars($g['nama'])?>">
            <h3><?=htmlspecialchars($g['nama'])?></h3>
            <small><?=htmlspecialchars($g['email'])?></small>
            <br>
            <a href="<?= !isset($_SESSION['user_id']) ? 'login.php' : 'mulai_konseling.php?guru='.$g['user_id'] ?>" class="btn-mini">Pilih Konselor</a>
        </div>
        <?php $i++; endwhile; ?>
    </div>
</section>

<footer class="footer">
    <p>© <?=date("Y")?> Educare. Semua hak dilindungi.</p>
</footer>

</body>
</html>