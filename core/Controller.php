<?php
// core/Controller.php
class Controller {
    public function view($view, $data = []) {
        // Ekstrak data agar bisa langsung dipanggil sebagai variabel di HTML
        extract($data);
        
        // Daftar folder yang akan dicari otomatis
        $folders = ['', 'admin/', 'siswa/'];
        $file_found = false;

        foreach ($folders as $folder) {
            $path = '../views/' . $folder . $view . '.php';
            if (file_exists($path)) {
                require_once $path;
                $file_found = true;
                break;
            }
        }

        if (!$file_found) {
            die("Halaman <b>$view</b> tidak ditemukan di folder views, admin, maupun siswa!");
        }
    }
}