<?php 

namespace App\Core;


class Controller {
    public function view(string $view, array $data = []): void
    {
        require_once "../app/Views/" . $view . ".php";
    }

    public function model(string $model): object
    {
        require_once "../app/Models/" . $model . ".php";
        $modelClass = "\\App\\Models\\" . $model;
        return new $modelClass;
    }

    /**
     * Implementasi Konsep Overloading di PHP
     * Menggunakan Magic Method __call jika controller memanggil method
     * yang tidak tersedia/tidak terdefinisi.
     */
    public function __call(string $name, array $arguments)
    {
        die("Error (Overloading): Method '$name' tidak ditemukan pada Controller ini.");
    }
}
