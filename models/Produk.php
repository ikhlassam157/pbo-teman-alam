<?php
require_once __DIR__ . '/../config/koneksi.php';

class Produk extends Database {
    // Encapsulation: lokasi folder upload khusus produk
    private $uploadDir;

    public function __construct() {
        parent::__construct();

        $this->uploadDir = __DIR__ . '/../assets/img/produk/';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }

    public function getKategoriList() {
        return ['Tas', 'Sepatu', 'Jaket', 'Tenda', 'Peralatan Masak'];
    }
    public function getStatus() {
        return [0, 1];
    }

    // Ambil semua produk dengan filter kategori & pencarian
    public function getAllProduk($kategori = 'Semua', $keyword = '') {
        $sql = "SELECT * FROM produk WHERE 1=1";

        if (!empty($kategori) && $kategori !== 'Semua') {
            $kategoriSafe = $this->conn->real_escape_string($kategori);
            $sql .= " AND kategori = '$kategoriSafe'";
        }

        if (!empty($keyword)) {
            $keywordSafe = $this->conn->real_escape_string($keyword);
            $sql .= " AND (nama LIKE '%$keywordSafe%' OR deskripsi LIKE '%$keywordSafe%' OR kategori LIKE '%$keywordSafe%')";
        }

        $sql .= " ORDER BY id_produk DESC";

        $result = $this->conn->query($sql);
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    // READ SINGLE: Ambil 1 produk berdasarkan ID
    public function getProdukById($id) {
        $id = (int) $id;
        $sql = "SELECT * FROM produk WHERE id_produk = $id";
        $result = $this->conn->query($sql);
        return ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
    }

    // upload foto produk
    private function uploadFoto($file) {
        if (!isset($file) || $file['error'] === 4) {
            return ['status' => true, 'filename' => 'default.jpg'];
        }

        if ($file['error'] !== 0) {
            return ['status' => false, 'pesan' => 'Terjadi kesalahan saat mengunggah file gambar.'];
        }

        $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensiFile  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ekstensiFile, $ekstensiValid)) {
            return ['status' => false, 'pesan' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.'];
        }

        if ($file['size'] > 3 * 1024 * 1024) {
            return ['status' => false, 'pesan' => 'Ukuran foto maksimal 3MB.'];
        }

        $namaFileBaru = uniqid('produk_') . '.' . $ekstensiFile;
        $tujuanUpload = $this->uploadDir . $namaFileBaru;

        if (move_uploaded_file($file['tmp_name'], $tujuanUpload)) {
            return ['status' => true, 'filename' => $namaFileBaru];
        }

        return ['status' => false, 'pesan' => 'Gagal memindahkan file foto ke folder server.'];
    }

    // Tambah produk baru
    public function tambahProduk($data, $file) {
        $nama      = $this->conn->real_escape_string(trim($data['nama']));
        $kategori  = $this->conn->real_escape_string(trim($data['kategori']));
        $harga     = (int) $data['harga'];
        $status      = (int) $data['status'];
        $deskripsi = $this->conn->real_escape_string(trim($data['deskripsi']));

        $upload = $this->uploadFoto($file['foto'] ?? null);
        if (!$upload['status']) {
            return ['status' => false, 'pesan' => $upload['pesan']];
        }
        $foto = $this->conn->real_escape_string($upload['filename']);

        $sql = "INSERT INTO produk (kategori, nama, harga, deskripsi, foto, status)
                VALUES ('$kategori', '$nama', $harga, '$deskripsi', '$foto', $status)";

        if ($this->conn->query($sql)) {
            return ['status' => true, 'pesan' => 'Produk berhasil ditambahkan!'];
        }
        return ['status' => false, 'pesan' => 'Gagal menambah produk: ' . $this->conn->error];
    }

    // Edit data produk (dan ganti foto jika admin upload foto baru)
    public function editProduk($data, $file) {
        $id        = (int) $data['id_produk'];
        $nama      = $this->conn->real_escape_string(trim($data['nama']));
        $kategori  = $this->conn->real_escape_string(trim($data['kategori']));
        $harga     = (int) $data['harga'];
        $status      = (int) $data['status'];
        $deskripsi = $this->conn->real_escape_string(trim($data['deskripsi']));

        $produkLama = $this->getProdukById($id);
        if (!$produkLama) {
            return ['status' => false, 'pesan' => 'Data produk tidak ditemukan.'];
        }

        $foto = $produkLama['foto'];

        if (isset($file['foto']) && $file['foto']['error'] !== 4) {
            $upload = $this->uploadFoto($file['foto']);
            if (!$upload['status']) {
                return ['status' => false, 'pesan' => $upload['pesan']];
            }

            if (!empty($foto) && $foto !== 'default.jpg' && is_file($this->uploadDir . $foto)) {
                unlink($this->uploadDir . $foto);
            }
            $foto = $upload['filename'];
        }

        $fotoSafe = $this->conn->real_escape_string($foto);

        $sql = "UPDATE produk SET
                    kategori = '$kategori',
                    nama = '$nama',
                    harga = $harga,
                    deskripsi = '$deskripsi',
                    foto = '$fotoSafe',
                    status = $status
                WHERE id_produk = $id";

        if ($this->conn->query($sql)) {
            return ['status' => true, 'pesan' => 'Data produk berhasil diperbarui!'];
        }
        return ['status' => false, 'pesan' => 'Gagal mengubah produk: ' . $this->conn->error];
    }

    // Hapus produk sama poto juga
    public function hapusProduk($id) {
        $id = (int) $id;
        $produk = $this->getProdukById($id);

        if (!$produk) {
            return ['status' => false, 'pesan' => 'Produk tidak ditemukan.'];
        }

        $sql = "DELETE FROM produk WHERE id_produk = $id";
        if ($this->conn->query($sql)) {
            if (!empty($produk['foto']) && $produk['foto'] !== 'default.jpg' && is_file($this->uploadDir . $produk['foto'])) {
                unlink($this->uploadDir . $produk['foto']);
            }
            return ['status' => true, 'pesan' => 'Produk berhasil dihapus!'];
        }
        return ['status' => false, 'pesan' => 'Gagal menghapus produk: ' . $this->conn->error];
    }
}
?>
