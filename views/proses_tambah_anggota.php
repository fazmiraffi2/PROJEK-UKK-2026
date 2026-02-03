<?php
session_start();
include '../config/database.php';

// Cek apakah data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 
    $role     = 'siswa';

    // Validasi input kosong
    if (empty($username) || empty($password)) {
        echo "<script>alert('Semua data wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // Cek duplikasi username
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah terdaftar!'); window.location='admin_tambah_anggota.php';</script>";
    } else {
        // Eksekusi insert data
        $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Anggota berhasil ditambahkan!'); window.location='admin_kelola_anggota.php';</script>";
        } else {
            // Jika error database
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    // Jika diakses langsung tanpa POST, kembalikan ke form
    header("Location: admin_tambah_anggota.php");
    exit;
}
?>