-- Database
CREATE DATABASE IF NOT EXISTS inventarisbarang;
USE inventarisbarang;

CREATE TABLE IF NOT EXISTS kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULLa
);

CREATE TABLE IF NOT EXISTS barang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(200) NOT NULL,
  kategori_id INT,
  stok INT DEFAULT 0,
  harga DECIMAL(15,2) DEFAULT 0,
  tanggal_masuk DATE,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- kategori
INSERT INTO kategori (nama) VALUES ('Elektronik'), ('Alat Tulis'), ('Perlengkapan');

-- barang
INSERT INTO barang (nama,kategori_id,stok,harga,tanggal_masuk) VALUES
('Printer Canon',1,5,1500000,'2025-10-01'),
('Pulpen Biru',2,200,1500,'2025-09-15'),
('Kertas A4',3,50,45000,'2025-09-20'),
('Setrika',1,100,250000,'2025-09-20'),
('Baju',3,50,50000,'2025-09-20'),
('Celana',3,50,30000,'2025-09-20');