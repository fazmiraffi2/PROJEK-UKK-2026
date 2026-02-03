<?php
include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    // Menggunakan password_hash agar aman (Standard Proyek)
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'siswa';

    $sql = "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', '$role')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Pendaftaran Berhasil!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>