<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


class AdminTransaksi extends Controller {
    public function index()
    {
        $siswa = $this->model('SiswaModel')->getSiswaWithRelation();

        $data = [
            'judul' => 'Manajemen Transaksi',
            'siswa' => $siswa
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_transaksi/index', $data);
        $this->view('templates/footer');
    }

    public function history(int $id)
    {
        $siswa = $this->model('SiswaModel')->getSiswaWithRelationId($id);
        $history = $this->model('TransaksiModel')->getTransaksiById($id);

        $data = [
            'judul' => 'History Pembayaran',
            'history' => $history,
            'siswa' => $id
        ];

        $this->view('templates/header', $data);
        $this->view('admin/admin_transaksi/history', $data);
        $this->view('templates/footer');
    }

    public function add(int $id)
    {
        $siswa = $this->model('SiswaModel')->getSiswaWithRelationId($id);
        $history = $this->model('TransaksiModel')->getTransaksiById($id);
        $bulan = ['6', '7', '8', '9', '10', '11', '12', '1', '2', '3', '4', '5'];

        $bulan_dibayar = [];
        foreach ($history as $h) {
            array_push($bulan_dibayar, $h['bulan_dibayar']);
        }

        $data = [
            'judul' => 'Bayar SPP',
            'history' => $history,
            'bulan_dibayar' => $bulan_dibayar,
            'bulan' => $bulan,
            'siswa' => $siswa
        ];
        
        $this->view('templates/header', $data);
        $this->view('admin/admin_transaksi/bayar', $data);
        $this->view('templates/footer');
    }

    public function bayar()
    {
        $tambah = $this->model('TransaksiModel')->tambahTransaksi($_POST);
        
        if ($tambah > 0) {
            Flasher::setFlash('Pembayaran SPP Berhasil', 'diproses', 'success');
        } else {
            Flasher::setFlash('Pembayaran SPP Gagal', 'diproses', 'danger');
        }
        
        redirect('/admin_transaksi/index');
    }

    public function cetakLaporan()
    {
        $siswa = $this->model('SiswaModel')->getSiswaWithRelation();
        $bulan = ['6', '7', '8', '9', '10', '11', '12', '1', '2', '3', '4', '5'];

        $transaksi = [];
        foreach ($siswa as $s) {
            $transaksi[$s['id']] = [];
            $x = $this->model('TransaksiModel')->getTransaksiById($s['id']);
            foreach ($x as $h) {
                array_push($transaksi[$s['id']], $h['bulan_dibayar']);
            }
        }

        $data = [
            'judul' => 'Cetak Laporan',
            'bulan' => $bulan,
            'transaksi' => $transaksi,
            'siswa' => $siswa
        ];

        $this->view('admin/admin_transaksi/cetakLaporan', $data);
    }
}
