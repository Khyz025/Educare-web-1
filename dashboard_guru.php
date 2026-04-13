<?php
require "auth.php";
require "koneksi.php";

if ($_SESSION['role'] !== 'guru') {
    header("Location: index.php");
    exit();
}

$guru_id = $_SESSION['user_id'];

// jika ubah status via GET
if (isset($_GET['action']) && isset($_GET['session_id'])) {
    $action = $_GET['action'];
    $sid = (int)$_GET['session_id'];
    if ($action === 'selesai') {
        mysqli_query($conn, "UPDATE konseling_sessions SET status='selesai', tanggal_selesai=NOW() WHERE session_id=$sid AND guru_id=$guru_id");
    } elseif ($action === 'mulai') {
        mysqli_query($conn, "UPDATE konseling_sessions SET status='berlangsung', tanggal_mulai=NOW() WHERE session_id=$sid AND guru_id=$guru_id");
    }
    header("Location: dashboard_guru.php");
    exit();
}

$q = mysqli_query($conn, "SELECT session_id, user_id, guru_id, topik, status, tanggal_mulai, tanggal_selesai
    FROM konseling_sessions
    WHERE guru_id = '$guru_id'
    ORDER BY tanggal_mulai DESC
");

// Hitung statistik
$qTotal = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM konseling_sessions WHERE guru_id = '$guru_id'");
$totalSesi = mysqli_fetch_assoc($qTotal)['cnt'];

$qAktif = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM konseling_sessions WHERE guru_id = '$guru_id' AND status='berlangsung'");
$sesiAktif = mysqli_fetch_assoc($qAktif)['cnt'];

$qSelesai = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM konseling_sessions WHERE guru_id = '$guru_id' AND status='selesai'");
$sesiSelesai = mysqli_fetch_assoc($qSelesai)['cnt'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Guru - SI-EDU</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="brand">SI-EDU</div>
    <nav class="menu">
        <a href="About.php">About</a>
        <a href="materi.php">Materi</a>
        <a href="dashboard_guru.php">Dashboard</a>
        <a href="logout.php" class="btn btn-red">Logout</a>
    </nav>
</header>

<div class="container">
    <!-- Header Dashboard -->
    <div class="dashboard-header">
        <h2>👨‍🏫 Dashboard Guru</h2>
        <p>Selamat datang, <strong><?=htmlspecialchars($_SESSION['nama'])?></strong></p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats">
        <div class="card">
            <div style="font-size: 24px; margin-bottom: 10px;">📋</div>
            <div>Total Sesi</div>
            <strong><?=$totalSesi?></strong>
        </div>
        <div class="card">
            <div style="font-size: 24px; margin-bottom: 10px;">⏳</div>
            <div>Sesi Aktif</div>
            <strong><?=$sesiAktif?></strong>
        </div>
        <div class="card">
            <div style="font-size: 24px; margin-bottom: 10px;">✅</div>
            <div>Sesi Selesai</div>
            <strong><?=$sesiSelesai?></strong>
        </div>
    </div>

    <!-- Daftar Sesi -->
    <div class="card">
        <h3 style="color: #1c8d62; margin-bottom: 20px;">💬 Sesi Konseling Anda</h3>
        
        <?php if(mysqli_num_rows($q) > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Kode Anon</th>
                <th>Topik</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
            <?php 
            mysqli_data_seek($q, 0); // Reset pointer
            while($r = mysqli_fetch_assoc($q)): 
            ?>
            <tr>
                <td><?=$r['session_id']?></td>
                <td><strong><?=htmlspecialchars($r['user_id'])?></strong></td>
                <td><?=htmlspecialchars($r['topik'])?></td>
                <td>
                    <?php if($r['status'] == 'selesai'): ?>
                        <span class="badge badge-success">Selesai</span>
                    <?php elseif($r['status'] == 'berlangsung'): ?>
                        <span class="badge badge-warning">Berlangsung</span>
                    <?php else: ?>
                        <span class="badge badge-info">Menunggu</span>
                    <?php endif; ?>
                </td>
                <td><?=date('d M Y', strtotime($r['tanggal_mulai']))?></td>
                <td>
                    <a href="chat.php?session_id=<?=$r['session_id']?>" class="btn-mini">💬 Chat</a>
                    
                    <?php if($r['status'] == 'menunggu'): ?>
                        <a href="dashboard_guru.php?action=mulai&session_id=<?=$r['session_id']?>" 
                           class="btn-mini" style="background: #f39c12;">
                            ▶️ Mulai
                        </a>
                    <?php endif; ?>
                    
                    <?php if($r['status'] != 'selesai'): ?>
                        <a href="dashboard_guru.php?action=selesai&session_id=<?=$r['session_id']?>" 
                           class="btn-mini" style="background: #27ae60;"
                           onclick="return confirm('Tandai sesi ini selesai?')">
                            ✓ Selesai
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
        <div style="text-align: center; padding: 40px; color: #777;">
            <p>Belum ada sesi konseling yang ditugaskan kepada Anda.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<footer class="footer">
    <p>© <?=date("Y")?> Educare. Semua hak dilindungi.</p>
</footer>

</body>
</html>