<?php 

namespace App\Models;

use App\Core\Database;


class KelasModel {
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAllKelas(): array
    {
        $query = "SELECT * FROM kelas";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function tambahKelas(array $data): int
    {
        $query = "INSERT INTO kelas VALUES(null, :nama, :kompetensi_keahlian)";
        $this->db->query($query);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('kompetensi_keahlian', $data['kompetensi_keahlian']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function editKelas(int $id)
    {
        $query = "SELECT * FROM kelas WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->singleSet();
    }

    public function updateKelas(array $data): int
    {
        $query = "UPDATE kelas SET nama=:nama, kompetensi_keahlian=:kompetensi_keahlian WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('nama', $data['nama']);
        $this->db->bind('kompetensi_keahlian', $data['kompetensi_keahlian']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteKelas(int $id): int
    {
        $query = "CALL DeleteDataKelas(:id)";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
