<?php
include '../config/database.php';
$id = $_GET['id'];

$sql = "DELETE FROM users WHERE id = '$id' AND role = 'siswa'";
if (mysqli_query($conn, $sql)) {
    header("Location: admin_anggota.php?msg=deleted");
} else {
    echo "Gagal menghapus anggota.";
}
?>