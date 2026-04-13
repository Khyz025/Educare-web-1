<?php
// file: nav_small.php
?>
<div style="background:#fff;padding:12px;border-bottom:1px solid #eee;">
    <a href="index.php">Home</a> |
    <?php if(isset($_SESSION['role'])): ?>
        <?php if($_SESSION['role']=='admin'): ?>
            <a href="dashboard_admin.php">Dashboard Admin</a> |
        <?php elseif($_SESSION['role']=='guru'): ?>
            <a href="dashboard_guru.php">Dashboard Guru</a> |
        <?php else: ?>
            <a href="dashboard_siswa.php">Dashboard Siswa</a> |
        <?php endif; ?>
        <a href="materi.php">Materi</a> |
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="index.php#login">Login</a>
    <?php endif; ?>
</div>
