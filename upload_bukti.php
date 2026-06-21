<?php
session_start();
require_once 'autoload.php';
use App\Controller\ReservationController;

$index = $_SESSION['last_reservation_index'] ?? null;
$reservation = null;
$rekeningHotel = '';

if ($index !== null) {
    $controller = new ReservationController();
    $controller->loadFromFile();
    $reservations = $controller->getReservations();

    if (isset($reservations[$index])) {
        $reservation = $reservations[$index];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['bukti'])) {
            $targetDir = __DIR__ . '/bukti/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $ext = pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION);
            $fileName = time() . '_' . uniqid() . '.' . $ext;
            $target = $targetDir . $fileName;
            if (move_uploaded_file($_FILES['bukti']['tmp_name'], $target)) {
                $reservation->setBuktiPembayaran($fileName);
                $controller->updateReservation($index, $reservation);
                $controller->saveToFile();
                header('Location: thankyou.php');
                exit;
            } else {
                $error = 'Upload gagal. Cek ukuran/izin file.';
            }
        }

        $rekeningList = [
            'Transfer Bank'   => ['icon' => '🏦', 'info' => 'BCA - 1234567890 a.n. Novaria Hotel Group'],
            'OVO'             => ['icon' => '💜', 'info' => 'OVO - 0812 3456 7890 a.n. Novaria Hotel Group'],
            'DANA'            => ['icon' => '💙', 'info' => 'DANA - 0812 1111 2222 a.n. Novaria Hotel Group'],
            'Gopay'           => ['icon' => '💚', 'info' => 'GoPay - 0813 9999 8888 a.n. Novaria Hotel Group'],
            'ShopeePay'       => ['icon' => '🧡', 'info' => 'ShopeePay - 0812 8888 9999 a.n. Novaria Hotel Group'],
            'Bayar di Tempat' => ['icon' => '💵', 'info' => 'Tidak perlu transfer, bayar langsung saat check-in'],
        ];
        $payKey = $reservation->getPaymentMethod();
        $rekeningHotel = $rekeningList[$payKey] ?? ['icon' => '💳', 'info' => 'Silakan hubungi hotel'];

        // Hitung total
        $ci = new DateTime($reservation->getCheckInDate());
        $co = new DateTime($reservation->getCheckOutDate());
        $nights = max(1, $ci->diff($co)->days);
        $subtotal = $reservation->getRoom()->hitungTarif($nights);
        $tax = round($subtotal * 0.10);
        $grandTotal = $subtotal + $tax;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Bukti Pembayaran — Novaria</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body style="background:var(--gray-200); min-height:100vh;">
<?php include __DIR__ . '/App/View/partials/navbar.php'; ?>

<div style="padding-top:calc(var(--navbar-h) + 40px); padding-bottom:60px; min-height:100vh;">
<div class="container" style="max-width:720px;">

  <?php if ($reservation): ?>
  <!-- Booking Summary Card -->
  <div style="background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius:var(--radius-lg); padding:28px 32px; color:white; margin-bottom:24px; box-shadow:0 8px 32px rgba(0,87,217,0.25);">
    <div style="font-size:13px; opacity:0.8; margin-bottom:4px; font-weight:600;">✅ RESERVASI BERHASIL DIBUAT</div>
    <div style="font-size:24px; font-weight:800; margin-bottom:16px;">
      Kamar <?= htmlspecialchars($reservation->getRoom()->getType()) ?> #<?= $reservation->getRoom()->getRoomNumber() ?>
    </div>
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:16px;">
      <div style="background:rgba(255,255,255,0.12); border-radius:12px; padding:14px;">
        <div style="font-size:11px; opacity:0.75; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:4px;">Nama Tamu</div>
        <div style="font-size:15px; font-weight:700;"><?= htmlspecialchars($reservation->getCustomer()->getName()) ?></div>
      </div>
      <div style="background:rgba(255,255,255,0.12); border-radius:12px; padding:14px;">
        <div style="font-size:11px; opacity:0.75; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:4px;">Check-in</div>
        <div style="font-size:15px; font-weight:700;"><?= (new DateTime($reservation->getCheckInDate()))->format('d M Y') ?></div>
      </div>
      <div style="background:rgba(255,255,255,0.12); border-radius:12px; padding:14px;">
        <div style="font-size:11px; opacity:0.75; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:4px;">Check-out</div>
        <div style="font-size:15px; font-weight:700;"><?= (new DateTime($reservation->getCheckOutDate()))->format('d M Y') ?></div>
      </div>
      <div style="background:rgba(255,255,255,0.12); border-radius:12px; padding:14px;">
        <div style="font-size:11px; opacity:0.75; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:4px;">Durasi</div>
        <div style="font-size:15px; font-weight:700;"><?= $nights ?> malam</div>
      </div>
    </div>
  </div>

  <!-- Payment Info -->
  <div style="background:white; border-radius:var(--radius-md); box-shadow:var(--shadow-sm); padding:24px 28px; margin-bottom:24px;">
    <h3 style="font-size:17px; font-weight:800; margin-bottom:20px;">💳 Informasi Pembayaran</h3>

    <!-- Rekening -->
    <div style="background:var(--primary-light); border-radius:var(--radius-sm); padding:18px 20px; margin-bottom:20px; border-left:4px solid var(--primary);">
      <div style="font-size:13px; color:var(--primary); font-weight:700; margin-bottom:6px;">
        <?= $rekeningHotel['icon'] ?> Transfer ke:
      </div>
      <div style="font-size:16px; font-weight:800; color:var(--text);"><?= $rekeningHotel['info'] ?></div>
    </div>

    <!-- Total Rincian -->
    <div style="background:var(--gray-100); border-radius:var(--radius-sm); padding:16px 18px;">
      <div style="display:flex; justify-content:space-between; padding:5px 0; font-size:14px; color:var(--text-muted);">
        <span>Harga kamar/malam</span>
        <span>Rp<?= number_format($reservation->getRoom()->getPrice(), 0, ',', '.') ?></span>
      </div>
      <div style="display:flex; justify-content:space-between; padding:5px 0; font-size:14px; color:var(--text-muted);">
        <span>Durasi (<?= $nights ?> malam)</span>
        <span>× <?= $nights ?></span>
      </div>
      <div style="display:flex; justify-content:space-between; padding:5px 0; font-size:14px; color:var(--text-muted);">
        <span>Pajak & Layanan (10%)</span>
        <span>Rp<?= number_format($tax, 0, ',', '.') ?></span>
      </div>
      <div style="display:flex; justify-content:space-between; padding:12px 0 5px; font-size:17px; font-weight:800; color:var(--accent); border-top:1.5px solid var(--gray-300); margin-top:8px;">
        <span>Total Pembayaran</span>
        <span>Rp<?= number_format($grandTotal, 0, ',', '.') ?></span>
      </div>
    </div>
  </div>

  <!-- Upload Form -->
  <div style="background:white; border-radius:var(--radius-md); box-shadow:var(--shadow-sm); padding:24px 28px;">
    <h3 style="font-size:17px; font-weight:800; margin-bottom:6px;">📤 Upload Bukti Pembayaran</h3>
    <p style="font-size:14px; color:var(--text-muted); margin-bottom:20px;">
      Setelah melakukan transfer, upload screenshot atau foto bukti pembayaran kamu di sini.
    </p>

    <?php if (isset($error)): ?>
    <div class="auth-error" style="margin-bottom:16px;">❌ <?= $error ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" id="uploadForm">
      <div style="border:2px dashed var(--gray-300); border-radius:var(--radius-md); padding:40px; text-align:center; cursor:pointer; transition:all 0.2s; position:relative;"
           id="dropzone"
           onmouseover="this.style.borderColor='var(--primary)'; this.style.background='var(--primary-light)'"
           onmouseout="this.style.borderColor='var(--gray-300)'; this.style.background='transparent'"
           onclick="document.getElementById('fileInput').click()">
        <div style="font-size:48px; margin-bottom:12px;" id="dropIcon">📎</div>
        <div style="font-size:16px; font-weight:700; margin-bottom:6px;" id="dropText">Klik atau Drag & Drop file di sini</div>
        <div style="font-size:13px; color:var(--text-muted);">Format: JPG, PNG, PDF · Maks: 5MB</div>
        <input type="file" name="bukti" id="fileInput" accept="image/*,.pdf"
               style="display:none;" required onchange="previewFile(this)">
      </div>
      <div id="preview" style="margin-top:16px; display:none;">
        <img id="previewImg" style="max-width:100%; border-radius:var(--radius-sm); box-shadow:var(--shadow-sm);" alt="Preview">
      </div>
      <button type="submit" class="btn-confirm" style="margin-top:20px;">
        ✅ Konfirmasi & Upload Bukti
      </button>
    </form>

    <div style="margin-top:16px; padding:14px 16px; background:var(--gray-100); border-radius:var(--radius-sm); font-size:13px; color:var(--text-muted); line-height:1.7;">
      ⚠️ <strong>Catatan:</strong> Pastikan bukti pembayaran terlihat jelas. Tim kami akan memverifikasi dalam 1×24 jam dan mengirim konfirmasi ke email kamu.
    </div>
  </div>

  <?php else: ?>
  <div class="empty-state" style="background:white; border-radius:var(--radius-md);">
    <div class="empty-icon">😕</div>
    <h3>Reservasi Tidak Ditemukan</h3>
    <p>Sesi reservasi telah berakhir atau tidak valid.</p>
    <a href="index.php" class="btn btn-primary" style="margin-top:20px; display:inline-flex;">
      🏠 Kembali ke Beranda
    </a>
  </div>
  <?php endif; ?>

</div>
</div>

<script>
function previewFile(input) {
  const file = input.files[0];
  if (!file) return;
  const icon = document.getElementById('dropIcon');
  const text = document.getElementById('dropText');
  icon.textContent = '✅';
  text.textContent = file.name;
  if (file.type.startsWith('image/')) {
    const reader = new FileReader();
    reader.onload = e => {
      const prev = document.getElementById('preview');
      document.getElementById('previewImg').src = e.target.result;
      prev.style.display = 'block';
    };
    reader.readAsDataURL(file);
  }
}
</script>
</body>
</html>
