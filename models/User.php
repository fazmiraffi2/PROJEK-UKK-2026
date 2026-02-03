<?php
// models/User.php

class User extends Model {
    public function getAllSiswa() {
        $query = "SELECT * FROM users WHERE role='siswa' ORDER BY id DESC";
        return mysqli_query($this->db, $query);
    }

    public function cekUsername($username) {
        $username = mysqli_real_escape_string($this->db, $username);
        $query = "SELECT * FROM users WHERE username = '$username'";
        return mysqli_query($this->db, $query);
    }
}