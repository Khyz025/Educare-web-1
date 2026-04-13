<?php

// membuat token anonim untuk konseling
function generateAnonToken() {
    $prefix = "A";
    $random = rand(10000, 99999);
    return $prefix . "-" . $random;
}

// menambah log aktivitas
function addLog($conn, $user_id, $aktivitas) {
    $stmt = mysqli_prepare($conn, 
        "INSERT INTO log_aktivitas (user_id, aktivitas, timestamp) VALUES (?, ?, NOW())"
    );
    mysqli_stmt_bind_param($stmt, "is", $user_id, $aktivitas);
    mysqli_stmt_execute($stmt);
}