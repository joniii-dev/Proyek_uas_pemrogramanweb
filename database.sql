CREATE DATABASE IF NOT EXISTS suarakampus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE suarakampus;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NULL UNIQUE,
  nama_lengkap VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('mahasiswa','admin') NOT NULL DEFAULT 'mahasiswa'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pengaduan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  kategori_id INT NOT NULL,
  judul_laporan VARCHAR(150) NOT NULL,
  isi_laporan TEXT NOT NULL,
  bukti_foto VARCHAR(255) NOT NULL,
  status ENUM('Pending','Diproses','Selesai') NOT NULL DEFAULT 'Pending',
  tanggapan_admin TEXT NULL,
  tanggal_lapor DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  anonim TINYINT(1) NOT NULL DEFAULT 0,
  diarsipkan TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Data awal: 1 akun admin dan 1 akun mahasiswa (kredensial ada di README.md)
INSERT IGNORE INTO users (nim, nama_lengkap, email, password, role) VALUES
(NULL, 'Administrator', 'admin@kampus.ac.id', '$2y$10$86WjyjSULgspy06HUqp/w.Ur9k4mZWW3iD6ssnA6lFWF6DILqUhXu', 'admin'),
('2511100001', 'Mahasiswa Demo', 'mahasiswa@kampus.ac.id', '$2y$10$ZbS9ZyJ5n3PDXNAVqmBQSeNJ.p2ZeijHlYLoUMBN4fQIELz0LU6su', 'mahasiswa');

INSERT IGNORE INTO kategori (nama_kategori) VALUES
('Fasilitas Kampus'), ('Akademik'), ('Layanan IT'), ('Kebersihan'),
('Keuangan'), ('Administrasi'), ('Kemahasiswaan'), ('Lainnya');
