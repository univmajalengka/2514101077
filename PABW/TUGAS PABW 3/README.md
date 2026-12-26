# Laporan Tugas 3 - Penanganan Error & Best Practices

## 1. Daftar Error yang Ditemukan
- **`proses-pendaftaran-2.php`**:
    - Variabel `$sekolah` tidak memiliki tanda `$`.
    - Query menggunakan `VALUE` (seharusnya `VALUES`).
- **`koneksi.php`**: 
    - Password database mungkin tidak sesuai dengan konfigurasi lokal (default XAMPP biasanya kosong).
- **Keamanan**:
    - Kode asli rentan terhadap SQL Injection.

## 2. Perbaikan
- Memperbaiki sintaks variabel `$sekolah`.
- Mengubah `VALUE` menjadi `VALUES`.
- Implementasi `Prepared Statement` menggunakan `mysqli_prepare` untuk mencegah SQL Injection.
- Menambahkan validasi `required` pada input HTML.
