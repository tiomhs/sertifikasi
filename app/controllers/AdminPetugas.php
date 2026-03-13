<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


class AdminPetugas extends Controller {
    public function index()
    {
        $petugas = $this->model('PetugasModel')->getAllPetugas();

        $data = [
            'judul' => 'Petugas',
            'petugas' => $petugas
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_petugas/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $Pengguna = $this->model('PenggunaModel')->getAllPengguna();
        
        $data = [
            'judul' => 'Form Tambah Petugas',
            'pengguna' => $Pengguna
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_petugas/tambah', $data);
        $this->view('templates/footer');
    }

    public function add()
    {
        $tambah = $this->model('PetugasModel')->tambahpetugas($_POST);

        if ($tambah > 0) {
            Flasher::setFlash('Petugas Berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('Petugas Gagal', 'ditambahkan', 'danger');
        }
        
        redirect("/admin_petugas/index");
    }

    public function edit(int $id)
    {
        $petugas = $this->model('PetugasModel')->getPetugasById($id);
        $Pengguna = $this->model('PenggunaModel')->getAllPengguna();
        
        $data = [
            'judul' => 'Edit Petugas',
            'petugas' => $petugas,
            'pengguna' => $Pengguna
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_petugas/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        $update = $this->model('PetugasModel')->ubahPetugas($_POST);

        if ($update > 0) {
            Flasher::setFlash('Petugas Berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('Petugas Gagal', 'diubah', 'danger');
        }
        
        redirect("/admin_petugas/index");
    }

    public function delete(int $id)
    {
        $hapus = $this->model('PetugasModel')->hapuspetugas($id);
        
        if ($hapus > 0) {
            Flasher::setFlash('Petugas Berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('Petugas Gagal', 'dihapus', 'danger');
        }
        
        redirect("/admin_petugas/index");
    }
}
