<?php
session_start();
include '../config/database.php';

if (isset($_GET['id']) && isset($_GET['buku_id'])) {
    $id_transaksi = mysqli_real_escape_string($conn, $_GET['id']);
    $buku_id      = mysqli_real_escape_string($conn, $_GET['buku_id']);
    $denda        = isset($_GET['denda']) ? (int)$_GET['denda'] : 0;

    // Update status ke 'selesai'
    $query_transaksi = "UPDATE transaksi SET status = 'selesai', denda = $denda WHERE id = '$id_transaksi'";

    if (mysqli_query($conn, $query_transaksi)) {
        // Tambah stok buku (+1) karena buku sudah dikembalikan
        mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id = '$buku_id'");

        echo "<script>
                alert('Konfirmasi Berhasil! Buku telah diterima.');
                window.location='admin_pengembalian.php'; 
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>