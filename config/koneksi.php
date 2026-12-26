<?php
class Database {
    // Config Databse Enkapsulasi
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "db_teman_alam";

    protected $conn; // inheritance

    public function __construct() { // constructor untuk membuat koneksi ke database
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    public function getConnection() { //getter untuk mendapatkan koneksi database
        return $this->conn;
    }
}

class Koneksi{
    protected $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }
}
?>