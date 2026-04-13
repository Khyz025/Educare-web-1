<?php
session_start();
require "koneksi.php";
require "function.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: mulai_konseling.php");
    exit();
}

// Ambil data
$user_id = $_SESSION['user_id']; // siswa
$guru_id = (int)$_POST['guru_id'];
$topik = mysqli_real_escape_string($conn, $_POST['topik']);
$deskripsi = isset($_POST['deskripsi']) ? mysqli_real_escape_string($conn, $_POST['deskripsi']) : '';

// Validasi
if (empty($guru_id) || empty($topik)) {
    echo "<script>alert('Data tidak lengkap!'); window.history.back();</script>";
    exit();
}

// Tambahkan sesi
$sql = "INSERT INTO konseling_sessions 
        (user_id, guru_id, topik, status, tanggal_mulai)
        VALUES 
        ('$user_id', '$guru_id', '$topik', 'menunggu', NOW())";

if (mysqli_query($conn, $sql)) {
    $session_id = mysqli_insert_id($conn);
    
    // Jika ada deskripsi, kirim sebagai pesan pertama
    if (!empty($deskripsi)) {
        mysqli_query($conn, "INSERT INTO konseling_messages (session_id, pengirim_id, pesan, waktu_kirim) 
                    VALUES ($session_id, $user_id, '$deskripsi', NOW())");
    }
    
    // Log aktivitas
    addLog($conn, $user_id, "Membuat sesi konseling #$session_id");
    
    // Redirect ke chat
    header("Location: chat.php?session_id=$session_id");
} else {
    echo "<script>alert('Gagal membuat sesi!'); window.history.back();</script>";
}
exit();