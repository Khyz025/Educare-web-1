<?php
require "auth.php";
require "koneksi.php";

// hanya admin boleh akses
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// statistik sederhana
$qUsers = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM users");
$users = mysqli_fetch_assoc($qUsers)['cnt'];

$qSesi = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM konseling_sessions");
$sessions = mysqli_fetch_assoc($qSesi)['cnt'];

$qMateri = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM materi_literasi");
$materi = mysqli_fetch_assoc($qMateri)['cnt'];

// AMBIL LOG AKTIVITAS (perbaikan JOIN: pastikan users.user_id sesuai skema tabel users)
$sqlLog = "
    SELECT log_aktivitas.*, users.nama 
    FROM log_aktivitas
    LEFT JOIN users ON log_aktivitas.user_id = users.user_id
    ORDER BY log_aktivitas.timestamp DESC
    LIMIT 50
";

$qLog = mysqli_query($conn, $sqlLog);

if (!$qLog) {
    // debug friendly: tampilkan error MySQL kalau query gagal
    die("Query log_aktivitas gagal: " . mysqli_error($conn));
}

;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SI-EDU</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="brand">SI-EDU</div>
    <nav class="menu">
        <a href="about.php">About</a>
        <a href="materi.php">Materi</a>
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="logout.php" class="btn btn-red">Logout</a>
    </nav>
</header>

<div class="container">
    <!-- Header Dashboard -->
    <div class="dashboard-header">
        <h2>🎯 Dashboard Admin</h2>
        <p>Selamat datang, <strong><?=htmlspecialchars($_SESSION['nama'])?></strong></p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats">
        <div class="card">
            <div style="font-size: 24px; margin-bottom: 10px;">👥</div>
            <div>Total Pengguna</div>
            <strong><?=$users?></strong>
        </div>
        <div class="card">
            <div style="font-size: 24px; margin-bottom: 10px;">💬</div>
            <div>Total Sesi Konseling</div>
            <strong><?=$sessions?></strong>
        </div>
        <div class="card">
            <div style="font-size: 24px; margin-bottom: 10px;">📚</div>
            <div>Total Materi</div>
            <strong><?=$materi?></strong>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="feature-box" style="margin: 30px 0;">
        <div class="feature-card" style="cursor: pointer;" onclick="location.href='materi.php'">
            <div class="icon">📝</div>
            <h3>Kelola Materi</h3>
            <p>Tambah, edit, atau hapus materi literasi</p>
            <a href="materi.php" class="btn-mini" style="margin-top: 10px;">Kelola</a>
        </div>
    </div>

    <!-- Data Sesi Terbaru -->
    <div class="card">
        <h3 style="color: #1c8d62; margin-bottom: 20px;">📊 Sesi Konseling Terbaru</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Kode Anon</th>
                <th>Guru</th>
                <th>Topik</th>
                <th>Status</th>
                <th>Tanggal Mulai</th>
                <th>Aksi</th>
            </tr>
            <?php
            $q = mysqli_query($conn, "SELECT ks.session_id, ks.user_id, g.nama AS guru, ks.topik, ks.status, ks.tanggal_mulai
                FROM konseling_sessions ks
                LEFT JOIN users g ON ks.guru_id = g.user_id
                ORDER BY ks.tanggal_mulai DESC LIMIT 10");
            while ($r = mysqli_fetch_assoc($q)):
            ?>
            <tr>
                <td><?=$r['session_id']?></td>
                <td><strong><?=htmlspecialchars($r['user_id'])?></strong></td>
                <td><?=htmlspecialchars($r['guru'])?></td>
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
                <td><?=date('d M Y, H:i', strtotime($r['tanggal_mulai']))?></td>
                <td>
                    <a href="chat.php?session_id=<?=$r['session_id']?>">Lihat Chat</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <!-- ============================= -->
    <!-- BAGIAN LOG AKTIVITAS -->
    <!-- ============================= -->

    <div class="card" style="margin-top: 40px;">
        <h3 style="color: #1c8d62; margin-bottom: 20px;">🗂 Log Aktivitas Terbaru</h3>

        <table>
            <tr>
                <th>Waktu</th>
                <th>Pengguna</th>
                <th>Aktivitas</th>
            </tr>

            <?php while ($log = mysqli_fetch_assoc($qLog)): ?>
            <tr>
                <td><?= $log['timestamp'] ?></td>
                <td><?= $log['nama'] ?? ('User ID: '.$log['user_id']) ?></td>
                <td><?= htmlspecialchars($log['aktivitas']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

<footer class="footer">
    <p>© <?=date("Y")?> Educare. Semua hak dilindungi.</p>
</footer>

</body>
</html>
