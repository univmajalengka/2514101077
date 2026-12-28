-- SQL Schema for Supabase (PostgreSQL)
-- Jalankan ini di Supabase SQL Editor (https://supabase.com/dashboard/project/djsxmmuvbdzfztwapyun/sql/new)

CREATE TABLE IF NOT EXISTS pemesanan (
    id SERIAL PRIMARY KEY,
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
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

-- Default admin (Username: admin , Password: admin123)
INSERT INTO admin_users (username, password, nama) 
VALUES ('admin', '$2y$10$1I0yQv7aftuc4Und00pO0eXnuPzVWRFSI0eKxWjP9Puj3lItEL5GW', 'Admin Wisata')
ON CONFLICT (username) DO NOTHING;
