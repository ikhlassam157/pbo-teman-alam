-- db sekarang dah bisa langsung import, tadi eror bekas kam uubah las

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
    alamat TEXT NOT NULL,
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
    status tinyint(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id_produk)
) ENGINE=InnoDB;

CREATE TABLE pesanan (
    id_pesanan INT(11) NOT NULL AUTO_INCREMENT,
    id_user INT(11) NOT NULL,
    id_produk INT(11) NOT NULL,
    status ENUM('menunggu konfirmasi', 'dipinjam', 'terlambat', 'selesai') NOT NULL DEFAULT 'menunggu konfirmasi',
    PRIMARY KEY (id_pesanan),
    CONSTRAINT fk_pesanan_user FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_pesanan_produk FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE detail_pesanan (
    id_detail INT(11) NOT NULL AUTO_INCREMENT,
    id_pesanan INT(11) NOT NULL,
    tgl_sewa DATE NOT NULL,
    tgl_kembali DATE NOT NULL,
    tgl_dikembalikan DATE NOT NULL,
    denda INT(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (id_detail),
    CONSTRAINT fk_detail_pesanan FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

--------- Data dummy ---------- 
INSERT INTO user (username, password, email, nama_lengkap, no_hp, alamat ,role) VALUES
('admin', 'admin123', '', 'Admin Teman Alam', '', '', 'admin'),
('ikhlas', 'ikhlas123', 'ikhlas@gmail.com', 'Kel', '085712345678', 'pbg', 'user'),
('alif', 'alif123','alif@gmail.com', 'Santos', '089611223344', 'tsk', 'user'),
('farhans', 'farhans123', 'farhans@gmail.com', 'Hans', '082199887766', 'pwt', 'user');

INSERT INTO produk (kategori, nama, harga, deskripsi, foto, status) VALUES
('Tas', 'Tas Carrier Eiger 60L', 125000, 'Tas carrier kapasitas 60 liter dengan backsystem nyaman dan include rain cover.', 'carrier_eiger.jpg', 1),
('Tas', 'Daypack Consina 25L', 45000, 'Daypack ringan cocok untuk tek-tok atau summit attack.', 'daypack_consina.jpg', 1),
('Sepatu', 'Sepatu Gunung Eiger Pollock', 75000, 'Sepatu trekking waterproof dengan sol Vibram anti slip ukuran 40-43.', 'sepatu_eiger.jpg', 1),
('Sepatu', 'Sepatu Hiking Salomon X Ultra', 90000, 'Sepatu hiking ringan dengan cengkeraman kuat di jalur berbatu.', 'sepatu_salomon.jpg', 1),
('Jaket', 'Jaket Gunung The North Face Summit', 65000, 'Jaket windproof dan waterproof lapisan polar hangat untuk suhu ekstrem.', 'jaket_tnf.jpg', 1),
('Jaket', 'Jaket Gorpcore Antarestar', 50000, 'Jaket outdoor ringan tahan hujan intensitas sedang.', 'jaket_antarestar.jpg', 1),
('Tenda', 'Tenda Dome Kapasitas 4 Orang', 85000, 'Tenda double layer tahan badai lengkap dengan pasak dan frame alloy.', 'tenda_4p.jpg', 1),
('Peralatan Masak', 'Nesting & Kompor Portable', 35000, 'Satu set alat masak outdoor (nesting TNI/camping) plus kompor kotak.', 'nesting_kompor.jpg', 1);

INSERT INTO pesanan (id_user, id_produk, status) VALUES
(2, 1, 'menunggu konfirmasi'),
(3, 2, 'menunggu konfirmasi'),
(4, 3, 'menunggu konfirmasi'),
(2, 4, 'menunggu konfirmasi'),
(3, 6, 'menunggu konfirmasi'),
(4, 4, 'menunggu konfirmasi');


INSERT INTO detail_pesanan (id_pesanan, tgl_sewa, tgl_kembali, tgl_dikembalikan, denda) VALUES
(1, '2026-12-04', '2026-12-07','2026-12-09', 0),
(1, '2026-12-01', '2026-12-04','2026-12-11', 0),
(2, '2026-11-25', '2026-11-28','2026-12-30', 0),
(3, '2026-11-10', '2026-11-12','2026-12-14', 0);

