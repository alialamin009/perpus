DROP DATABASE perpustakaan;
CREATE DATABASE perpustakaan;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    password VARCHAR(255),
    role ENUM('admin','user') DEFAULT 'user'
);
INSERT INTO users (nama, password, role)
VALUES ('Admin Baru', '123456', 'admin');
INSERT INTO admin (nama, password,)
VALUES 
('Admin Utama', '123456'),

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255),
    penulis VARCHAR(150),
    penerbit VARCHAR(150),
    tahun INT,
    stok INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT NOT NULL,
    buku_id INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NULL,
    status ENUM('dipinjam','dikembalikan') DEFAULT 'dipinjam',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX (id_anggota),
    INDEX (buku_id),

    CONSTRAINT fk_peminjaman_anggota
        FOREIGN KEY (id_anggota)
        REFERENCES anggota(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_peminjaman_books
        FOREIGN KEY (buku_id)
        REFERENCES books(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    alamat TEXT,
    no_hp VARCHAR(20),
    role ENUM('admin','member') DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    password VARCHAR(255),
    role VARCHAR(50)
);
USE perpustakaan;
SHOW TABLES;

CREATE TABLE kategory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
);

SELECT * FROM anggota;

ALTER TABLE peminjaman DROP FOREIGN KEY fk_peminjaman_anggota;

ALTER TABLE peminjaman
ADD CONSTRAINT fk_peminjaman_users
FOREIGN KEY (id_anggota)
REFERENCES users(id)
ON DELETE CASCADE;

SELECT * FROM users;
SELECT * FROM books;