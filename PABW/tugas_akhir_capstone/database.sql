CREATE DATABASE IF NOT EXISTS bukit_pamoroan;
USE bukit_pamoroan;

CREATE TABLE IF NOT EXISTS pemesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_booking VARCHAR(10) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    paket_wisata VARCHAR(100) NOT NULL,
    tanggal_kunjungan DATE NOT NULL,
    jumlah_peserta INT NOT NULL,
    metode_kontak VARCHAR(20) NOT NULL,
    pesan TEXT,
    total_harga INT NOT NULL,
    status_pembayaran VARCHAR(25) DEFAULT 'Cash',
    status_checkin VARCHAR(25) DEFAULT 'Belum Check-in',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

-- Default admin (Username: admin , Password: admin123)
INSERT IGNORE INTO admin_users (id, username, password, nama) 
VALUES (1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Wisata');
