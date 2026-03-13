<?php 

namespace App\Models;

use App\Core\Database;


class PembayaranModel {
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAllPembayaran(): array
    {
        $query = "SELECT * FROM pembayaran";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getPembayaranById(int $id)
    {
        $query = "SELECT * FROM pembayaran WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->singleSet();
    }

    public function tambahPembayaran(array $data): int
    {
        $query = "INSERT INTO pembayaran VALUES(null, :tahun_ajaran, :nominal)";
        $this->db->query($query);
        $this->db->bind('tahun_ajaran', $data['tahun_ajaran']);
        $this->db->bind('nominal', $data['nominal']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahPembayaran(array $data): int
    {
        $query = "UPDATE pembayaran SET tahun_ajaran=:tahun_ajaran, nominal=:nominal WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('tahun_ajaran', $data['tahun_ajaran']);
        $this->db->bind('nominal', $data['nominal']);
        $this->db->bind('id', $data['id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusPembayaran(int $id): int
    {
        $query = "CALL DeleteDataPembayaran(:id)";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
