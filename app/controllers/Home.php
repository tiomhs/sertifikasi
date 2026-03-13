<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


class Home extends Controller{
    public function index(){
        // Proteksi jika session belum ada (mencegah crash saat login gagal atau unauthorized access)
        if (!isset($_SESSION['login']) || !isset($_SESSION['id_siswa'])) {
            header("Location: " . BASEURL . "/login");
            exit;
        }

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
