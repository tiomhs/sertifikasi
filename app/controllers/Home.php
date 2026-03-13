<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


class Home extends Controller{
    public function index(){
        $transaksi = $this->model('TransaksiModel')->getTransaksiById($_SESSION['id_siswa']);
        $siswa = $this->model('SiswaModel')->getSiswaById($_SESSION['id_siswa']);

        $data = [
            'judul' => 'Home',
            'siswa' => $siswa,
            'transaksi' => $transaksi
        ];
        $this->view('templates/header', $data);
        $this->view('Home/index',$data);
        $this->view('templates/footer');
    }
}
