CREATE DATABASE IF NOT EXISTS db_teman_alam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_teman_alam;

DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS user;

CREATE TABLE user (
    id_user INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(255) NOT NULL,
    no_hp VARCHAR(12) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    PRIMARY KEY (id_user)
) ENGINE=InnoDB;

CREATE TABLE produk (
    id_produk INT(11) NOT NULL AUTO_INCREMENT,
    kategori ENUM('Tas', 'Sepatu', 'Jaket', 'Tenda', 'Peralatan Masak') NOT NULL,
    nama VARCHAR(255) NOT NULL,
    harga INT(11) NOT NULL,
    deskripsi TEXT,
    foto VARCHAR(255) DEFAULT 'default.jpg',
    stok INT(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (id_produk)
) ENGINE=InnoDB;

CREATE TABLE pesanan (
    id_pesanan INT(11) NOT NULL AUTO_INCREMENT,
    id_user INT(11) NOT NULL,
    tgl_sewa DATE NOT NULL,
    tgl_kembali DATE NOT NULL,
    total_harga INT(11) NOT NULL DEFAULT 0,
    denda INT(11) NOT NULL DEFAULT 0,
    status ENUM('menunggu konfirmasi', 'dipinjam', 'terlambat', 'selesai') NOT NULL DEFAULT 'menunggu konfirmasi',
    PRIMARY KEY (id_pesanan),
    CONSTRAINT fk_pesanan_user FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE detail_pesanan (
    id_detail INT(11) NOT NULL AUTO_INCREMENT,
    id_pesanan INT(11) NOT NULL,
    id_produk INT(11) NOT NULL,
    jumlah INT(11) NOT NULL,
    total INT(11) NOT NULL,
    PRIMARY KEY (id_detail),
    CONSTRAINT fk_detail_pesanan FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_detail_produk FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------- DATA DUMMY ----------
INSERT INTO user (username, password, email, nama_lengkap, no_hp, role) VALUES
('admin', '123456', 'admin@temanalam.com', 'Admin Teman Alam', '081234567890', 'admin'),
('ikhlas', '123456', 'ikhlas@gmail.com', 'Ikhlasul Amal', '085712345678', 'user'),
('nadia', '123456', 'nadia@gmail.com', 'Nadia Putri', '089611223344', 'user'),
('rafi', '123456', 'rafi@gmail.com', 'Rafi Pratama', '082199887766', 'user');

INSERT INTO produk (kategori, nama, harga, deskripsi, foto, stok) VALUES
('Tas', 'Tas Carrier Eiger 60L', 125000, 'Tas carrier kapasitas 60 liter dengan backsystem nyaman dan include rain cover.', 'carrier_eiger.jpg', 7),
('Tas', 'Daypack Consina 25L', 45000, 'Daypack ringan cocok untuk tek-tok atau summit attack.', 'daypack_consina.jpg', 12),
('Sepatu', 'Sepatu Gunung Eiger Pollock', 75000, 'Sepatu trekking waterproof dengan sol Vibram anti slip ukuran 40-43.', 'sepatu_eiger.jpg', 5),
('Sepatu', 'Sepatu Hiking Salomon X Ultra', 90000, 'Sepatu hiking ringan dengan cengkeraman kuat di jalur berbatu.', 'sepatu_salomon.jpg', 4),
('Jaket', 'Jaket Gunung The North Face Summit', 65000, 'Jaket windproof dan waterproof lapisan polar hangat untuk suhu ekstrem.', 'jaket_tnf.jpg', 8),
('Jaket', 'Jaket Gorpcore Antarestar', 50000, 'Jaket outdoor ringan tahan hujan intensitas sedang.', 'jaket_antarestar.jpg', 10),
('Tenda', 'Tenda Dome Kapasitas 4 Orang', 85000, 'Tenda double layer tahan badai lengkap dengan pasak dan frame alloy.', 'tenda_4p.jpg', 6),
('Peralatan Masak', 'Nesting & Kompor Portable', 35000, 'Satu set alat masak outdoor (nesting TNI/camping) plus kompor kotak.', 'nesting_kompor.jpg', 15);

INSERT INTO pesanan (id_user, tgl_sewa, tgl_kembali, total_harga, denda, status) VALUES
(2, '2026-12-04', '2026-12-07', 125000, 0, 'menunggu konfirmasi'),
(3, '2026-12-01', '2026-12-04', 160000, 0, 'dipinjam'),
(4, '2026-11-25', '2026-11-28', 110000, 20000, 'terlambat'),
(2, '2026-11-10', '2026-11-12', 85000, 0, 'selesai');

INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, total) VALUES
(1, 1, 1, 125000),
(2, 3, 1, 75000),
(2, 7, 1, 85000),
(3, 2, 1, 45000),
(3, 5, 1, 65000),
(4, 7, 1, 85000);
