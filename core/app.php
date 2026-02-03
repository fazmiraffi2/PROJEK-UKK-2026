<?php
// core/App.php
class App {
    protected $controller = 'Dashboard'; // Controller default
    protected $method = 'index';         // Method default

    public function __construct() {
        $url = $this->parseURL();

        // Cek apakah file controller ada
        if (isset($url[0]) && file_exists('../controllers/' . $url[0] . '.php')) {
            $this->controller = $url[0];
            unset($url[0]);
        }

        require_once '../controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // Cek apakah ada method yang dipanggil
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // Jalankan controller & method, serta kirimkan data (params) jika ada
        call_user_func_array([$this->controller, $this->method], array_values($url));
    }

    public function parseURL() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
    }
}