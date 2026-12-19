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
class Profile{
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function updateProfile($nama, $telp, $alamat, $username, $email, $password, $id_user) {
        $queryUpdate = $this->conn->query("UPDATE user SET nama_lengkap='$nama', no_hp='$telp', alamat='$alamat', 
                                    username='$username', email='$email', password='$password' 
                                    WHERE id_user='$id_user'");
        if ($queryUpdate) {
            return "success";
        } 

        return 'failed';
    }
}
?>