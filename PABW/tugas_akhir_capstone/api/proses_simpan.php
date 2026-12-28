<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $telepon = $_POST['telepon'];
    $paket = $_POST['paket'];
    $tanggal = $_POST['tanggal'];
    $jumlah = intval($_POST['jumlah']);
    $metode = $_POST['metodeKontak'];
    $pesan = $_POST['pesan'];

    // Hitung total harga
    $harga_satuan = 0;
    if (strpos($paket, '275.000') !== false) $harga_satuan = 275000;
    elseif (strpos($paket, '195.000') !== false) $harga_satuan = 195000;
    elseif (strpos($paket, '425.000') !== false) $harga_satuan = 425000;
    elseif (strpos($paket, '145.000') !== false) $harga_satuan = 145000;

    $total_harga = $harga_satuan * $jumlah;
    
    // Generate Kode Booking unik
    $kode_booking = "BP-" . strtoupper(substr(md5(time()), 0, 6));

    $sql = "INSERT INTO pemesanan (kode_booking, nama_lengkap, telepon, paket_wisata, tanggal_kunjungan, jumlah_peserta, metode_kontak, pesan, total_harga, status_pembayaran, status_checkin) 
            VALUES (:kode, :nama, :telepon, :paket, :tanggal, :jumlah, :metode, :pesan, :total, 'Cash', 'Belum Check-in')";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':kode' => $kode_booking,
            ':nama' => $nama,
            ':telepon' => $telepon,
            ':paket' => $paket,
            ':tanggal' => $tanggal,
            ':jumlah' => $jumlah,
            ':metode' => $metode,
            ':pesan' => $pesan,
            ':total' => $total_harga
        ]);
        header("Location: tiket.php?kode=$kode_booking");
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>
