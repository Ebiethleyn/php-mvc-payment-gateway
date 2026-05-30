<?php

class App
{
    // Menentukan default Controller, Method, dan Parameter jika URL kosong
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseURL();

        // 1. Setup CONTROLLER
        // Cek apakah ada file controller yang sesuai dengan ketikan URL indeks ke-0
        if (isset($url[0]) && file_exists('../app/controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]); // Hapus dari array agar sisa array menjadi parameter
        }

        // Panggil file controller-nya dan instansiasi (bikin objek baru)
        require_once '../app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;


        // 2. Setup METHOD
        // Cek apakah ada method yang diminta pada URL indeks ke-1
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]); // Hapus dari array
            }
        }


        // 3. Setup PARAMETER
        // Jika ada sisa elemen di array URL, berarti itu adalah parameter
        if (!empty($url)) {
            $this->params = array_values($url);
        }

        // 4. JALANKAN CONTROLLER & METHOD
        // Eksekusi controller & method serta kirimkan parameter jika ada
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    // Fungsi rapi untuk membersihkan dan memecah URL menjadi array
    public function parseURL()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/'); // Hilangkan tanda '/' di akhir URL jika ada
            $url = filter_var($url, FILTER_SANITIZE_URL); // Bersihkan URL dari karakter aneh
            return explode('/', $url); // Pecah URL berdasarkan tanda '/' menjadi array
        }
        return [];
    }
}
