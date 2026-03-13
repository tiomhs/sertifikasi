<?php 

namespace App\Models;

use App\Core\Database;


class PenggunaModel {
    protected $db ;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getPenggunaByUsername($username){
        $query = "SELECT * FROM pengguna WHERE username=:username";
        $this->db->query($query);
        $this->db->bind('username', $username);
        return $this->db->singleSet();
    }

    public function login($data){
        $user = $this->getPenggunaByUsername($data['username']);
        if ($user && password_verify($data['password'], $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getAllPengguna(){
        $query = "SELECT * FROM pengguna";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function tambahPengguna($data){
        $query = "INSERT INTO pengguna VALUES(null, :username, :password, :role)";
        $this->db->query($query);
        $this->db->bind('username', $data['username']);
        
        // Hashing password menggunakan Bcrypt
        $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $this->db->bind('password', $password_hash);
        
        $this->db->bind('role', $data['role']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getPenggunaById($id){
        $query = "SELECT * FROM pengguna WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->singleSet();
    }

    public function getPenggunaByRole($role){
        $query = "SELECT * FROM pengguna WHERE role=:role";
        $this->db->query($query);
        $this->db->bind('role', $role);
        return $this->db->resultSet();
    }

    public function ubahPengguna($data){
        $query = "UPDATE pengguna SET username=:username, password=:password, role=:role WHERE id=:id";
        $this->db->query($query);
        $this->db->bind('username', $data['username']);
        
        // Hashing password menggunakan Bcrypt
        $password_hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $this->db->bind('password', $password_hash);
        
        $this->db->bind('role', $data['role']);
        $this->db->bind('id', $data['id']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusPengguna($id){
        $query = "CALL DeleteDataPengguna(:id)";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
