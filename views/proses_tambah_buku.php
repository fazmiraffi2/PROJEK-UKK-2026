<?php
session_start();
include '../config/database.php';

// Gunakan REQUEST_METHOD agar lebih pasti mendeteksi pengiriman form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil data dan bersihkan dari karakter berbahaya
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    // DISESUAIKAN: Menggunakan 'pengarang' sesuai name pada input form sebelumnya
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']); 
    $stok      = (int)$_POST['stok']; // Pastikan stok berupa angka

    // Validasi sederhana agar data tidak kosong
    if (empty($judul) || empty($pengarang)) {
        echo "<script>alert('Judul dan Pengarang tidak boleh kosong!'); window.history.back();</script>";
        exit;
    }

    // Query INSERT dengan kolom 'pengarang'
    $query = "INSERT INTO buku (judul, pengarang, stok) VALUES ('$judul', '$pengarang', '$stok')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Buku Berhasil Ditambahkan!'); window.location='admin_tambah_buku.php';</script>";
    } else {
        // Menampilkan pesan error jika query gagal untuk memudahkan tracking
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
} else {
    // Jika mencoba akses file ini secara langsung tanpa melalui form
    header("Location: admin_tambah_buku.php");
    exit;
}
?>