<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


class AdminSiswa extends Controller {
    public function index()
    {
        $siswa = $this->model('SiswaModel')->getSiswaWithRelation();

        $data = [
            'judul' => 'Siswa',
            'siswa' => $siswa
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_siswa/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $Pengguna = $this->model('PenggunaModel')->getPenggunaByRole('2');
        $kelas = $this->model('KelasModel')->getAllKelas();
        $Pembayaran = $this->model('PembayaranModel')->getAllPembayaran();

        $data = [
            'judul' => 'Form Tambah petugas',
            'pengguna' => $Pengguna,
            'kelas' => $kelas,
            'pembayaran' => $Pembayaran
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_siswa/tambah', $data);
        $this->view('templates/footer');
    }

    public function add()
    {
        $tambah = $this->model('SiswaModel')->tambahSiswa($_POST);

        if ($tambah > 0) {
            Flasher::setFlash('Siswa Berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('Siswa Gagal', 'ditambahkan', 'danger');
        }
        
        redirect("/admin_siswa/index");
    }

    public function edit(int $id)
    {
        $Pengguna = $this->model('PenggunaModel')->getPenggunaByRole('2');
        $kelas = $this->model('KelasModel')->getAllKelas();
        $Pembayaran = $this->model('PembayaranModel')->getAllPembayaran();
        $Siswa = $this->model('SiswaModel')->getSiswaById($id);
        
        $data = [
            'judul' => 'Edit Siswa',
            'siswa' => $Siswa,
            'pengguna' => $Pengguna,
            'kelas' => $kelas,
            'pembayaran' => $Pembayaran
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_siswa/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        $update = $this->model('SiswaModel')->ubahSiswa($_POST);

        if ($update > 0) {
            Flasher::setFlash('Siswa Berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('Siswa Gagal', 'diubah', 'danger');
        }
        
        redirect("/admin_siswa/index");
    }

    public function delete(int $id)
    {
        $hapus = $this->model('SiswaModel')->hapusSiswa($id);
        
        if ($hapus > 0) {
            Flasher::setFlash('Siswa Berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('Siswa Gagal', 'dihapus', 'danger');
        }
        
        redirect("/admin_siswa/index");
    }
}
