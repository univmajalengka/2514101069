CREATE DATABASE IF NOT EXISTS tiket_kolam CHARACTER SET utf8mb4;
USE tiket_kolam;
CREATE TABLE kolam (
  id INT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  jam VARCHAR(30) NOT NULL,
  dewasa_biasa INT NOT NULL, dewasa_akhir INT NOT NULL,
  anak_biasa INT NOT NULL, anak_akhir INT NOT NULL
);
CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode CHAR(12) NOT NULL UNIQUE,
  kolam_id INT NOT NULL,
  nama VARCHAR(100) NOT NULL,
  hp VARCHAR(20) NOT NULL,
  tanggal DATE NOT NULL,
  dewasa INT NOT NULL,
  anak INT NOT NULL,
  total INT NOT NULL,
  status ENUM('Menunggu','Lunas','Batal') NOT NULL DEFAULT 'Menunggu',
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);
INSERT INTO kolam VALUES
(1,'Kolam Renang Tirta Indah Majalengka','08.00-16.00',20000,25000,15000,20000);

-- Libur nasional 2027 (tarif akhir pekan)
CREATE TABLE libur (tanggal DATE PRIMARY KEY);
INSERT INTO libur VALUES
('2027-01-01'),
('2027-01-05'),
('2027-02-06'),
('2027-03-08'),
('2027-03-10'),
('2027-03-11'),
('2027-03-26'),
('2027-03-28'),
('2027-05-01'),
('2027-05-06'),
('2027-05-17'),
('2027-05-20'),
('2027-06-01'),
('2027-06-06'),
('2027-08-15'),
('2027-08-17'),
('2027-12-25'),
('2027-12-26');
