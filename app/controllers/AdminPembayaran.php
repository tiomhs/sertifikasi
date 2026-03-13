<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


class AdminPembayaran extends Controller {
    public function index()
    {
        $pembayaran = $this->model('PembayaranModel')->getAllPembayaran();

        $data = [
            'judul' => 'Pembayaran',
            'pembayaran' => $pembayaran
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_pembayaran/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data = [
            'judul' => 'Form Tambah Pembayaran'
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_pembayaran/tambah');
        $this->view('templates/footer');
    }

    public function add()
    {
        $tambah = $this->model('PembayaranModel')->tambahPembayaran($_POST);

        if ($tambah > 0) {
            Flasher::setFlash('Pembayaran Berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('Pembayaran Gagal', 'ditambahkan', 'danger');
        }
        
        redirect("/admin_pembayaran/index");
    }

    public function edit(int $id)
    {
        $Pembayaran = $this->model('PembayaranModel')->getPembayaranById($id);
        
        $data = [
            'judul' => 'Edit Pembayaran',
            'pembayaran' => $Pembayaran
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_pembayaran/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        $update = $this->model('PembayaranModel')->ubahPembayaran($_POST);

        if ($update > 0) {
            Flasher::setFlash('Pembayaran Berhasil', 'diubah', 'success');
        } else {
            Flasher::setFlash('Pembayaran Gagal', 'diubah', 'danger');
        }
        
        redirect("/admin_pembayaran/index");
    }

    public function delete(int $id)
    {
        $hapus = $this->model('PembayaranModel')->hapusPembayaran($id);
        
        if ($hapus > 0) {
            Flasher::setFlash('Pembayaran Berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('Pembayaran Gagal', 'dihapus', 'danger');
        }
        
        redirect("/admin_pembayaran/index");
    }
}
