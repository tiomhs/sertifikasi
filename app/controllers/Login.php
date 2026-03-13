<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


class Login extends Controller {

    public function index()
    {
        $data = [
            'judul' => 'Login'
        ];
        
        $this->view('login/index', $data);
    }

    public function do_login()
    {
        $login = $this->model("PenggunaModel")->login($_POST);
        
        if ($login) {
            $siswa = $this->model("SiswaModel")->getIdSiswaBySession($login['id']);
            $petugas = $this->model("PetugasModel")->getIdPetugasBySession($login['id']);
            
            switch ($login['role']) {
                case 0:
                    $_SESSION['login'] = true;
                    $_SESSION['role'] = 0;
                    $_SESSION['id_pengguna'] = $login['id'];
                    $_SESSION['id_petugas'] = $petugas['id'];
                    redirect("/admin/index");
                    break;
                case 1:
                    $_SESSION['login'] = true;
                    $_SESSION['role'] = 1;
                    $_SESSION['id_pengguna'] = $login['id'];
                    $_SESSION['id_petugas'] = $petugas['id'];
                    redirect("/admin/index");
                    break;
                default:
                    $_SESSION['login'] = true;
                    $_SESSION['role'] = 2;
                    $_SESSION['id_pengguna'] = $login['id'];
                    $_SESSION['id_siswa'] = $siswa['id'];
                    redirect("/home/index");
                    break;
            }
        } else {
            Flasher::setFlash('Username Atau Password', 'Salah', 'danger');
            redirect("/login");
        }
    }
}
