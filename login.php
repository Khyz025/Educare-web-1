<?php
session_start();
require "koneksi.php";
require "function.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Cek username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika user ada
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $hashed = $user['password'];

        $valid = false;

        // 1) Jika password sudah di-hash (bcrypt)
        if (password_verify($password, $hashed)) {
            $valid = true;
        }

        // 2) Jika password lama masih plaintext → perbolehkan sekali → lalu auto hash
        elseif ($password === $hashed) {
            $valid = true;

            // Hash password lama
            $newHash = password_hash($password, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE users SET password=? WHERE user_id=?");
            $update->bind_param("si", $newHash, $user['user_id']);
            $update->execute();
        }

        if ($valid) {
            // Login sukses
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            addLog($conn, $user['user_id'], "Login ke sistem");

            if ($user['role'] == "admin") {
                header("Location: dashboard_admin.php");
            } elseif ($user['role'] == "guru") {
                header("Location: dashboard_guru.php");
            } else {
                header("Location: dashboard_siswa.php");
            }
            exit();
        }
    }

    echo "<script>alert('Login gagal! Username atau password salah.'); window.location='login.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login • EduCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <form action="" method="POST" class="login-box">
        <h2>Login EduCare</h2>

        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>

        <button type="submit" class="btn-big">Masuk</button>
        <p class="register-link">
    Belum memiliki akun? <a href="register.php">Buat Akun</a>
</p>

    </form>
</div>

</body>
</html>
