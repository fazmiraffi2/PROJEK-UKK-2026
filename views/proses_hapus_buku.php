<?php
session_start();
include '../config/database.php';

// Cek apakah ada ID yang dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query hapus
    $query = "DELETE FROM buku WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Buku berhasil dihapus!'); window.location='admin_data_buku.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus!'); window.location='admin_data_buku.php';</script>";
    }
} else {
    header("Location: admin_data_buku.php");
}
?>