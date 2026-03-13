<?php 

namespace App\Core;


use PDO;
use Exception;

/**
 * Kelas Database
 * Menangani koneksi ke database menggunakan PDO.
 * Mengimplementasikan Singleton Pattern dan DatabaseInterface.
 * 
 * @package App\Core
 */
class Database implements DatabaseInterface {
    protected $host = DB_HOST;
    protected $user = DB_USER;
    protected $pass = DB_PASS;
    protected $dbname = DB_NAME;
    
    protected $dbh;
    protected $stmt;
    
    // Singleton instance
    private static $instance = null;

    // Make constructor private to prevent instantiation
    private function __construct()
    {
        $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname;

        $option = [
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ];

        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $option);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    // Method to get the instance (Singleton Pattern)
    /**
     * Mendapatkan instance Singleton dari kelas Database.
     * 
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Prevent cloning and unserialization
    private function __clone() {}
    public function __wakeup() {}

    /**
     * Menyiapkan query SQL.
     * 
     * @param string $query Query SQL
     * @return void
     */
    public function query(string $query): void
    {
        $this->stmt = $this->dbh->prepare($query);
    }

    public function bind(string $param, $value, ?int $type = null): void
    {
        if (is_null($type)) {
            switch (true) {
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
                    break;
            }
        }

        $this->stmt->bindValue($param, $value, $type);
    }

    public function execute(): bool
    {
        return $this->stmt->execute();
    }

    public function resultSet(): array
    {
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function singleSet(): mixed
    {
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function rowCount(): int
    {
        return $this->stmt->rowCount();
    }
}
