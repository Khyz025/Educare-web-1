<?php 
require "auth.php"; 
require "koneksi.php"; 



$user_id = $_SESSION['user_id'];

$qSesi = mysqli_query($conn, "
    SELECT 
        ks.*, 
        g.nama AS guru_name
    FROM konseling_sessions ks
    LEFT JOIN users g 
        ON ks.guru_id = g.user_id
    WHERE ks.user_id = '$user_id'
    ORDER BY ks.tanggal_mulai DESC
    LIMIT 5
");
?>




<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa - SI-EDU</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="brand">SI-EDU</div>
    <nav class="menu">
        <a href="about.php">About</a>
        <a href="mulai_konseling.php">Konseling</a>
        <a href="materi.php">Materi</a>
        <a href="dashboard_siswa.php">Dashboard</a>
        <a href="logout.php" class="btn btn-red">Logout</a>
    </nav>
</header>

<div class="container">
    <!-- Header Dashboard -->
    <div class="dashboard-header">
        <h2>Dashboard Siswa</h2>
        <p>Selamat datang, <strong><?=htmlspecialchars($_SESSION['nama'])?></strong>!</p>
    </div>

    <!-- Quick Actions -->
    <div class="feature-box" style="margin-bottom: 40px;">
        <div class="feature-card" style="cursor: pointer;" onclick="location.href='mulai_konseling.php'">
            <div class="icon">💬</div>
            <h3>Mulai Konseling</h3>
            <p>Buat sesi konseling anonim dengan guru BK</p>
            <a href="mulai_konseling.php" class="btn-mini" style="margin-top: 10px;">Mulai Sekarang</a>
        </div>

        <div class="feature-card" style="cursor: pointer;" onclick="location.href='materi.php'">
            <div class="icon">📚</div>
            <h3>Materi Literasi</h3>
            <p>Akses materi kesehatan mental & literasi</p>
            <a href="materi.php" class="btn-mini" style="margin-top: 10px;">Lihat Materi</a>
        </div>
    </div>

    <!-- Riwayat Sesi Konseling -->
    <div class="card">
        <h3 style="color: #1c8d62; margin-bottom: 20px;">Riwayat Sesi Konseling Anda</h3>
        
        <?php if(mysqli_num_rows($qSesi) > 0): ?>
            <table>
                <tr>
                    <th>Kode Anonim</th>
                    <th>Konselor</th>
                    <th>Topik</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                <?php while($s = mysqli_fetch_assoc($qSesi)): ?>
                <tr>
                    <td><strong><?=htmlspecialchars($s['user_id'])?></strong></td>
                    <td><?=htmlspecialchars($s['guru_id'])?></td>
                    <td><?=htmlspecialchars($s['topik'])?></td>
                    <td>
                        <?php if($s['status'] == 'selesai'): ?>
                            <span class="badge badge-success">Selesai</span>
                        <?php elseif($s['status'] == 'berlangsung'): ?>
                            <span class="badge badge-warning">Berlangsung</span>
                        <?php else: ?>
                            <span class="badge badge-info">Menunggu</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="chat.php?session_id=<?=$s['session_id']?>">Buka Chat</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; color: #777;">
                <p>Anda belum memiliki sesi konseling.</p>
                <a href="mulai_konseling.php" class="btn-big" style="margin-top: 15px;">Mulai Konseling Pertama</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer class="footer">
    <p>© <?=date("Y")?> Educare. Semua hak dilindungi.</p>
</footer>

</body>
</html>