<?php
require "auth.php";
require "koneksi.php";

if (!isset($_GET['id'])) {
    echo "Materi tidak ditemukan.";
    exit();
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'] ?? 0;

/* ========== Ambil data materi ========== */
$q = mysqli_query($conn, "SELECT * FROM materi_literasi WHERE materi_id = $id LIMIT 1");
$m = mysqli_fetch_assoc($q);
if (!$m) {
    echo "Materi tidak ditemukan.";
    exit();
}

/* ========== Proses hapus komentar (GET) ========== */
if (isset($_GET['hapus'])) {
    $nilai_id = (int)$_GET['hapus'];
    // pastikan hanya pemilik yang bisa menghapus
    mysqli_query($conn, "DELETE FROM penilaian_materi WHERE nilai_id = $nilai_id AND user_id = $user_id");
    header("Location: materi_detail.php?id=$id&rating=deleted");
    exit();
}

/* ========== Proses update komentar (POST edit) ========== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_komen'])) {
    $nilai_id = (int)$_POST['nilai_id'];
    $rating   = (int)$_POST['rating'];
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    mysqli_query($conn, "
        UPDATE penilaian_materi
        SET rating = $rating, feedback = '$feedback'
        WHERE nilai_id = $nilai_id AND user_id = $user_id
    ");

    header("Location: materi_detail.php?id=$id&rating=success_update");
    exit();
}

/* ========== Proses tambah penilaian baru (POST) ========== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_penilaian'])) {
    $rating = (int)$_POST['rating'];
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    // Cek apakah user sudah pernah menilai materi ini
    $cek = mysqli_query($conn, "SELECT * FROM penilaian_materi WHERE user_id = $user_id AND materi_id = $id LIMIT 1");
    if (mysqli_num_rows($cek) > 0) {
        // Update jika sudah ada
        mysqli_query($conn, "
            UPDATE penilaian_materi
            SET rating = $rating, feedback = '$feedback'
            WHERE user_id = $user_id AND materi_id = $id
        ");
        header("Location: materi_detail.php?id=$id&rating=success_update");
        exit();
    } else {
        // Insert baru
        mysqli_query($conn, "
            INSERT INTO penilaian_materi (user_id, materi_id, rating, feedback)
            VALUES ($user_id, $id, $rating, '$feedback')
        ");
        header("Location: materi_detail.php?id=$id&rating=success_new");
        exit();
    }
}

/* ========== Jika edit mode (GET edit) ambil data komentar untuk form edit ========== */
$edit_mode = false;
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $q_edit = mysqli_query($conn, "SELECT * FROM penilaian_materi WHERE nilai_id = $edit_id AND user_id = $user_id LIMIT 1");
    if ($q_edit && mysqli_num_rows($q_edit) > 0) {
        $edit_data = mysqli_fetch_assoc($q_edit);
        $edit_mode = true;
    } else {
        // jika tidak berhak edit, redirect agar tidak muncul form
        header("Location: materi_detail.php?id=$id");
        exit();
    }
}

/* ========== Ambil daftar komentar untuk ditampilkan ========== */
$sql = "
    SELECT n.*, u.username
    FROM penilaian_materi n
    JOIN users u ON n.user_id = u.user_id
    WHERE n.materi_id = $id
    ORDER BY n.nilai_id DESC
";
$q_komen = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($m['judul']) ?> - SI-EDU</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="brand">SI-EDU</div>
    <nav class="menu">
        <a href="index.php">Home</a>
        <a href="materi.php">Materi</a>
        <a href="list_guru.php">Konselor</a>
        <?php if ($_SESSION['role'] == "admin"): ?>
            <a href="dashboard_admin.php">Dashboard</a>
        <?php elseif ($_SESSION['role'] == "guru"): ?>
            <a href="dashboard_guru.php">Dashboard</a>
        <?php else: ?>
            <a href="dashboard_siswa.php">Profil</a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-red">Logout</a>
    </nav>
</header>

<div class="container">

    <?php if (isset($_GET['rating'])): ?>
        <?php if ($_GET['rating'] == 'success_new'): ?>
            <div class="alert alert-success">⭐ Terima kasih! Penilaian terkirim.</div>
        <?php elseif ($_GET['rating'] == 'success_update'): ?>
            <div class="alert alert-success">✏️ Penilaian berhasil diperbarui.</div>
        <?php elseif ($_GET['rating'] == 'deleted'): ?>
            <div class="alert alert-success">🗑️ Penilaian berhasil dihapus.</div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Materi -->
    <div class="card">
        <h2 style="color:#1c8d62;"><?= htmlspecialchars($m['judul']) ?></h2>
        <small>📂 <?= htmlspecialchars($m['kategori']) ?> | 📅 <?= date('d M Y', strtotime($m['tanggal_upload'])) ?></small>
        <hr>
        <div style="line-height:1.8; color:#333;">
            <?= nl2br(htmlspecialchars($m['konten'])) ?>
        </div>
    </div>

    <!-- Form tambah penilaian (hanya siswa dan jika tidak sedang edit) -->
    <?php if ($_SESSION['role'] === 'siswa' && !$edit_mode): ?>
    <div class="card" style="margin-top:20px;">
        <h4 style="color:#1c8d62;">⭐ Berikan Penilaian</h4>
        <form method="post">
            <input type="hidden" name="materi_id" value="<?= $id ?>">
            <label>Rating:</label>
            <select name="rating" required>
                <option value="5">⭐⭐⭐⭐⭐ Sangat Baik</option>
                <option value="4">⭐⭐⭐⭐ Baik</option>
                <option value="3">⭐⭐⭐ Cukup</option>
                <option value="2">⭐⭐ Kurang</option>
                <option value="1">⭐ Buruk</option>
            </select>

            <label style="margin-top:10px;">Komentar (feedback):</label>
            <textarea name="feedback" rows="4"></textarea>

            <div style="margin-top:10px;">
                <button class="btn-primary" type="submit" name="kirim_penilaian">Kirim Penilaian</button>
                <a href="materi.php" class="btn-outline" style="margin-left:10px;">Kembali</a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- Form edit komentar (jika edit_mode) -->
    <?php if ($edit_mode && $edit_data): ?>
    <div class="card" style="margin-top:20px; background:#e8f6ef;">
        <h4 style="color:#1c8d62;">✏️ Edit Komentar Anda</h4>
        <form method="post">
            <input type="hidden" name="edit_komen" value="1">
            <input type="hidden" name="nilai_id" value="<?= (int)$edit_data['nilai_id'] ?>">

            <label>Rating:</label>
            <select name="rating" required>
                <option value="5" <?= $edit_data['rating']==5? 'selected':'' ?>>⭐⭐⭐⭐⭐</option>
                <option value="4" <?= $edit_data['rating']==4? 'selected':'' ?>>⭐⭐⭐⭐</option>
                <option value="3" <?= $edit_data['rating']==3? 'selected':'' ?>>⭐⭐⭐</option>
                <option value="2" <?= $edit_data['rating']==2? 'selected':'' ?>>⭐⭐</option>
                <option value="1" <?= $edit_data['rating']==1? 'selected':'' ?>>⭐</option>
            </select>

            <label style="margin-top:10px;">Komentar (feedback):</label>
            <textarea name="feedback" rows="4"><?= htmlspecialchars($edit_data['feedback']) ?></textarea>

            <div style="margin-top:10px;">
                <button class="btn-primary" type="submit">Simpan Perubahan</button>
                <a href="materi_detail.php?id=<?= $id ?>" class="btn-outline" style="margin-left:10px;">Batal</a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <!-- Daftar komentar -->
    <div class="card" style="margin-top:20px;">
        <h4>💬 Komentar Pengguna</h4>

        <?php if (!$q_komen || mysqli_num_rows($q_komen) == 0): ?>
            <p>Belum ada komentar.</p>
        <?php else: ?>
            <?php while ($km = mysqli_fetch_assoc($q_komen)): ?>
                <div style="border-bottom:1px solid #eee; padding:12px 0;">
                    <strong><?= htmlspecialchars($km['username']) ?></strong>
                    <span style="color:#ffa500; margin-left:8px;"><?= str_repeat('⭐', (int)$km['rating']) ?></span>

                    <div style="margin-top:8px; color:#333;">
                        <?= nl2br(htmlspecialchars($km['feedback'])) ?>
                    </div>

                    <?php if ((int)$km['user_id'] === (int)$user_id): ?>
                        <div style="margin-top:8px;">
                            <a href="materi_detail.php?id=<?= $id ?>&edit=<?= $km['nilai_id'] ?>" class="btn-outline" style="font-size:12px;">Edit</a>
                            <a href="materi_detail.php?id=<?= $id ?>&hapus=<?= $km['nilai_id'] ?>"
                               onclick="return confirm('Hapus komentar ini?')"
                               class="btn-outline" style="font-size:12px; margin-left:8px;">Hapus</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

</div>

<footer class="footer" style="margin-top:30px;">
    <p>© <?= date("Y") ?> Educare. Semua hak dilindungi.</p>
</footer>

</body>
</html>
