CREATE DATABASE IF NOT EXISTS angkringan_ajai;
USE angkringan_ajai;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password) VALUES ('admin', '$2y$10$mMYMIOUBbKyCsQ56uUtmR.pyGyvkBmmYmgwQUlmSF/W03VRcQLhFe');

CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori ENUM('makanan', 'minuman') NOT NULL,
    harga INT NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO menu (nama, kategori, harga) VALUES
('Nasi Kucing', 'makanan', 3000),
('Sate Telur Puyuh', 'makanan', 1000),
('Sate Usus', 'makanan', 1000),
('Tahu Goreng', 'makanan', 2000),
('Tempe Goreng', 'makanan', 2000),
('Mie Goreng', 'makanan', 5000),
('Cilok', 'makanan', 3000),
('Batagor', 'makanan', 5000),
('Tahu Bulat', 'makanan', 2000),
('Pisang Goreng', 'makanan', 3000),
('Es Teh', 'minuman', 3000),
('Teh Hangat', 'minuman', 2000),
('Es Jeruk', 'minuman', 4000),
('Jeruk Hangat', 'minuman', 3000),
('Kopi Hitam', 'minuman', 3000),
('Kopi Susu', 'minuman', 5000),
('Jahe Hangat', 'minuman', 3000),
('Susu Jahe', 'minuman', 5000),
('Es Campur', 'minuman', 5000),
('Wedang Ronde', 'minuman', 5000);

CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(100) NOT NULL,
    total_harga INT NOT NULL DEFAULT 0,
    status_bayar TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    menu_id INT NOT NULL,
    qty INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu(id)
);
