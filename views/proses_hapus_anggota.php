<?php
session_start();
include '../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

if (isset($_GET['id'])) {
    // Escaping data untuk keamanan
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. CEK STATUS PINJAMAN (Logika diperketat)
    // Kita cek apakah ada transaksi yang statusnya BUKAN 'Selesai' atau BUKAN 'kembali'
    // Sesuaikan kata 'Selesai' di bawah ini dengan isi kolom status di database Anda
    $query_cek = "SELECT * FROM transaksi WHERE user_id = '$id' AND status NOT IN ('Selesai', 'kembali')";
    $cek_pinjaman = mysqli_query($conn, $query_cek);
    
    if (mysqli_num_rows($cek_pinjaman) > 0) {
        // Jika ditemukan transaksi yang belum tuntas
        echo "<script>
                alert('Gagal menghapus! Siswa masih memiliki buku yang belum dikembalikan (tanggungan aktif).');
                window.location='admin_kelola_anggota.php';
              </script>";
    } else {
        // 2. PROSES PEMBERSIHAN DATA
        // Mulai transaksi database agar penghapusan sinkron
        mysqli_begin_transaction($conn);

        try {
            // Hapus riwayat transaksi terlebih dahulu (karena Foreign Key)
            mysqli_query($conn, "DELETE FROM transaksi WHERE user_id = '$id'");
            
            // Hapus data utama siswa
            $delete = mysqli_query($conn, "DELETE FROM users WHERE id = '$id' AND role = 'siswa'");

            if ($delete && mysqli_affected_rows($conn) > 0) {
                mysqli_commit($conn);
                echo "<script>
                        alert('Berhasil! Data anggota dan seluruh riwayatnya telah dihapus dari sistem.');
                        window.location='admin_kelola_anggota.php';
                      </script>";
            } else {
                throw new Exception("Data tidak ditemukan");
            }

        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo "<script>
                    alert('Gagal! Terjadi kesalahan teknis atau data sudah tidak ada.');
                    window.location='admin_kelola_anggota.php';
                  </script>";
        }
    }
} else {
    header("Location: admin_kelola_anggota.php");
}
?>