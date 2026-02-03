<?php
session_start();
include '../config/database.php';

if (isset($_GET['id'])) {
    $id_transaksi = $_GET['id'];
    
    // Ubah status menjadi proses_kembali agar admin tahu siswa sudah lapor
    $query = "UPDATE transaksi SET status = 'proses_kembali' WHERE id = '$id_transaksi'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Laporan berhasil! Silakan serahkan buku ke Admin.'); window.location='siswa_riwayat.php';</script>";
    } else {
        echo "<script>alert('Gagal melapor.'); window.location='siswa_riwayat.php';</script>";
    }
}
?>