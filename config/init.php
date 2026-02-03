<?php
// config/init.php

// Panggil konfigurasi database
require_once 'database.php';

// Panggil file utama core (Otak)
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Model.php';

// (Opsional) Jika kamu sudah punya file di folder models, panggil di sini
// require_once __DIR__ . '/../models/Buku.php';