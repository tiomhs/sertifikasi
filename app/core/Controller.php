<?php 

namespace App\Core;


/**
 * Kelas Controller Utama
 * Menyediakan method dasar untuk memanggil view dan model.
 * 
 * @package App\Core
 */
class Controller {
    /**
     * Memanggil view dan mengirimkan data.
     * 
     * @param string $view Nama file view
     * @param array $data Data untuk view
     * @return void
     */
    public function view(string $view, array $data = []): void
    {
        require_once "../app/Views/" . $view . ".php";
    }

    /**
     * Memanggil model dan menginisialisasinya.
     * 
     * @param string $model Nama class model
     * @return object Instance model
     */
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
