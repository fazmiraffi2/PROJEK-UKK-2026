<?php
// core/Model.php
class Model {
    protected $db;

    public function __construct() {
        global $conn; // Mengambil variabel koneksi dari config/database.php
        $this->db = $conn;
    }
}