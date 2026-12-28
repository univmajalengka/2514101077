<?php
include 'koneksi.php';

$kode = isset($_GET['kode']) ? $_GET['kode'] : '';

$stmt = $pdo->prepare("SELECT * FROM pemesanan WHERE kode_booking = :kode");
$stmt->execute([':kode' => $kode]);
$data = $stmt->fetch();

if (!$data) {
    die("Tiket tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tiket Wisata - Bukit Pamoroan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">
  <style>
    :root {
      --yellow: #FFDD00;
      --blue: #3B82F6;
      --green: #4ADE80;
      --ink: #000000;
      --border-w: 3px;
      --radius: 12px;
      --shadow-lg: 8px 8px 0 #000;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      background: #FFF9DB;
      padding: 40px 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .ticket-card {
      background: #fff;
      border: var(--border-w) solid var(--ink);
      border-radius: var(--radius);
      box-shadow: var(--shadow-lg);
      max-width: 500px;
      width: 100%;
      overflow: hidden;
    }
    .ticket-header {
      background: var(--yellow);
      padding: 20px;
      border-bottom: var(--border-w) solid var(--ink);
      text-align: center;
    }
    .ticket-header h1 { font-weight: 900; font-size: 1.5rem; text-transform: uppercase; }
    .ticket-body { padding: 24px; }
    .ticket-info { margin-bottom: 20px; font-size: 0.95rem; }
    .ticket-info tr td { padding: 6px 0; }
    .ticket-info tr td:first-child { font-weight: 700; width: 140px; color: #555; }
    .ticket-info tr td:last-child { font-weight: 800; color: #000; }
    .qr-container {
      text-align: center;
      background: var(--green);
      padding: 20px;
      border: var(--border-w) solid var(--ink);
      border-radius: 8px;
      margin-top: 20px;
    }
    .qr-container img { margin: 10px auto; border: 2px solid #000; }
    .badge-cash {
      display: inline-block;
      background: #FF5722;
      color: #fff;
      padding: 4px 10px;
      border: 2px solid #000;
      font-weight: 800;
      border-radius: 4px;
      font-size: 0.8rem;
    }
    .actions { display: flex; gap: 10px; margin-top: 20px; }
    .btn {
      flex: 1;
      text-align: center;
      padding: 12px;
      font-weight: 800;
      border: var(--border-w) solid #000;
      background: var(--blue);
      color: #fff;
      text-decoration: none;
      box-shadow: 4px 4px 0 #000;
      border-radius: 6px;
    }
    .btn-print { background: var(--yellow); color: #000; cursor: pointer; }
    @media print {
      .actions { display: none; }
      body { background: #fff; }
    }
  </style>
</head>
<body>

<div class="ticket-card">
  <div class="ticket-header">
    <h1>E-TIKET WISATA</h1>
    <p>Bukit Pamoroan Majalengka</p>
  </div>
  <div class="ticket-body">
    <table class="ticket-info">
      <tr><td>Kode Booking</td><td>: <?php echo $data['kode_booking']; ?></td></tr>
      <tr><td>Nama Pemesan</td><td>: <?php echo htmlspecialchars($data['nama_lengkap']); ?></td></tr>
      <tr><td>No. Telepon</td><td>: <?php echo htmlspecialchars($data['telepon']); ?></td></tr>
      <tr><td>Paket Wisata</td><td>: <?php echo htmlspecialchars($data['paket_wisata']); ?></td></tr>
      <tr><td>Tgl Kunjungan</td><td>: <?php echo date('d-m-Y', strtotime($data['tanggal_kunjungan'])); ?></td></tr>
      <tr><td>Jumlah Peserta</td><td>: <?php echo $data['jumlah_peserta']; ?> Orang</td></tr>
      <tr><td>Total Bayar</td><td>: Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?></td></tr>
      <tr><td>Status Bayar</td><td>: <span class="badge-cash">Bayar di Tempat (Cash)</span></td></tr>
    </table>

    <div class="qr-container">
      <p style="font-weight: 800; font-size: 0.85rem;">TUNJUKKAN QR CODE INI SAAT CHECK-IN</p>
      <!-- Memanfaatkan Google Chart API untuk membuat QR Code unik dari kode booking -->
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo $data['kode_booking']; ?>" alt="QR Code Check-In">
      <p style="font-size: 0.75rem; font-weight: 700;">Status: Siap Digunakan</p>
    </div>

    <div class="actions">
      <button onclick="window.print()" class="btn btn-print">Cetak Tiket</button>
      <a href="index.php" class="btn">Kembali</a>
    </div>
  </div>
</div>

</body>
</html>
