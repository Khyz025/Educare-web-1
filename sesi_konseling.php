<?php
require "auth.php";
require "koneksi.php";

if(!isset($_GET['anon_id'])) {
    header("Location: mulai_konseling.php");
    exit();
}

$anon_id = (int)$_GET['anon_id'];

// Ambil data token anonim
$qToken = mysqli_query($conn, "SELECT * FROM anon_token WHERE user_id = $user_id LIMIT 1");
$token = mysqli_fetch_assoc($qToken);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mulai Sesi Konseling - SI-EDU</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="brand">SI-EDU</div>
    <nav class="menu">
        <a href="index.php">Home</a>
        <a href="dashboard_siswa.php">Dashboard</a>
        <a href="logout.php" class="btn btn-red">Logout</a>
    </nav>
</header>

<div class="container">
    <div class="card" style="max-width: 700px; margin: 40px auto;">
        <h2 style="color: #1c8d62; text-align: center; margin-bottom: 10px;">Mulai Sesi Konseling</h2>
        <p style="text-align: center; color: #666; margin-bottom: 30px;">
            Identitas Anda akan dilindungi dengan kode anonim
        </p>

        <?php if($token): ?>
        <div style="background: #e8f6ef; padding: 15px; border-radius: 8px; margin-bottom: 25px; text-align: center;">
            <p style="margin: 0; color: #1c8d62; font-weight: 600;">Kode Anonim Anda:</p>
            <h3 style="margin: 10px 0; color: #1c8d62; font-size: 24px;"><?=htmlspecialchars($token['kode_anonim'])?></h3>
            <small style="color: #666;">Simpan kode ini untuk referensi sesi Anda</small>
        </div>
        <?php endif; ?>

        <form action="buat_sesi.php" method="POST" class="form-section">
            <input type="hidden" name="anon_id" value="<?=$anon_id?>">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">
                    Pilih Konselor:
                </label>
                <select name="guru_id" required style="width: 100%;">
                    <option value="">-- Pilih Guru BK --</option>
                    <?php
                    $qGuru = mysqli_query($conn, "SELECT user_id, nama, email FROM users WHERE role='guru'");
                    while ($g = mysqli_fetch_assoc($qGuru)) {
                        echo "<option value='{$g['user_id']}'>{$g['nama']} ({$g['email']})</option>";
                    }
                    ?>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">
                    Topik Konseling:
                </label>
                <input type="text" name="topik" placeholder="Contoh: Masalah Akademik, Pergaulan, dll." required>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">
                    Deskripsi Masalah:
                </label>
                <textarea name="deskripsi" rows="5" placeholder="Ceritakan masalah yang ingin Anda konsultasikan..." required></textarea>
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn-big">Mulai Konseling</button>
                <a href="dashboard_siswa.php" class="btn-outline" style="margin-left: 10px;">Kembali</a>
            </div>
        </form>
    </div>
</div>

<footer class="footer">
    <p>© <?=date("Y")?> Educare. Semua hak dilindungi.</p>
</footer>

</body>
</html>