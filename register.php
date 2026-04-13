<?php
require "koneksi.php";
require "function.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    // Validasi role (mencegah manipulasi HTML)
    if (!in_array($role, ['siswa', 'guru'])) {
        echo "<script>alert('Role tidak valid!'); window.location='register.php';</script>";
        exit();
    }

    // Validasi username sudah dipakai
    $cek = $conn->prepare("SELECT user_id FROM users WHERE username=? LIMIT 1");
    $cek->bind_param("s", $username);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.location='register.php';</script>";
        exit();
    }

    // Validasi email sudah dipakai
    $cek2 = $conn->prepare("SELECT user_id FROM users WHERE email=? LIMIT 1");
    $cek2->bind_param("s", $email);
    $cek2->execute();
    $cek2->store_result();

    if ($cek2->num_rows > 0) {
        echo "<script>alert('Email sudah digunakan!'); window.location='register.php';</script>";
        exit();
    }

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert data user baru
    $stmt = $conn->prepare("INSERT INTO users (nama, username, email, password, role) 
                            VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("sssss", $nama, $username, $email, $hashed, $role);
    $stmt->execute();

    echo "<script>alert('Akun berhasil dibuat! Silakan login.'); window.location='login.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Register • EduCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <form action="" method="POST" class="login-box">
        <h2>Buat Akun EduCare</h2>

        <input type="text" name="nama" placeholder="Nama Lengkap" required><br>
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>

        <!-- Role Select -->
        <select name="role" required class="role-select">
            <option value="">Pilih Role</option>
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
        </select><br>

        <button type="submit" class="btn-big">Daftar</button>

        <p class="register-link">
            Sudah punya akun? <a href="login.php">Login</a>
        </p>
    </form>
</div>

</body>
</html>
