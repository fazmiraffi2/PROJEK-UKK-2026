<?php
session_start();
include '../config/database.php';

// 1. Proteksi Halaman: Pastikan hanya siswa yang bisa meminjam
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_buku = mysqli_real_escape_string($conn, $_GET['id']);
    $user_id = $_SESSION['user_id'];
    $tgl_pinjam = date('Y-m-d');
    $tgl_kembali = date('Y-m-d', strtotime('+7 days')); // Pinjam 7 hari

    // 2. VALIDASI: Cek apakah siswa sudah meminjam judul ini (Gunakan 'buku_id' sesuai database)
    $cek_judul = mysqli_query($conn, "SELECT * FROM transaksi WHERE user_id = '$user_id' AND buku_id = '$id_buku' AND status = 'pinjam'");
    
    if (mysqli_num_rows($cek_judul) > 0) {
        echo "<script>alert('Gagal! Anda sudah meminjam buku ini. Silakan pilih judul lain.'); window.location='siswa_pinjam.php';</script>";
        exit;
    }

    // 3. Cek Stok Buku
    $ambil_stok = mysqli_query($conn, "SELECT stok FROM buku WHERE id = '$id_buku'");
    $data_buku = mysqli_fetch_assoc($ambil_stok);

    if ($data_buku['stok'] > 0) {
        // 4. Proses Simpan Transaksi (Sesuaikan kolom: buku_id dan tanggal_pinjam)
        $query_pinjam = "INSERT INTO transaksi (user_id, buku_id, tanggal_pinjam, tgl_kembali, status, denda) 
                         VALUES ('$user_id', '$id_buku', '$tgl_pinjam', '$tgl_kembali', 'pinjam', 0)";
        
        if (mysqli_query($conn, $query_pinjam)) {
            // 5. Update Stok Buku: Kurangi 1
            mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id = '$id_buku'");
            
            echo "<script>alert('Berhasil meminjam buku! Batas kembali: " . date('d-m-Y', strtotime($tgl_kembali)) . "'); window.location='siswa_pinjam.php';</script>";
        } else {
            // Menampilkan error spesifik jika insert gagal
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Maaf, stok buku ini sedang habis!'); window.location='siswa_pinjam.php';</script>";
    }
} else {
    header("Location: siswa_pinjam.php");
}
?>