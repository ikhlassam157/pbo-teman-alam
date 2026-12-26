<?php
require_once "Koneksi.php";
class Produk extends Koneksi{

    public function getKategoriList() {
        return ['Tas', 'Sepatu', 'Jaket', 'Tenda', 'Peralatan Masak'];
    }

    public function getStatus() {
        return [0, 1];
    }

    public function getAll($sort ='asc', $keyword = '', $kategori = '') {
        $sql = "SELECT * FROM produk WHERE status=1";

        if (!empty($kategori)) {
            $kategoriSafe = $this->conn->real_escape_string($kategori);
            $sql .= " AND (kategori LIKE '%$kategoriSafe%')";
            }
            
        if (!empty($keyword)) {
            $keywordSafe = $this->conn->real_escape_string($keyword);
            $sql .= " AND (nama LIKE '%$keywordSafe%')";
            }

        if ($sort === 'desc') {
            $sql .= " ORDER BY id_produk DESC";
        } else {
            $sql .= " ORDER BY id_produk ASC";
        }

        $result = $this->conn->query($sql);
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

}
class Pesanan extends Koneksi{
    public function getAllPesanan($user, $keyword = '', $status = '', $sort = 'asc') {
        $sql = "SELECT *, pesanan.status as status_pesanan FROM detail_pesanan
                INNER JOIN pesanan on detail_pesanan.id_pesanan = pesanan.id_pesanan
                INNER JOIN produk on pesanan.id_produk = produk.id_produk
                INNER JOIN user on pesanan.id_user = user.id_user
                WHERE pesanan.id_user=$user AND 1=1";

        if (!empty($keyword)) {
            $keywordSafe = $this->conn->real_escape_string($keyword);
            $sql .= " AND (produk.nama LIKE '%$keywordSafe%')";
            }
    
        if (!empty($status)) {
            $statusSafe = $this->conn->real_escape_string($status);
            $sql .= " AND pesanan.status = '$statusSafe'";
        }

        if ($sort === 'desc') {
            $sql .= " ORDER BY produk.nama DESC";
        } else {
            $sql .= " ORDER BY produk.nama ASC";
        }

        $result = $this->conn->query($sql);
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getTotalPesanan($user){
        $result = $this->conn->query("SELECT COUNT(status) as total FROM pesanan WHERE id_user=$user");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
    public function getPesananAktif($user){
        $result = $this->conn->query("SELECT COUNT(status) as total FROM pesanan WHERE (status='menunggu konfirmasi' OR status='dipinjam') AND id_user=$user");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
    public function getPesananSelesai($user){
        $result = $this->conn->query("SELECT COUNT(status) as total FROM pesanan WHERE (status='selesai' OR status='terlambat') AND id_user=$user");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
}
class Profile extends Koneksi{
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