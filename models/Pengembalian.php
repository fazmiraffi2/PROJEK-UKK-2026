<?php
require_once '../core/Model.php';

class Pengembalian extends Model {
    // Mengambil daftar pengembalian yang menunggu konfirmasi admin
    public function getPending() {
        $sql = "SELECT t.*, b.judul, u.username FROM transaksi t 
                JOIN buku b ON t.buku_id = b.id 
                JOIN users u ON t.user_id = u.id 
                WHERE t.status = 'proses_kembali'";
        return mysqli_query($this->db, $sql);
    }

    // Proses konfirmasi final pengembalian
    public function konfirmasi($id_transaksi, $denda) {
        return mysqli_query($this->db, "UPDATE transaksi SET status = 'kembali', denda = '$denda' WHERE id = '$id_transaksi'");
    }
}