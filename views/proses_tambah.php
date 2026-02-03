<?php
include '../models/Buku.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $stok = $_POST['stok'];

    if (tambahBuku($judul, $pengarang, $stok)) {
        header("Location: admin_buku.php?status=success");
    } else {
        echo "Gagal menambah data.";
    }
}
?>