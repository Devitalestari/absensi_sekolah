-- Database dan Tabel untuk Sistem Absensi Sekolah

CREATE DATABASE IF NOT EXISTS sekolah_absensi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sekolah_absensi;

-- Tabel Users (Guru dan Admin)
CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) UNIQUE NOT NULL,
  email VARCHAR(100),
  password VARCHAR(255) NOT NULL,
  role ENUM('guru', 'admin') DEFAULT 'guru',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kelas
CREATE TABLE IF NOT EXISTS kelas (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama_kelas VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Siswa
CREATE TABLE IF NOT EXISTS siswa (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kelas_id INT NOT NULL,
  nis VARCHAR(20),
  nama VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE
);

-- Tabel Absensi
CREATE TABLE IF NOT EXISTS absensi (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kelas_id INT NOT NULL,
  siswa_id INT NOT NULL,
  mapel VARCHAR(100),
  tanggal DATE NOT NULL,
  status ENUM('Hadir', 'Sakit', 'Izin', 'Alfa') DEFAULT 'Hadir',
  keterangan TEXT,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
);

-- Tabel Jurnal Pembelajaran
CREATE TABLE IF NOT EXISTS jurnal (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kelas_id INT NOT NULL,
  guru_id INT,
  tanggal DATE NOT NULL,
  mapel VARCHAR(100),
  topik VARCHAR(255),
  tujuan TEXT,
  kegiatan TEXT,
  evaluasi TEXT,
  lampiran VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
  FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabel Riwayat (untuk reset password, logs, dll)
CREATE TABLE IF NOT EXISTS riwayat (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT,
  aksi VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert data dummy untuk testing
INSERT INTO users (nama, username, email, password, role) VALUES
('Admin Sekolah', 'admin', 'admin@sekolah.com', '$2y$10$92IXUNpkm99jLDMU68XQmO4Ja4aZblQdBd/DLb9L7HwGVzIQdJBLa', 'admin'),
('Guru Matematika', 'guru1', 'guru1@sekolah.com', '$2y$10$92IXUNpkm99jLDMU68XQmO4Ja4aZblQdBd/DLb9L7HwGVzIQdJBLa', 'guru');

INSERT INTO kelas (nama_kelas) VALUES
('10 IPA 1'),
('10 IPA 2'),
('10 IPS 1'),
('11 IPA 1'),
('11 IPS 1');
