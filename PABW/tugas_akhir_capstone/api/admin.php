<?php
session_start();
include 'koneksi.php';

// Proses Login
$error = '';
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = :username");
    $stmt->execute([':username' => $username]);
    $row = $stmt->fetch();

    if ($row) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_name'] = $row['nama'];
            header("Location: admin.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}

// Proses Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Jika belum login, tampilkan halaman Login
if (!isset($_SESSION['admin_logged'])):
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin - Bukit Pamoroan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800;900&display=swap" rel="stylesheet">
  <style>
    :root {
      --yellow: #FFDD00;
      --blue: #3B82F6;
      --ink: #000000;
      --border-w: 3px;
      --radius: 12px;
      --shadow: 6px 6px 0 #000;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      background: #FFF9DB;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }
    .login-card {
      background: #fff;
      border: var(--border-w) solid var(--ink);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      width: 100%;
      max-width: 400px;
      padding: 30px;
    }
    .login-header {
      background: var(--yellow);
      padding: 15px;
      border: var(--border-w) solid var(--ink);
      border-radius: 8px;
      text-align: center;
      margin-bottom: 24px;
      box-shadow: 3px 3px 0 var(--ink);
    }
    .login-header h2 { font-weight: 900; font-size: 1.3rem; text-transform: uppercase; }
    .field { display: grid; gap: 8px; margin-bottom: 16px; }
    .field label { font-size: 0.85rem; font-weight: 800; }
    .field input {
      width: 100%;
      padding: 12px;
      border: var(--border-w) solid var(--ink);
      border-radius: 6px;
      background: #FFF9DB;
      font-family: inherit;
      font-size: 0.95rem;
      box-shadow: 2px 2px 0 var(--ink);
    }
    .field input:focus { outline: none; background: #fff; box-shadow: 4px 4px 0 var(--ink); }
    .btn {
      width: 100%;
      padding: 12px;
      background: var(--blue);
      color: #fff;
      font-weight: 900;
      font-size: 1rem;
      border: var(--border-w) solid var(--ink);
      border-radius: 6px;
      cursor: pointer;
      box-shadow: 4px 4px 0 var(--ink);
      transition: transform 0.1s ease;
    }
    .btn:hover { transform: translate(-2px, -2px); box-shadow: 6px 6px 0 var(--ink); }
    .btn:active { transform: translate(2px, 2px); box-shadow: 2px 2px 0 var(--ink); }
    .error {
      background: #FF5722;
      color: #fff;
      padding: 10px;
      border: 2px solid var(--ink);
      border-radius: 6px;
      font-size: 0.85rem;
      font-weight: 700;
      margin-bottom: 16px;
    }
    .back-link { display: block; text-align: center; margin-top: 16px; font-weight: 800; font-size: 0.85rem; color: #000; text-decoration: none; }
    .back-link:hover { text-decoration: underline; }
  </style>
</head>
<body>

<div class="login-card">
  <div class="login-header">
    <h2>Admin Wisata</h2>
    <p style="font-size: 0.75rem; font-weight: 700;">Bukit Pamoroan</p>
  </div>

  <?php if ($error): ?>
    <div class="error"><?php echo $error; ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="field">
      <label>Username</label>
      <input type="text" name="username" placeholder="Masukkan username" required>
    </div>
    <div class="field">
      <label>Password</label>
      <input type="password" name="password" placeholder="Masukkan password" required>
    </div>
    <button type="submit" name="login" class="btn">Masuk Dashboard</button>
  </form>
  <a href="index.php" class="back-link">&larr; Kembali ke Website Utama</a>
</div>

</body>
</html>
<?php
exit;
endif;

// --- KODE HALAMAN ADMIN UTAMA (SETELAH LOGIN) ---

// Handle Aksi Hapus
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = $pdo->prepare("DELETE FROM pemesanan WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: admin.php");
    exit;
}

// Handle Check-in Manual
if (isset($_GET['checkin'])) {
    $id = intval($_GET['checkin']);
    $stmt = $pdo->prepare("UPDATE pemesanan SET status_checkin = 'Sudah Check-in', status_pembayaran = 'Lunas (Cash)' WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: admin.php");
    exit;
}

// Handle Update / Edit Data
if (isset($_POST['update_booking'])) {
    $id = intval($_POST['id']);
    $nama = $_POST['nama'];
    $telepon = $_POST['telepon'];
    $paket = $_POST['paket'];
    $tanggal = $_POST['tanggal'];
    $jumlah = intval($_POST['jumlah']);
    $status_bayar = $_POST['status_pembayaran'];
    $status_ci = $_POST['status_checkin'];
    $pesan = $_POST['pesan'] ?? '';

    // Hitung ulang harga
    $harga_satuan = 0;
    if (strpos($paket, '275.000') !== false) $harga_satuan = 275000;
    elseif (strpos($paket, '195.000') !== false) $harga_satuan = 195000;
    elseif (strpos($paket, '425.000') !== false) $harga_satuan = 425000;
    elseif (strpos($paket, '145.000') !== false) $harga_satuan = 145000;
    $total_harga = $harga_satuan * $jumlah;

    $stmt = $pdo->prepare("UPDATE pemesanan SET nama_lengkap=:nama, telepon=:telepon, paket_wisata=:paket, tanggal_kunjungan=:tanggal, jumlah_peserta=:jumlah, pesan=:pesan, total_harga=:total, status_pembayaran=:status_bayar, status_checkin=:status_ci WHERE id=:id");
    $stmt->execute([
        ':nama' => $nama,
        ':telepon' => $telepon,
        ':paket' => $paket,
        ':tanggal' => $tanggal,
        ':jumlah' => $jumlah,
        ':pesan' => $pesan,
        ':total' => $total_harga,
        ':status_bayar' => $status_bayar,
        ':status_ci' => $status_ci,
        ':id' => $id
    ]);
    header("Location: admin.php");
    exit;
}

// Handle Quick Check-in via QR Scan (AJAX)
if (isset($_POST['scan_kode'])) {
    $kode = $_POST['scan_kode'];
    $stmt = $pdo->prepare("SELECT * FROM pemesanan WHERE kode_booking = :kode");
    $stmt->execute([':kode' => $kode]);
    $cek = $stmt->fetch();
    
    if ($cek) {
        $upd = $pdo->prepare("UPDATE pemesanan SET status_checkin = 'Sudah Check-in', status_pembayaran = 'Lunas (Cash)' WHERE kode_booking = :kode");
        $upd->execute([':kode' => $kode]);
        echo json_encode(["status" => "success", "message" => "Check-in Berhasil untuk Kode: " . $kode]);
    } else {
        echo json_encode(["status" => "error", "message" => "Kode Booking tidak ditemukan!"]);
    }
    exit;
}

// Ambil data edit jika ada parameter ?edit=ID
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM pemesanan WHERE id = :id");
    $stmt->execute([':id' => $edit_id]);
    $edit_data = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM pemesanan ORDER BY dibuat_pada DESC");
$result = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Admin Wisata - Bukit Pamoroan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <!-- html5-qrcode scanner library -->
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
  <style>
    :root {
      --yellow: #FFDD00;
      --blue: #3B82F6;
      --blue-dark: #1D4ED8;
      --green: #4ADE80;
      --red: #FF5722;
      --ink: #000000;
      --bg: #FFF9DB;
      --border-w: 3px;
      --radius: 10px;
      --shadow: 6px 6px 0 #000;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; background: var(--bg); padding: 30px; color: var(--ink); }
    .container { max-width: 1280px; margin: auto; }
    
    .admin-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: var(--yellow);
      padding: 20px 24px;
      border: var(--border-w) solid var(--ink);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      margin-bottom: 30px;
    }
    .admin-header h1 { font-size: 1.5rem; font-weight: 900; text-transform: uppercase; }
    .admin-header .user-info { display: flex; align-items: center; gap: 14px; font-weight: 700; }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 18px;
      border: var(--border-w) solid var(--ink);
      border-radius: 6px;
      font-weight: 800;
      font-size: 0.85rem;
      cursor: pointer;
      text-decoration: none;
      box-shadow: 3px 3px 0 var(--ink);
      transition: transform 0.1s ease;
    }
    .btn:hover { transform: translate(-2px, -2px); box-shadow: 5px 5px 0 var(--ink); }
    .btn:active { transform: translate(2px, 2px); box-shadow: 1px 1px 0 var(--ink); }
    .btn-primary { background: var(--blue); color: #fff; }
    .btn-green { background: var(--green); color: #000; }
    .btn-red { background: var(--red); color: #fff; }
    .btn-yellow { background: var(--yellow); color: #000; }

    .grid-dashboard {
      display: grid;
      grid-template-columns: 1fr 380px;
      gap: 30px;
      align-items: start;
    }

    .card {
      background: #fff;
      border: var(--border-w) solid var(--ink);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 24px;
      margin-bottom: 30px;
    }
    .card h3 { font-size: 1.15rem; font-weight: 900; margin-bottom: 16px; border-bottom: 3px solid var(--ink); padding-bottom: 8px; text-transform: uppercase; }

    /* Table */
    .table-responsive { width: 100%; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    th { background: var(--yellow); padding: 12px; border: var(--border-w) solid var(--ink); font-weight: 900; font-size: 0.85rem; text-align: left; }
    td { padding: 12px; border: var(--border-w) solid var(--ink); font-weight: 600; font-size: 0.85rem; vertical-align: middle; }
    tr:nth-child(even) { background: #fafafa; }

    .badge {
      display: inline-block;
      padding: 4px 8px;
      border: 2px solid var(--ink);
      font-weight: 800;
      border-radius: 4px;
      font-size: 0.72rem;
    }
    .badge-checkin { background: #DCFCE7; color: #16A34A; }
    .badge-pending { background: #FFE4E6; color: #E11D48; }

    /* Form Edit */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .field { display: grid; gap: 6px; }
    .field.full { grid-column: 1 / -1; }
    .field label { font-size: 0.8rem; font-weight: 800; }
    .field input, .field select, .field textarea {
      width: 100%;
      padding: 10px;
      border: var(--border-w) solid var(--ink);
      border-radius: 6px;
      background: #FFF9DB;
      font-family: inherit;
      font-size: 0.85rem;
      box-shadow: 2px 2px 0 var(--ink);
    }
    .field textarea { min-height: 80px; resize: vertical; }
    .field input:focus, .field select:focus, .field textarea:focus { outline: none; background: #fff; box-shadow: 4px 4px 0 var(--ink); }

    /* QR Scanner Section */
    #reader {
      width: 100%;
      border: var(--border-w) solid var(--ink) !important;
      border-radius: 8px;
      overflow: hidden;
      background: #000;
    }
    #scanResult {
      margin-top: 14px;
      padding: 12px;
      background: #DCFCE7;
      border: var(--border-w) solid var(--ink);
      border-radius: 6px;
      font-weight: 800;
      font-size: 0.85rem;
      display: none;
    }
    #scanResult.error { background: #FFE4E6; color: #E11D48; }

    /* Neo Brutalism Popups Modal */
    .neo-modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.75);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.2s ease, visibility 0.2s ease;
    }
    .neo-modal-overlay.show {
      opacity: 1;
      visibility: visible;
    }
    .neo-modal-box {
      background: #FFF9DB;
      border: 4px solid #000;
      border-radius: 12px;
      box-shadow: 10px 10px 0 #000;
      max-width: 420px;
      width: 90%;
      padding: 24px;
      text-align: center;
      transform: scale(0.85);
      transition: transform 0.2s ease;
    }
    .neo-modal-overlay.show .neo-modal-box {
      transform: scale(1);
    }
    .neo-modal-header {
      background: var(--yellow);
      border: 3px solid #000;
      box-shadow: 3px 3px 0 #000;
      padding: 10px 16px;
      font-weight: 900;
      font-size: 1.1rem;
      text-transform: uppercase;
      margin-bottom: 16px;
      border-radius: 6px;
    }
    .neo-modal-body {
      font-size: 0.95rem;
      font-weight: 700;
      margin-bottom: 24px;
      color: #000;
    }
    .neo-modal-footer {
      display: flex;
      gap: 12px;
      justify-content: center;
    }
    .neo-modal-btn {
      padding: 10px 22px;
      font-weight: 900;
      border: 3px solid #000;
      border-radius: 6px;
      cursor: pointer;
      box-shadow: 4px 4px 0 #000;
      font-size: 0.9rem;
      font-family: inherit;
      transition: transform 0.1s;
    }
    .neo-modal-btn:hover {
      transform: translate(-2px, -2px);
      box-shadow: 6px 6px 0 #000;
    }
    .neo-modal-btn:active {
      transform: translate(2px, 2px);
      box-shadow: 2px 2px 0 #000;
    }
    .neo-modal-btn-confirm { background: #FF5722; color: #fff; }
    .neo-modal-btn-cancel { background: #fff; color: #000; }

    @media (max-width: 1024px) {
      .grid-dashboard { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<div class="container">
  
  <!-- Header Admin -->
  <div class="admin-header">
    <div>
      <h1>Kelola Admin Wisata</h1>
      <p style="font-size: 0.8rem; font-weight: 700;">Dashboard Resmi Bukit Pamoroan</p>
    </div>
    <div class="user-info">
      <span>Halo, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
      <button class="btn btn-red" onclick="showNeoConfirm('Keluar Sistem', 'Apakah Anda yakin ingin keluar dari sistem admin?', 'admin.php?logout=1')">Keluar</button>
    </div>
  </div>

  <div class="grid-dashboard">
    
    <!-- KOLOM KIRI: Data Booking & Edit -->
    <div>
      
      <?php if ($edit_data): ?>
      <!-- FORM EDIT DATA -->
      <div class="card" style="background: #FFF9DB;">
        <h3>Edit Data Booking (#<?php echo $edit_data['kode_booking']; ?>)</h3>
        <form method="POST">
          <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
          <div class="form-grid">
            <div class="field">
              <label>Nama Lengkap</label>
              <input type="text" name="nama" value="<?php echo htmlspecialchars($edit_data['nama_lengkap']); ?>" required>
            </div>
            <div class="field">
              <label>Nomor Telepon</label>
              <input type="text" name="telepon" value="<?php echo htmlspecialchars($edit_data['telepon']); ?>" required>
            </div>
            <div class="field">
              <label>Paket Wisata</label>
              <select name="paket" required>
                <option <?php echo ($edit_data['paket_wisata'] == 'Paket Family Trip - Rp 275.000') ? 'selected' : ''; ?>>Paket Family Trip - Rp 275.000</option>
                <option <?php echo ($edit_data['paket_wisata'] == 'Paket Sunset Adventure - Rp 195.000') ? 'selected' : ''; ?>>Paket Sunset Adventure - Rp 195.000</option>
                <option <?php echo ($edit_data['paket_wisata'] == 'Paket Camping Bukit - Rp 425.000') ? 'selected' : ''; ?>>Paket Camping Bukit - Rp 425.000</option>
                <option <?php echo ($edit_data['paket_wisata'] == 'Paket Edukasi Sekolah - Rp 145.000') ? 'selected' : ''; ?>>Paket Edukasi Sekolah - Rp 145.000</option>
              </select>
            </div>
            <div class="field">
              <label>Tanggal Kunjungan</label>
              <input type="date" name="tanggal" value="<?php echo $edit_data['tanggal_kunjungan']; ?>" required>
            </div>
            <div class="field">
              <label>Jumlah Peserta</label>
              <input type="number" name="jumlah" min="1" value="<?php echo $edit_data['jumlah_peserta']; ?>" required>
            </div>
            <div class="field">
              <label>Status Pembayaran</label>
              <select name="status_pembayaran">
                <option <?php echo ($edit_data['status_pembayaran'] == 'Cash') ? 'selected' : ''; ?>>Cash</option>
                <option <?php echo ($edit_data['status_pembayaran'] == 'Lunas (Cash)') ? 'selected' : ''; ?>>Lunas (Cash)</option>
              </select>
            </div>
            <div class="field full">
              <label>Status Check-in</label>
              <select name="status_checkin">
                <option <?php echo ($edit_data['status_checkin'] == 'Belum Check-in') ? 'selected' : ''; ?>>Belum Check-in</option>
                <option <?php echo ($edit_data['status_checkin'] == 'Sudah Check-in') ? 'selected' : ''; ?>>Sudah Check-in</option>
              </select>
            </div>
            <div class="field full">
              <label>Catatan Tambahan</label>
              <textarea name="pesan" placeholder="Catatan dari pemesan"><?php echo htmlspecialchars($edit_data['pesan'] ?? ''); ?></textarea>
            </div>
          </div>
          <div style="margin-top: 16px; display: flex; gap: 10px;">
            <button type="submit" name="update_booking" class="btn btn-green">Simpan Perubahan</button>
            <a href="admin.php" class="btn btn-yellow">Batal</a>
          </div>
        </form>
      </div>
      <?php endif; ?>

      <!-- TABEL DATA BOOKING -->
      <div class="card">
        <h3>1 & 2 & 3. Semua Data, Edit, & Hapus Booking</h3>
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>Kode</th>
                <th>Pemesan</th>
                <th>Paket</th>
                <th>Tgl</th>
                <th>Jml</th>
                <th>Total</th>
                <th>Catatan</th>
                <th>Check-in</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($result as $row): ?>
              <tr>
                <td><strong><?php echo $row['kode_booking']; ?></strong></td>
                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?><br><small><?php echo $row['telepon']; ?></small></td>
                <td><?php echo $row['paket_wisata']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['tanggal_kunjungan'])); ?></td>
                <td><?php echo $row['jumlah_peserta']; ?> org</td>
                <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                <td style="max-width: 220px; min-width: 140px; white-space: normal; word-break: break-word;">
                  <?php if (trim($row['pesan'] ?? '') !== ''): ?>
                    <?php echo nl2br(htmlspecialchars($row['pesan'])); ?>
                  <?php else: ?>
                    <span style="color: #888;">-</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($row['status_checkin'] == 'Sudah Check-in'): ?>
                    <span class="badge badge-checkin">Sudah</span>
                  <?php else: ?>
                    <span class="badge badge-pending">Belum</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div style="display: flex; gap: 4px; flex-wrap: wrap;">
                    <a href="admin.php?edit=<?php echo $row['id']; ?>" class="btn btn-yellow" style="padding: 6px 10px; font-size:0.75rem;">Edit</a>
                    <?php if ($row['status_checkin'] != 'Sudah Check-in'): ?>
                      <a href="admin.php?checkin=<?php echo $row['id']; ?>" class="btn btn-green" style="padding: 6px 10px; font-size:0.75rem;">Check-in</a>
                    <?php endif; ?>
                    <button class="btn btn-red" style="padding: 6px 10px; font-size:0.75rem;" onclick="showNeoConfirm('Hapus Booking', 'Yakin ingin menghapus data booking <?php echo $row['kode_booking']; ?>?', 'admin.php?hapus=<?php echo $row['id']; ?>')">Hapus</button>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <!-- KOLOM KANAN: Scan QR Code -->
    <div>
      <div class="card">
        <h3>4. Scan QR Code Tiket</h3>
        <p style="font-size: 0.85rem; font-weight: 600; margin-bottom: 14px;">Arahkan kamera ke QR Code tiket wisatawan untuk melakukan check-in otomatis.</p>
        
        <div id="reader"></div>
        <div id="scanResult"></div>
      </div>
      
      <div class="card" style="background: #E0F2FE;">
        <h3>Informasi Admin</h3>
        <ul style="font-size: 0.85rem; font-weight: 600; padding-left: 18px; display: grid; gap: 8px;">
          <li>Semua data booking tersimpan aman di Supabase PostgreSQL.</li>
          <li>Scan QR Code akan otomatis mengubah status pengunjung menjadi **Sudah Check-in**.</li>
          <li>Tombol Edit & Hapus berfungsi secara real-time.</li>
        </ul>
        <div style="margin-top: 16px;">
          <a href="index.php" class="btn btn-primary" style="width: 100%; justify-content: center;">&larr; Kunjungi Website Utama</a>
        </div>
      </div>
    </div>

  </div>

</div>

<!-- NEO BRUTALISM POPUP MODAL CONTAINER -->
<div class="neo-modal-overlay" id="neoModalOverlay">
  <div class="neo-modal-box">
    <div class="neo-modal-header" id="neoModalTitle">Konfirmasi</div>
    <div class="neo-modal-body" id="neoModalBody">Apakah Anda yakin?</div>
    <div class="neo-modal-footer">
      <button class="neo-modal-btn neo-modal-btn-cancel" onclick="closeNeoModal()">Batal</button>
      <a href="#" id="neoModalConfirmBtn" class="neo-modal-btn neo-modal-btn-confirm">Ya, Lanjutkan</a>
    </div>
  </div>
</div>

<script>
  // Custom Neo Brutalism Confirm Popup
  function showNeoConfirm(title, message, targetUrl) {
    document.getElementById('neoModalTitle').innerText = title;
    document.getElementById('neoModalBody').innerText = message;
    document.getElementById('neoModalConfirmBtn').setAttribute('href', targetUrl);
    document.getElementById('neoModalOverlay').classList.add('show');
  }

  function closeNeoModal() {
    document.getElementById('neoModalOverlay').classList.remove('show');
  }

  // Inisialisasi Scanner QR Code
  function onScanSuccess(decodedText, decodedResult) {
    fetch('admin.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'scan_kode=' + encodeURIComponent(decodedText)
    })
    .then(response => response.json())
    .then(data => {
      var resBox = document.getElementById('scanResult');
      resBox.style.display = 'block';
      if (data.status === 'success') {
        resBox.className = '';
        resBox.innerHTML = '&#10004; ' + data.message + '<br><small>Halaman akan dimuat ulang...</small>';
        setTimeout(function() { location.reload(); }, 1800);
      } else {
        resBox.className = 'error';
        resBox.innerHTML = '&#10006; ' + data.message;
      }
    })
    .catch(error => {
      console.error('Error:', error);
    });
  }

  var html5QrcodeScanner = new Html5QrcodeScanner(
    "reader", { fps: 10, qrbox: 250 }, /* verbose= */ false);
  html5QrcodeScanner.render(onScanSuccess);
</script>

</body>
</html>
