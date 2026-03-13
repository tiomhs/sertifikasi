<?php 

namespace App\Core;


class App {

    private $controller = 'Home';
    private $method = 'index';
    private $params = [];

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
