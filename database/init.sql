-- buat db_nama
CREATE DATABASE IF NOT EXISTS db_rizal_suryawan;
USE db_rizal_suryawan;

-- buat tabel MataKuliah
CREATE TABLE IF NOT EXISTS MataKuliah (
    kode VARCHAR(10) PRIMARY KEY,
    nama_mata_kuliah VARCHAR(100) NOT NULL,
    jumlah_sks TINYINT NOT NULL
) ENGINE=InnoDB;

-- buat tabel Dosen dan relasi ke tabel MataKuliah
CREATE TABLE IF NOT EXISTS Dosen (
    nip VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    kota VARCHAR(100) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    jenis_kelamin ENUM('Male', 'Female') NOT NULL,
    tanggal_lahir DATE NOT NULL,
    kode_mata_kuliah VARCHAR(10) NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    CONSTRAINT fk_dosen_matakuliah
        FOREIGN KEY (kode_mata_kuliah) REFERENCES MataKuliah(kode)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- buat table user

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- tambahkan data ke tabel MataKuliah

INSERT INTO MataKuliah (kode, nama_mata_kuliah, jumlah_sks) VALUES
    ('CS101', 'Introduction to Programming', 3),
    ('CS102', 'Database Systems', 3),
    ('CS103', 'Web Development', 3)
ON DUPLICATE KEY UPDATE nama_mata_kuliah = VALUES(nama_mata_kuliah), jumlah_sks = VALUES(jumlah_sks);

-- tambahkan data user 

INSERT INTO users (username, password, role) VALUES
    ('admin', '$2y$10$/uDhcr6zoeVhTaYi2.4Ly.3sh85v8D3Dc5zyJUzpYBs70M37KxSTa', 'admin')
ON DUPLICATE KEY UPDATE password = VALUES(password), role = VALUES(role);


-- tampilkan tabel dosen
SELECT * FROM Dosen;

-- tampilkan tabel matkul
SELECT * FROM MataKuliah;

-- tampilkan tabel users
SELECT * FROM users;
