<?php
require "auth.php";
require "koneksi.php";
require "function.php";

// Cek apakah user adalah siswa
if ($_SESSION['role'] !== 'siswa') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Generate atau ambil token anonim yang masih berlaku
$qToken = mysqli_query($conn, "SELECT * FROM anon_token WHERE user_id = $user_id ORDER BY berlaku_hingga DESC LIMIT 1");

if (mysqli_num_rows($qToken) > 0) {
    $token = mysqli_fetch_assoc($qToken);
} else {
    // Buat token baru
    $kode_anon = generateAnonToken();
    mysqli_query($conn, "INSERT INTO anon_token (user_id, kode_anonim, berlaku_hingga) VALUES ($user_id, '$kode_anon', NOW())");
    
    $qToken = mysqli_query($conn, "SELECT * FROM anon_token WHERE user_id = $user_id ORDER BY berlaku_hingga DESC LIMIT 1");
    $token = mysqli_fetch_assoc($qToken);
}

// Ambil daftar guru
$qGuru = mysqli_query($conn, "SELECT user_id, nama, email FROM users WHERE role='guru'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mulai Konseling - SI-EDU</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="brand">SI-EDU</div>
    <nav class="menu">
        <a href="index.php">Home</a>
        <a href="materi.php">Materi</a>
        <a href="dashboard_siswa.php">Dashboard</a>
        <a href="logout.php" class="btn btn-red">Logout</a>
    </nav>
</header>

<!-- PAGE HEADER -->
<div style="background: linear-gradient(135deg, #1c8d62 0%, #15754f 100%); color: white; padding: 60px 20px; text-align: center;">
    <h1 style="margin: 0 0 10px 0; font-size: 42px;">💬 Mulai Konseling</h1>
    <p style="margin: 0; font-size: 18px; opacity: 0.9;">Identitas Anda akan dilindungi dengan kode anonim</p>
</div>

<div class="container">
    <div class="card" style="max-width: 700px; margin: 40px auto;">
        <!-- Token Anonim Info -->
        <?php if($token): ?>
        <div style="background: linear-gradient(135deg, #e8f6ef 0%, #c8e8d7 100%); padding: 20px; border-radius: 12px; margin-bottom: 30px; text-align: center;">
            <div style="font-size: 30px; margin-bottom: 10px;">🔒</div>
            <p style="margin: 0; color: #1c8d62; font-weight: 600;">Kode Anonim Anda:</p>
            <h3 style="margin: 10px 0; color: #1c8d62; font-size: 28px; letter-spacing: 2px;"><?=htmlspecialchars($token['kode_anonim'])?></h3>
            <small style="color: #666;">Hanya konselor yang Anda pilih yang dapat melihat percakapan ini</small>
        </div>
        <?php endif; ?>

        <!-- Form Konseling -->
        <form action="buat_sesi.php" method="POST" class="form-section">
            <h4 style="text-align: center; margin-bottom: 25px;">Buat Sesi Konseling Baru</h4>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">
                    👨‍🏫 Pilih Konselor:
                </label>
                <select name="guru_id" required>
                    <option value="">-- Pilih Guru BK --</option>
                    <?php while ($g = mysqli_fetch_assoc($qGuru)): ?>
                        <option value="<?=$g['user_id']?>">
                            <?=htmlspecialchars($g['nama'])?> (<?=htmlspecialchars($g['email'])?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">
                    📋 Topik Konseling:
                </label>
                <input type="text" name="topik" placeholder="Contoh: Masalah Akademik, Pergaulan, Kesehatan Mental" required>
                <small style="color: #666; display: block; margin-top: 5px;">
                    💡 Berikan judul singkat untuk sesi konseling Anda
                </small>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">
                    📝 Deskripsi Masalah (Opsional):
                </label>
                <textarea name="deskripsi" rows="6" placeholder="Ceritakan masalah yang ingin Anda konsultasikan secara lebih detail...&#10;&#10;Ingat: Identitas Anda terlindungi dengan kode anonim."></textarea>
                <small style="color: #666; display: block; margin-top: 5px;">
                    💡 Semakin detail informasi yang Anda berikan, semakin baik konselor dapat membantu Anda
                </small>
            </div>

            <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ffc107;">
                <strong style="color: #856404;">⚠️ Perhatian:</strong>
                <ul style="margin: 10px 0 0 20px; color: #856404;">
                    <li>Layanan ini bersifat anonim dan rahasia</li>
                    <li>Konselor akan merespons sesegera mungkin</li>
                    <li>Anda dapat mengecek status sesi di Dashboard</li>
                </ul>
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn-big">🚀 Mulai Konseling</button>
                <a href="dashboard_siswa.php" class="btn-outline" style="margin-left: 10px;">← Kembali</a>
            </div>
        </form>
    </div>

    <!-- Info Box -->
    <div style="max-width: 700px; margin: 20px auto;">
        <div class="feature-box">
            <div class="feature-card">
                <div class="icon">🔒</div>
                <h3>Aman & Anonim</h3>
                <p>Identitas Anda dilindungi dengan sistem kode anonim</p>
            </div>
            <div class="feature-card">
                <div class="icon">👨‍🏫</div>
                <h3>Konselor Profesional</h3>
                <p>Bimbingan dari guru BK yang berpengalaman</p>
            </div>
            <div class="feature-card">
                <div class="icon">💬</div>
                <h3>Chat Real-time</h3>
                <p>Komunikasi langsung melalui sistem chat</p>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <p>© <?=date("Y")?> Educare. Semua hak dilindungi.</p>
</footer>

</body>
</html>