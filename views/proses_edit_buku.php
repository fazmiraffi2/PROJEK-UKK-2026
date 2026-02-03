<?php
session_start();
// Pastikan path ke database benar
include '../config/database.php';

// 1. Proteksi Admin yang lebih ketat
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// 2. Cek apakah pengiriman data menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Menangkap dan membersihkan data input
    $id        = mysqli_real_escape_string($conn, $_POST['id']);
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $stok      = (int)$_POST['stok']; // Memastikan stok diproses sebagai angka

    // Validasi input agar tidak ada yang kosong
    if (empty($id) || empty($judul) || empty($pengarang)) {
        echo "<script>
                alert('Peringatan: Data tidak boleh kosong!');
                window.history.back();
              </script>";
        exit;
    }

    // 3. Query Update menggunakan kolom yang konsisten (pengarang)
    $query = "UPDATE buku SET 
              judul     = '$judul', 
              pengarang = '$pengarang', 
              stok      = '$stok' 
              WHERE id  = '$id'";

    if (mysqli_query($conn, $query)) {
        // Berhasil: arahkan kembali ke halaman manajemen buku
        echo "<script>
                alert('Berhasil! Data buku telah diperbarui.');
                window.location='admin_tambah_buku.php';
              </script>";
    } else {
        // Gagal: tampilkan error database
        echo "<script>
                alert('Gagal memperbarui data: " . mysqli_error($conn) . "');
                window.location='admin_tambah_buku.php';
              </script>";
    }
} else {
    // Jika file ini diakses langsung tanpa POST, tendang balik ke form
    header("Location: admin_tambah_buku.php");
    exit;
}
?>