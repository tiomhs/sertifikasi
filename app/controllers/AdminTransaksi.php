<?php 

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flasher;


/**
 * Kelas AdminTransaksi
 * Menangani logika bisnis transaksi pembayaran SPP.
 * 
 * @package App\Controllers
 */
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
    /**
     * Meng-generate struk pembayaran dalam format PDF.
     * Menggunakan library eksternal FPDF.
     * 
     * @param int $id ID Siswa
     * @return void
     */
    public function cetak(int $id)
    {

        // 1. Definisikan lokasi folder font FPDF SECARA ABSOLUT
        // Sesuaikan ini dengan letak folder 'font' yang ada di dalam folder fpdf Anda
        define('FPDF_FONTPATH', dirname(__DIR__) . '/Vendor/fpdf/font/');

        // 2. Load library FPDF
        require_once '../app/Vendor/fpdf/fpdf.php';
        
        $siswa = $this->model('SiswaModel')->getSiswaWithRelationId($id);
        $history = $this->model('TransaksiModel')->getTransaksiById($id);

        $pdf = new \FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        
        // Header
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(190, 10, 'BUKTI PEMBAYARAN SPP', 0, 1, 'C');
        $pdf->Ln(5);
        
        // Data Siswa
        $pdf->SetFont('Arial', '', 12);
        if ($siswa) {
            $pdf->Cell(40, 10, 'Nama Siswa', 0, 0);
            $pdf->Cell(150, 10, ': ' . $siswa['nama'], 0, 1);
            $pdf->Cell(40, 10, 'NISN', 0, 0);
            $pdf->Cell(150, 10, ': ' . $siswa['nisn'], 0, 1);
            $pdf->Cell(40, 10, 'Kelas', 0, 0);
            $pdf->Cell(150, 10, ': ' . $siswa['nama_kelas'], 0, 1);
        }
        $pdf->Ln(10);
        
        // Table Header
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(15, 10, 'No', 1, 0, 'C');
        $pdf->Cell(40, 10, 'Bulan', 1, 0, 'C');
        $pdf->Cell(30, 10, 'Tahun', 1, 0, 'C');
        $pdf->Cell(50, 10, 'Tanggal', 1, 0, 'C');
        $pdf->Cell(50, 10, 'Nominal (Rp)', 1, 1, 'C');
        
        // Table Data
        $pdf->SetFont('Arial', '', 12);
        if (empty($history)) {
            $pdf->Cell(185, 10, 'Belum ada data pembayaran.', 1, 1, 'C');
        } else {
            $no = 1;
            $total = 0;
            foreach ($history as $h) {
                // Penggunaan Array secara eksplisit untuk mapping nama bulan
                $listBulan = [
                    '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
                    '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
                    '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                ];
                
                $blnStr = isset($listBulan[$h['bulan_dibayar']]) ? $listBulan[$h['bulan_dibayar']] : $h['bulan_dibayar'];
                
                $pdf->Cell(15, 10, $no++, 1, 0, 'C');
                $pdf->Cell(40, 10, $blnStr, 1, 0, 'C');
                $pdf->Cell(30, 10, $h['tahun_dibayar'], 1, 0, 'C');
                $pdf->Cell(50, 10, date('d-m-Y', strtotime($h['tanggal_bayar'])), 1, 0, 'C');
                $pdf->Cell(50, 10, number_format($h['nominal'], 0, ',', '.'), 1, 1, 'R');
                $total += $h['nominal'];
            }
            // Row Total
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(135, 10, 'TOTAL DIBAYARKAN', 1, 0, 'C');
            $pdf->Cell(50, 10, 'Rp ' . number_format($total, 0, ',', '.'), 1, 1, 'R');
        }

        // Tampilkan/Download PDF
        $pdf->Output('I', 'Struk_SPP_' . ($siswa['nisn'] ?? 'Siswa') . '.pdf');
    }

    /**
     * Mengekspor data riwayat pembayaran siswa ke dalam file CSV.
     * Fasilitas untuk menyimpan data ke dalam media penyimpan (File).
     * 
     * @param int $id ID Siswa
     * @return void
     */
    public function exportCsv(int $id)
    {
        $siswa = $this->model('SiswaModel')->getSiswaWithRelationId($id);
        $history = $this->model('TransaksiModel')->getTransaksiById($id);

        $filename = "Export_SPP_" . ($siswa['nisn'] ?? 'Siswa') . "_" . date('Ymd') . ".csv";
        
        // Memasukkan header untuk download file
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Menulis header kolom ke CSV
        fputcsv($output, ['No', 'Nama Siswa', 'NISN', 'Bulan', 'Tahun', 'Tanggal Bayar', 'Nominal']);

        if (!empty($history)) {
            $no = 1;
            foreach ($history as $h) {
                fputcsv($output, [
                    $no++,
                    $siswa['nama'],
                    $siswa['nisn'],
                    $h['bulan_dibayar'],
                    $h['tahun_dibayar'],
                    $h['tanggal_bayar'],
                    $h['nominal']
                ]);
            }
        }

        fclose($output);
        exit;
    }
}
