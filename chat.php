<?php
require "auth.php";
require "koneksi.php";
require "function.php";

if (!isset($_GET['session_id'])) {
    echo "Session ID tidak ditemukan.";
    exit();
}
$session_id = (int)$_GET['session_id'];

// ambil detail sesi
$q = mysqli_query($conn, "SELECT * FROM konseling_sessions WHERE session_id = $session_id LIMIT 1");
$sesi = mysqli_fetch_assoc($q);

if (!$sesi) {
    echo "Sesi tidak ditemukan.";
    exit();
}

// handle kirim pesan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pesan'])) {
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    mysqli_query(
        $conn,
        "INSERT INTO konseling_messages (session_id, pengirim_id, pesan, waktu_kirim)
         VALUES ($session_id, {$_SESSION['user_id']}, '$pesan', NOW())"
    );

    addLog($conn, $_SESSION['user_id'], "Mengirim pesan pada sesi $session_id");
    header("Location: chat.php?session_id=$session_id");
    exit();
}

// dapatkan messages (JOIN UNTUK AMBIL ROLE & USERNAME)
$msgs = mysqli_query($conn, "
    SELECT m.*, u.username, u.role
    FROM konseling_messages m
    JOIN users u ON m.pengirim_id = u.user_id
    WHERE m.session_id = $session_id
    ORDER BY m.message_id ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Chat Sesi #<?=$session_id?> - SI-EDU</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="brand">SI-EDU</div>
    <nav class="menu">
        <a href="index.php">Home</a>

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

<div class="chatbox">

    <!-- Header Sesi -->
    <div style="background: linear-gradient(135deg, #1c8d62 0%, #15754f 100%); color: white; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
        <h3 style="margin: 0 0 10px 0;">💬 Sesi Konseling #<?=$session_id?></h3>
        <p style="margin: 0; opacity: 0.9;">
            <strong>Topik:</strong> <?=htmlspecialchars($sesi['topik'])?> | 
            <strong>Status:</strong>
            <?php if($sesi['status'] == 'selesai'): ?>
                <span class="badge badge-success">Selesai</span>
            <?php elseif($sesi['status'] == 'berlangsung'): ?>
                <span class="badge badge-warning">Berlangsung</span>
            <?php else: ?>
                <span class="badge badge-info">Menunggu</span>
            <?php endif; ?>
        </p>

        <?php if($_SESSION['role'] == 'siswa'): ?>
        <p style="margin: 10px 0 0 0; font-size: 13px;">
            🔒 Kode Anonim Anda: <strong><?=htmlspecialchars($sesi['user_id'])?></strong>
        </p>
        <?php endif; ?>
    </div>

    <!-- Messages Area -->
    <div class="messages">
        <?php if(mysqli_num_rows($msgs) == 0): ?>
            <div style="text-align: center; padding: 40px; color: #999;">
                <p>Belum ada pesan. Mulai percakapan!</p>
            </div>
        <?php endif; ?>

        <?php while($m = mysqli_fetch_assoc($msgs)): ?>

            <?php
            // Tentukan nama pengirim
            if ($m['pengirim_id'] == $_SESSION['user_id']) {
                $namaPengirim = "Anda";
            } else {
                if ($m['role'] == "guru") {
                    $namaPengirim = "👨‍🏫 Konselor";
                } else {
                    $namaPengirim = "👤 Siswa";
                }
            }
            ?>

            <div class="msg">
                <div class="meta">
                    <?=$namaPengirim?> • <?=date('d M Y, H:i', strtotime($m['waktu_kirim']))?>
                </div>
                <div class="text"><?=nl2br(htmlspecialchars($m['pesan']))?></div>
            </div>

        <?php endwhile; ?>
    </div>

    <!-- Form Kirim Pesan -->
    <?php if($sesi['status'] != 'selesai'): ?>
    <form method="post" style="margin-top: 15px;">
        <textarea 
            name="pesan" 
            rows="4" 
            placeholder="Ketik pesan Anda di sini..." 
            required
            style="resize: vertical;"
        ></textarea>

        <div style="margin-top: 10px; display: flex; gap: 10px;">
            <button type="submit" class="btn-primary">📤 Kirim Pesan</button>
            <button type="button" onclick="location.reload()" class="btn-outline">🔄 Refresh</button>
        </div>
    </form>

    <?php else: ?>
    <div class="alert alert-success" style="margin-top: 15px;">
        ✅ Sesi konseling ini telah selesai. Terima kasih telah menggunakan layanan SI-EDU.
    </div>
    <?php endif; ?>

    <div style="text-align: center; margin-top: 20px;">
        <?php if ($_SESSION['role'] == "guru"): ?>
            <a href="dashboard_guru.php" class="btn-outline">← Kembali ke Dashboard</a>
        <?php else: ?>
            <a href="dashboard_siswa.php" class="btn-outline">← Kembali ke Dashboard</a>
        <?php endif; ?>
    </div>
</div>

<footer class="footer">
    <p>© <?=date("Y")?> Educare. Semua hak dilindungi.</p>
</footer>

<script>
// auto scroll ke pesan terbaru
const messagesDiv = document.querySelector('.messages');
messagesDiv.scrollTop = messagesDiv.scrollHeight;

// auto refresh 30 detik
setTimeout(() => location.reload(), 30000);
</script>

</body>
</html>
