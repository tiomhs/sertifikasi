<?php 

namespace App\Core;


/**
 * Kelas App
 * Kelas utama yang menangani routing pada framework MVC ini.
 * Memproses URL dan memanggil controller serta method yang sesuai.
 * 
 * @package App\Core
 */
class App {

    private $controller = 'Home';
    private $method = 'index';
    private $params = [];

    /**
     * Konstruktor App
     * Menginisialisasi routing berdasarkan URL yang diterima.
     */
    public function __construct()
    {
        $url = $this->parseURL();
        
        // controller
        if ($url == NULL) {
            $url = [$this->controller];
        }

        // Convert snake_case (admin_kelas) from URL to PascalCase (AdminKelas)
        $controllerName = str_replace(' ', '', ucwords(str_replace('_', ' ', $url[0])));

        if (file_exists('../app/Controllers/' . $controllerName . '.php')) {
            $this->controller = $controllerName;
            unset($url[0]);
        }
        
        require_once "../app/Controllers/" . $this->controller . ".php";
        $controllerClass = "\\App\\Controllers\\" . $this->controller;
        $this->controller = new $controllerClass;

        // method
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // params
        if (!empty($url)) {
            $this->params = array_values($url);
        }

        // jalankan semua
        call_user_func_array([$this->controller, $this->method], $this->params);

    }

    /**
     * Memproses URL dari $_GET['url']
     * Membersihkan dan memecah URL menjadi array.
     * 
     * @return array|null Array yang berisi komponen URL atau null jika tidak ada
     */
    public function parseURL()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
    }
}
