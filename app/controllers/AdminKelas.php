<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


class AdminKelas extends Controller {

    public function index()
    {
        $kelas = $this->model('KelasModel')->getAllKelas();

        $data = [
            'judul' => 'Manajemen Kelas',
            'kelas' => $kelas
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_kelas/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data = [
            'judul' => 'Form Tambah Kelas'
        ];
        
        $this->view('templates/header', $data);
        $this->view('admin/admin_kelas/tambah', $data);
        $this->view('templates/footer');
    }

    public function add()
    {
        $tambah = $this->model('KelasModel')->tambahKelas($_POST);
        
        if ($tambah > 0) {
            Flasher::setFlash('Kelas Berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('Kelas Gagal', 'ditambahkan', 'danger');
        }
        
        redirect("/admin_kelas/index");
    }

    public function edit(int $id)
    {
        $edit = $this->model('KelasModel')->editKelas($id);

        $data = [
            'judul' => 'Form Edit Kelas',
            'kelas' => $edit
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_kelas/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        $update = $this->model('KelasModel')->updateKelas($_POST);
        
        if ($update > 0) {
            Flasher::setFlash('Kelas Berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('Kelas gagal', 'diubah', 'danger');
        }
        
        redirect("/admin_kelas/index");
    }

    public function delete(int $id)
    {
        $delete = $this->model('KelasModel')->deleteKelas($id);
        
        if ($delete) {
            Flasher::setFlash('Kelas Berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('Kelas Gagal', 'dihapus', 'danger');
        }
        
        redirect("/admin_kelas/index");
    }
}
