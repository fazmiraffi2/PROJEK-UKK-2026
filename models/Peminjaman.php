<?php
require_once '../core/Model.php';

class Peminjaman extends Model {
    // Mengambil semua riwayat untuk siswa tertentu
    public function getRiwayatSiswa($user_id) {
        $sql = "SELECT t.*, b.judul FROM transaksi t 
                JOIN buku b ON t.buku_id = b.id 
                WHERE t.user_id = '$user_id' 
                ORDER BY t.id DESC";
        return mysqli_query($this->db, $sql);
    }

    // Fungsi pusat untuk menghitung denda (Rp 1.000 / hari)
    public function hitungDenda($tgl_kembali, $status_sekarang) {
        if ($status_sekarang !== 'pinjam') return 0;

        $tgl_target = new DateTime($tgl_kembali);
        $hari_ini = new DateTime(date('Y-m-d'));

        if ($hari_ini > $tgl_target) {
            $diff = $hari_ini->diff($tgl_target);
            return $diff->days * 1000;
        }
        return 0;
    }
}