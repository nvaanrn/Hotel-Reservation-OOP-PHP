<?php
session_start();
require_once __DIR__ . '/autoload.php';
use App\Controller\ReservationController;

if (!isset($_SESSION['user'])) {
    header('Location: login.php?redirect=pesanan.php');
    exit;
}

$username = $_SESSION['user'];

// Get user info
$usersFile = __DIR__ . '/Storage/users.json';
$users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];
$currentUser = null;
foreach ($users as $u) {
    if ($u['username'] === $username) { $currentUser = $u; break; }
}
$userEmail = $currentUser['email'] ?? '';

// Load hotels for room info
$hotelsData = json_decode(file_get_contents(__DIR__ . '/Storage/hotels.json'), true) ?? [];
$roomMap = [];
foreach ($hotelsData as $hotel) {
    foreach ($hotel['rooms'] as $room) {
        $roomMap[$room['number']] = [
            'hotel_name' => $hotel['name'],
            'hotel_image'=> $hotel['image'],
            'city'       => $hotel['city'],
        ];
    }
}

// Load reservations
$controller = new ReservationController();
$controller->loadFromFile();
$allReservations = $controller->getReservations();

// Filter by user email
$myReservations = [];
foreach ($allReservations as $i => $r) {
    if ($r->getCustomer()->getEmail() === $userEmail) {
        $myReservations[] = ['index' => $i, 'r' => $r];
    }
}

// Handle cancel
if (isset($_GET['cancel'])) {
    $idx = (int)$_GET['cancel'];
    $controller->cancelReservation($idx);
    $controller->saveToFile();
    header('Location: pesanan.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Saya — Novaria Hotel Group</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/App/View/partials/navbar.php'; ?>

<!-- Page Header -->
<div class="page-header-banner">
  <h1 data-id="Pesanan Saya" data-en="My Orders">📋 Pesanan Saya</h1>
  <p data-id="Kelola semua reservasi hotel kamu di sini" data-en="Manage all your hotel reservations here">
    Kelola semua reservasi hotel kamu di sini
  </p>
</div>

<div class="container" style="padding-top:40px; padding-bottom:60px;">

  <!-- Stats Row -->
  <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; margin-bottom:32px;">
    <?php
    $totalOrders = count($myReservations);
    $paidOrders = 0; $totalSpent = 0;
    foreach ($myReservations as $item) {
      $r = $item['r'];
      if ($r->getBuktiPembayaran()) $paidOrders++;
      $ci = new DateTime($r->getCheckInDate());
      $co = new DateTime($r->getCheckOutDate());
      $nights = max(1, $ci->diff($co)->days);
      $totalSpent += $r->getRoom()->hitungTarif($nights);
    }
    ?>
    <div style="background:white; border-radius:16px; padding:20px; box-shadow:var(--shadow-sm); display:flex; align-items:center; gap:16px;">
      <div style="font-size:36px;">📦</div>
      <div>
        <div style="font-size:28px; font-weight:800; color:var(--primary);"><?= $totalOrders ?></div>
        <div style="font-size:13px; color:var(--text-muted);" data-id="Total Pesanan" data-en="Total Orders">Total Pesanan</div>
      </div>
    </div>
    <div style="background:white; border-radius:16px; padding:20px; box-shadow:var(--shadow-sm); display:flex; align-items:center; gap:16px;">
      <div style="font-size:36px;">✅</div>
      <div>
        <div style="font-size:28px; font-weight:800; color:var(--success);"><?= $paidOrders ?></div>
        <div style="font-size:13px; color:var(--text-muted);" data-id="Sudah Dibayar" data-en="Paid">Sudah Dibayar</div>
      </div>
    </div>
    <div style="background:white; border-radius:16px; padding:20px; box-shadow:var(--shadow-sm); display:flex; align-items:center; gap:16px;">
      <div style="font-size:36px;">💸</div>
      <div>
        <div style="font-size:22px; font-weight:800; color:var(--accent);">Rp<?= number_format($totalSpent, 0, ',', '.') ?></div>
        <div style="font-size:13px; color:var(--text-muted);" data-id="Total Pengeluaran" data-en="Total Spent">Total Pengeluaran</div>
      </div>
    </div>
  </div>

  <!-- Orders List -->
  <?php if (empty($myReservations)): ?>
  <div class="empty-state">
    <div class="empty-icon">🏨</div>
    <h3 data-id="Belum Ada Pesanan" data-en="No Orders Yet">Belum Ada Pesanan</h3>
    <p data-id="Kamu belum memiliki reservasi hotel. Yuk, temukan hotel impianmu!" data-en="You don't have any hotel reservations yet. Find your dream hotel now!">
      Kamu belum memiliki reservasi hotel. Yuk, temukan hotel impianmu!
    </p>
    <a href="index.php" class="btn btn-primary" style="margin-top:24px; display:inline-flex;">
      🔍 <span data-id="Cari Hotel" data-en="Search Hotels">Cari Hotel</span>
    </a>
  </div>
  <?php else: ?>
    <?php foreach ($myReservations as $item):
      $i = $item['index'];
      $r = $item['r'];
      $ci = new DateTime($r->getCheckInDate());
      $co = new DateTime($r->getCheckOutDate());
      $nights = max(1, $ci->diff($co)->days);
      $total = $r->getRoom()->hitungTarif($nights);
      $isPaid = (bool)$r->getBuktiPembayaran();
      $roomNum = $r->getRoom()->getRoomNumber();
      $hotelInfo = $roomMap[$roomNum] ?? ['hotel_name' => 'Hotel Novaria', 'hotel_image' => 'img/hotels/jakarta.png', 'city' => 'Indonesia'];
      $bookingId = 'NVR-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT) . '-' . date('Y');
    ?>
    <div class="order-card">
      <div class="order-card-header">
        <div>
          <div class="order-id">📋 ID: <?= $bookingId ?></div>
          <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">
            Metode: <?= htmlspecialchars($r->getPaymentMethod()) ?>
          </div>
        </div>
        <span class="order-status <?= $isPaid ? 'status-paid' : 'status-waiting' ?>">
          <?= $isPaid ? '✅ Lunas' : '⏳ Menunggu Pembayaran' ?>
        </span>
      </div>
      <div class="order-card-body">
        <img class="order-img"
             src="<?= htmlspecialchars($hotelInfo['hotel_image']) ?>"
             alt="Hotel"
             onerror="this.src='img/novaria.png'">
        <div class="order-details">
          <div class="order-hotel-name"><?= htmlspecialchars($hotelInfo['hotel_name']) ?></div>
          <div class="order-room-type">🛏 Kamar <?= htmlspecialchars($r->getRoom()->getType()) ?> (#<?= $roomNum ?>)</div>
          <div class="order-dates">
            <div>
              <span style="font-weight:600; font-size:12px; text-transform:uppercase; color:var(--text-muted);">Check-in</span><br>
              <span style="font-weight:700; color:var(--text);"><?= $ci->format('d M Y') ?></span>
            </div>
            <div style="font-size:20px; color:var(--gray-400);">→</div>
            <div>
              <span style="font-weight:600; font-size:12px; text-transform:uppercase; color:var(--text-muted);">Check-out</span><br>
              <span style="font-weight:700; color:var(--text);"><?= $co->format('d M Y') ?></span>
            </div>
            <div>
              <span style="font-weight:600; font-size:12px; text-transform:uppercase; color:var(--text-muted);">Durasi</span><br>
              <span style="font-weight:700; color:var(--text);"><?= $nights ?> malam</span>
            </div>
          </div>
        </div>
      </div>
      <div class="order-card-footer">
        <div>
          <div style="font-size:12px; color:var(--text-muted); margin-bottom:2px;" data-id="Total Pembayaran" data-en="Total Payment">Total Pembayaran</div>
          <div class="order-total">Rp<?= number_format($total, 0, ',', '.') ?></div>
        </div>
        <div style="display:flex; gap:10px; align-items:center;">
          <?php if (!$isPaid): ?>
          <a href="upload_bukti.php" class="btn btn-primary" style="padding:10px 18px; font-size:13px;">
            📤 <span data-id="Upload Bukti" data-en="Upload Proof">Upload Bukti</span>
          </a>
          <?php else: ?>
          <a href="bukti/<?= $r->getBuktiPembayaran() ?>" target="_blank"
             class="btn btn-outline" style="padding:10px 18px; font-size:13px;">
            👁 <span data-id="Lihat Bukti" data-en="View Proof">Lihat Bukti</span>
          </a>
          <?php endif; ?>
          <a href="pesanan.php?cancel=<?= $i ?>"
             class="btn btn-danger" style="padding:10px 18px; font-size:13px;"
             onclick="return confirm('Batalkan reservasi ini? Tindakan ini tidak dapat diurungkan.')">
            ✕ <span data-id="Batalkan" data-en="Cancel">Batalkan</span>
          </a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<footer class="footer" style="padding-top:32px;">
  <div class="container">
    <div class="footer-bottom" style="border-top:none; padding-top:0;">
      <span>© 2025 Novaria Hotel Group</span>
      <a href="index.php">← Kembali ke Beranda</a>
    </div>
  </div>
</footer>
</body>
</html>
