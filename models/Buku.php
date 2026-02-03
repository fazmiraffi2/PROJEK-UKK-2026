<?php
require_once '../core/Model.php';

class Buku extends Model {
    // Mengambil semua buku yang tersedia
    public function getAll() {
        return mysqli_query($this->db, "SELECT * FROM buku ORDER BY judul ASC");
    }

    // Mencari buku berdasarkan keyword
    public function search($keyword) {
        $keyword = mysqli_real_escape_string($this->db, $keyword);
        return mysqli_query($this->db, "SELECT * FROM buku WHERE judul LIKE '%$keyword%' OR penulis LIKE '%$keyword%'");
    }

    // Mengurangi stok saat dipinjam
    public function kurangiStok($id) {
        return mysqli_query($this->db, "UPDATE buku SET stok = stok - 1 WHERE id = '$id'");
    }

    // Menambah stok saat dikembalikan
    public function tambahStok($id) {
        return mysqli_query($this->db, "UPDATE buku SET stok = stok + 1 WHERE id = '$id'");
    }
}