<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


class Admin extends Controller{
    public function index(){

        $data = [
            'judul' => 'Admin'
        ];
        $this->view('templates/header',$data);
        $this->view('admin/index');
        $this->view('templates/footer');
    }
}
