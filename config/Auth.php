<?php
require_once 'Koneksi.php';

class Auth {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    public function login($username, $password) {
        $queryCheck = $this->conn->query("SELECT * FROM user WHERE username = '$username' AND password = '$password'");

        if ($queryCheck->num_rows > 0) {
            $user = $queryCheck->fetch_assoc();
            $_SESSION['user'] = $user;

            return $user['role'];   
        }

        return false;
    }
    public function register($username, $password, $email, $nama_lengkap, $no_hp){
        $queryCheck = $this->conn->query("SELECT * FROM user WHERE username = '$username'");

        if($queryCheck->num_rows>0){
            return "exists";
        } else {
            $query = $this->conn->query("INSERT INTO user (username, password, email, nama_lengkap, no_hp)
                                        VALUES ('$username', '$password', '$email', '$nama_lengkap', '$no_hp')");

            if($query){
              return 'success';
            }

        return 'failed';
        }

    }
}
?>