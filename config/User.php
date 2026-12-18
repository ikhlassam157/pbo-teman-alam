<?php
require_once "Koneksi.php";

class Produk {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM produk");
    }

}
class User{
    private $conn;

    public function getProfil($id_user) {
        return $this->conn->query("SELECT * FROM user WHERE id_user=$id_user");
    }
}
?>