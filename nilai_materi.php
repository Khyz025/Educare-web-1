<?php
require "auth.php";
require "koneksi.php";
require "function.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: materi.php");
    exit();
}

$materi_id = (int)$_POST['materi_id'];
$rating = (int)$_POST['rating'];
$feedback = isset($_POST['feedback']) ? mysqli_real_escape_string($conn, $_POST['feedback']) : '';
$user_id = $_SESSION['user_id'];

// cek sudah pernah memberi rating?
$cek = mysqli_query($conn, "SELECT * FROM penilaian_materi WHERE user_id = $user_id AND materi_id = $materi_id");
if (mysqli_num_rows($cek) > 0) {
    // update
    mysqli_query($conn, "UPDATE penilaian_materi SET rating=$rating, feedback='$feedback' WHERE user_id=$user_id AND materi_id=$materi_id");
} else {
    mysqli_query($conn, "INSERT INTO penilaian_materi (user_id, materi_id, rating, feedback) VALUES ($user_id, $materi_id, $rating, '$feedback')");
}

addLog($conn, $user_id, "Memberi rating materi $materi_id");
header("Location: materi_detail.php?id=$materi_id");
exit();