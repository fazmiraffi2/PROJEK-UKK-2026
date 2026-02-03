<?php
session_start();
include '../config/database.php';

// 1. Proteksi: Pastikan hanya siswa yang login yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_transaksi = mysqli_real_escape_string($conn, $_GET['id']);
    $user_id = $_SESSION['user_id'];

    // 2. Tambahkan kondisi 'user_id' agar siswa tidak bisa memproses buku orang lain
    // Juga pastikan statusnya masih 'pinjam' sebelum diubah ke 'kembali'
    $query = "UPDATE transaksi SET status = 'kembali' 
              WHERE id = '$id_transaksi' AND user_id = '$user_id' AND status = 'pinjam'";

    if (mysqli_query($conn, $query) && mysqli_affected_rows($conn) > 0) {
        // Jika berhasil dan ada baris yang berubah
        echo "<script>
                alert('Permintaan pengembalian dikirim! Silakan serahkan buku ke petugas perpustakaan.');
                window.location='siswa_riwayat.php';
              </script>";
    } else {
        // Jika gagal atau mencoba memproses transaksi yang bukan miliknya
        echo "<script>
                alert('Gagal memproses pengembalian. Transaksi tidak ditemukan atau sudah diproses.');
                window.location='siswa_riwayat.php';
              </script>";
    }
} else {
    header("Location: siswa_riwayat.php");
    exit;
}
?>