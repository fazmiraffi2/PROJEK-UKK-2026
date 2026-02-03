<?php
session_start();
include '../config/database.php';

// Cek transaksi terbaru (status pinjam) yang terjadi hari ini
$sql = "SELECT id, user_id FROM transaksi 
        WHERE status = 'pinjam' 
        AND tanggal_pinjam = CURDATE()
        ORDER BY id DESC LIMIT 1";

$query = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($query);

// Mengirimkan data dalam format JSON
header('Content-Type: application/json');
if ($data) {
    echo json_encode($data);
} else {
    echo json_encode(null);
}