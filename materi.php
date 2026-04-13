<?php
require "auth.php";
require "koneksi.php";

$role = $_SESSION['role'];
// tambah materi (admin)
if ($role === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['judul'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $konten = mysqli_real_escape_string($conn, $_POST['konten']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    mysqli_query($conn, "INSERT INTO materi_literasi (judul, konten, kategori, tanggal_upload) VALUES ('$judul', '$konten', '$kategori', NOW())");
    header("Location: materi.php");
    exit();
}

// hapus materi (admin)
if ($role === 'admin' && isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM materi_literasi WHERE materi_id = $id");
    header("Location: materi.php");
    exit();
}

$q = mysqli_query($conn, "SELECT * FROM materi_literasi ORDER BY tanggal_upload DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Materi Literasi - SI-EDU</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="brand">SI-EDU</div>
    <nav class="menu">
        <a href="about.php">About</a>
        <a href="materi.php">Materi</a>
        <a href="list_guru.php">Konselor</a>
        
        <?php if ($_SESSION['role'] == "admin"): ?>
            <a href="dashboard_admin.php">Dashboard</a>
        <?php elseif ($_SESSION['role'] == "guru"): ?>
            <a href="dashboard_guru.php">Dashboard</a>
        <?php else: ?>
            <a href="dashboard_siswa.php">Dashboard</a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-red">Logout</a>
    </nav>
</header>

<!-- PAGE HEADER -->
<div style="background: linear-gradient(135deg, #1c8d62 0%, #15754f 100%); color: white; padding: 60px 20px; text-align: center;">
    <h1 style="margin: 0 0 10px 0; font-size: 42px;">📚 Materi Literasi</h1>
    <p style="margin: 0; font-size: 18px; opacity: 0.9;">Kesehatan Mental & Literasi Digital</p>
</div>

<div class="container">
    <?php if ($role === 'admin'): ?>
    <div class="form-section" style="margin-top: 30px;">
        <h4>➕ Tambah Materi Baru</h4>
        <form method="post">
            <input type="text" name="judul" placeholder="Judul Materi" required>
            <input type="text" name="kategori" placeholder="Kategori (contoh: Kesehatan Mental, Literasi Digital)">
            <textarea name="konten" rows="6" placeholder="Isi Materi..." required></textarea>
            <button class="btn-primary" type="submit">Simpan Materi</button>
        </form>
    </div>
    <?php endif; ?>

    <h3 style="color: #1c8d62; margin: 40px 0 25px 0;">Daftar Materi</h3>
    
    <div class="materi-list">
        <?php while($m = mysqli_fetch_assoc($q)): ?>
            <div>
                <h3><?=htmlspecialchars($m['judul'])?></h3>
                <small>📂 Kategori: <?=htmlspecialchars($m['kategori'])?> | 📅 <?= date('d M Y', strtotime($m['tanggal_upload'])) ?></small>
                <p><?=nl2br(htmlspecialchars(substr($m['konten'],0,300)))?>...</p>
                <p>
                    <a href="materi_detail.php?id=<?=$m['materi_id']?>">Baca Selengkapnya →</a>
                    <?php if ($role === 'admin'): ?>
                        | <a href="materi.php?delete=<?=$m['materi_id']?>" onclick="return confirm('Hapus materi ini?')" style="color: #c0392b;">Hapus</a>
                    <?php endif; ?>
                </p>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<footer class="footer">
    <p>© <?=date("Y")?> Educare. Semua hak dilindungi.</p>
</footer>

</body>
</html>