<?php
session_start();
include 'config/database.php';

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user) {
        // Cek apakah password cocok (baik versi hash maupun versi teks biasa '123')
        if (password_verify($password, $user['password']) || $password == $user['password']) {
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];

            if ($user['role'] == 'admin') {
                header("Location: views/admin_dashboard.php");
            } else {
                header("Location: views/home.php");
            }
        } else {
            echo "<script>alert('Password Salah!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak terdaftar!'); window.location='index.php';</script>";
    }
}
?>