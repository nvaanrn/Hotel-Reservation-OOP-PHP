<?php
session_start();
require_once __DIR__ . '/autoload.php';

use App\Controller\ReservationController;
use App\Model\Customer;
use App\Model\Reservation;
use App\Model\RoomFactory;

// ── Load hotel ──
$hotelId    = (int)($_GET['id'] ?? 0);
$hotelsFile = __DIR__ . '/Storage/hotels.json';
$hotels     = file_exists($hotelsFile) ? json_decode(file_get_contents($hotelsFile), true) : [];
$hotel      = null;
foreach ($hotels as $h) { if ($h['id'] === $hotelId) { $hotel = $h; break; } }
if (!$hotel) { header('Location: index.php'); exit; }

// ── Booked rooms ──
$controller = new ReservationController();
$controller->loadFromFile();
$booked = [];
foreach ($controller->getReservations() as $rv) { $booked[] = $rv->getRoom()->getRoomNumber(); }

// ── Handle POST: reservation ──
$formError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserve_submit'])) {
    $roomNum  = (int)($_POST['room_number'] ?? 0);
    $roomType = $_POST['room_type'] ?? '';
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $checkin  = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';
    $adults   = max(1, (int)($_POST['adults'] ?? 1));
    $children = max(0, (int)($_POST['children'] ?? 0));
    $payment  = $_POST['payment'] ?? '';

    if (!$name || !$email || !$phone || !$checkin || !$checkout || !$payment) {
        $formError = 'Semua field wajib diisi.';
    } elseif ($checkin >= $checkout) {
        $formError = 'Tanggal check-out harus setelah check-in.';
    } elseif (in_array($roomNum, $booked)) {
        $formError = 'Kamar ini sudah dipesan tamu lain.';
    } else {
        try {
            $room = RoomFactory::create($roomType, $roomNum);
            $customer = new Customer($name, $email, $phone);
            $reservation = new Reservation($customer, $room, $checkin, $checkout, $payment);
            $controller->addReservation($reservation);
            $controller->saveToFile();
            $_SESSION['last_reservation_index'] = count($controller->getReservations()) - 1;
            header('Location: upload_bukti.php');
            exit;
        } catch (\Exception $e) {
            $formError = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}

// Pre-fill from sessionStorage (passed via GET after JS sets it)
$preCheckin  = $_GET['checkin']  ?? '';
$preCheckout = $_GET['checkout'] ?? '';
$preAdults   = max(1, (int)($_GET['adults'] ?? 1));
$preChildren = max(0, (int)($_GET['children'] ?? 0));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($hotel['name']) ?> — <?= htmlspecialchars($hotel['tagline']) ?> | Novaria Hotel Group">
  <title><?= htmlspecialchars($hotel['name']) ?> — Novaria Hotel Group</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include __DIR__ . '/App/View/partials/navbar.php'; ?>

<!-- ==============================
     HOTEL HERO
     ============================== -->
<div class="hotel-hero">
  <img src="<?= htmlspecialchars($hotel['image']) ?>"
       alt="<?= htmlspecialchars($hotel['name']) ?>"
       onerror="this.src='img/logo.png'">
  <div class="hotel-hero-overlay"></div>
  <div class="hotel-hero-content">
    <div style="max-width:1280px; margin:0 auto;">
      <a href="index.php" class="btn-back" style="display:inline-flex; margin-bottom:16px;">
        ← <span data-id="Kembali ke Semua Hotel" data-en="Back to All Hotels">Kembali ke Semua Hotel</span>
      </a>
      <div class="hero-tag" data-id="HOTEL NOVARIA" data-en="NOVARIA HOTEL">HOTEL NOVARIA</div>
      <h1><?= htmlspecialchars($hotel['name']) ?></h1>
      <div class="hotel-hero-meta">
        <div class="meta-item">📍 <?= htmlspecialchars($hotel['location']) ?></div>
        <div class="meta-item">
          <span style="color:#FFD700;"><?= str_repeat('★', $hotel['star']) ?></span>
          <?= $hotel['star'] ?> Bintang
        </div>
        <div class="meta-item">⭐ <?= $hotel['rating'] ?> (<?= number_format($hotel['reviews']) ?> ulasan)</div>
        <div class="meta-item" style="font-family:var(--font-display); font-style:italic; opacity:0.8;">
          "<?= htmlspecialchars($hotel['tagline']) ?>"
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ==============================
     HOTEL INFO BAR
     ============================== -->
<div class="hotel-info-bar">
  <div class="info-bar-amenities">
    <?php foreach ($hotel['amenities'] as $a): ?>
    <span class="info-bar-amenity">✓ <?= htmlspecialchars($a) ?></span>
    <?php endforeach; ?>
  </div>
  <div class="info-bar-rating">
    <div class="big-rating"><?= $hotel['rating'] ?></div>
    <div class="rating-detail">
      <div class="rl">
        <?php
        if ($hotel['rating'] >= 4.9) echo 'Luar Biasa';
        elseif ($hotel['rating'] >= 4.7) echo 'Sangat Bagus';
        else echo 'Bagus';
        ?>
      </div>
      <div class="rc"><?= number_format($hotel['reviews']) ?> ulasan tamu</div>
    </div>
  </div>
</div>

<!-- ==============================
     HOTEL DESCRIPTION
     ============================== -->
<div style="background:white; padding:28px 40px; border-bottom:1px solid var(--gray-200);">
  <div style="max-width:1280px; margin:0 auto;">
    <div style="display:grid; grid-template-columns:1fr 300px; gap:40px; align-items:start;">
      <div>
        <h2 style="font-size:19px; font-weight:700; margin-bottom:12px; color:var(--text);">
          📖 <span data-id="Tentang Hotel" data-en="About This Hotel">Tentang Hotel</span>
        </h2>
        <p style="font-size:15px; color:var(--gray-600); line-height:1.8;">
          <?= htmlspecialchars($hotel['description']) ?>
        </p>
      </div>
      <div style="background:var(--primary-light); border-radius:var(--radius-md); padding:20px; border-left:4px solid var(--primary);">
        <div style="font-size:12px; font-weight:700; color:var(--primary); letter-spacing:0.5px; margin-bottom:10px;">
          💰 <span data-id="HARGA MULAI" data-en="PRICE FROM">HARGA MULAI</span>
        </div>
        <div style="font-size:28px; font-weight:900; color:var(--primary);">
          Rp<?= number_format($hotel['price_start'], 0, ',', '.') ?>
        </div>
        <div style="font-size:13px; color:var(--text-muted);" data-id="per malam per kamar" data-en="per night per room">per malam per kamar</div>
        <a href="#rooms" class="btn btn-primary" style="margin-top:16px; width:100%; justify-content:center;">
          🛏 <span data-id="Pilih Kamar" data-en="Choose Room">Pilih Kamar</span>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- ==============================
     ROOMS SECTION
     ============================== -->
<section class="rooms-section" id="rooms">
  <div class="container">
    <div class="section-header" style="margin-bottom:28px;">
      <div>
        <h2 class="section-title" data-id="Kamar Tersedia" data-en="Available Rooms">Kamar <span data-id="Tersedia" data-en="Available">Tersedia</span></h2>
        <p class="section-sub" data-id="Pilih tipe kamar yang paling sesuai dengan kebutuhanmu" data-en="Choose the room type that suits you best">
          Pilih tipe kamar yang paling sesuai dengan kebutuhanmu
        </p>
      </div>
      <div style="font-size:13px; color:var(--text-muted);">
        <?php $availCount = count(array_filter($hotel['rooms'], fn($r) => !in_array($r['number'], $booked))); ?>
        <?= $availCount ?> / <?= count($hotel['rooms']) ?> kamar tersedia
      </div>
    </div>

    <?php if ($formError): ?>
    <div class="auth-error" style="margin-bottom:24px; max-width:640px;">❌ <?= htmlspecialchars($formError) ?></div>
    <?php endif; ?>

    <div class="rooms-grid">
      <?php foreach ($hotel['rooms'] as $room): ?>
      <?php $isBooked = in_array($room['number'], $booked); ?>
      <div class="room-card<?= $isBooked ? ' booked' : '' ?>">
        <div class="room-img-wrap">
          <img src="<?= htmlspecialchars($room['image']) ?>"
               alt="Kamar <?= htmlspecialchars($room['type']) ?>"
               loading="lazy"
               onerror="this.src='img/standart.jpg'">
          <span class="room-type-badge"><?= htmlspecialchars($room['type']) ?></span>
          <?php if ($isBooked): ?>
          <div class="booked-badge">
            <span data-id="Tidak Tersedia" data-en="Not Available">Tidak Tersedia</span>
          </div>
          <?php endif; ?>
        </div>
        <div class="room-info">
          <h3 class="room-name" data-id="Kamar <?= $room['type'] ?>" data-en="<?= $room['type'] ?> Room">Kamar <?= htmlspecialchars($room['type']) ?></h3>
          <div class="room-meta">
            <span class="room-meta-item">👥 Maks <?= $room['capacity'] ?> orang</span>
            <span class="room-meta-item">📐 <?= htmlspecialchars($room['size']) ?></span>
            <span class="room-meta-item">🛏 <?= htmlspecialchars($room['bed']) ?></span>
          </div>
          <p class="room-desc"><?= htmlspecialchars($room['description']) ?></p>
          <div class="room-amenities">
            <?php foreach ($room['amenities'] as $a): ?>
            <span class="room-amenity">✓ <?= htmlspecialchars($a) ?></span>
            <?php endforeach; ?>
          </div>
          <div class="room-footer">
            <div>
              <div class="room-price-per" data-id="Harga per malam" data-en="Per night">Harga per malam</div>
              <div class="room-price">Rp<?= number_format($room['price'], 0, ',', '.') ?></div>
              <div class="room-price-night" data-id="/malam" data-en="/night">/malam</div>
            </div>
            <?php if (!$isBooked): ?>
            <button class="btn-book"
                    onclick="openModal(<?= $hotelId ?>, <?= $room['number'] ?>, '<?= addslashes($room['type']) ?>', <?= $room['price'] ?>, '<?= addslashes($room['image']) ?>')">
              🛎 <span data-id="Pesan Sekarang" data-en="Book Now">Pesan Sekarang</span>
            </button>
            <?php else: ?>
            <span style="color:var(--danger); font-weight:700; font-size:13px;" data-id="Kamar Penuh" data-en="Fully Booked">Kamar Penuh</span>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ==============================
     FOOTER (compact)
     ============================== -->
<footer class="footer" style="padding-top:32px;">
  <div class="container">
    <div class="footer-bottom" style="border-top:none; padding-top:0;">
      <span>© 2025 Novaria Hotel Group</span>
      <div style="display:flex; gap:16px;">
        <a href="index.php" data-id="← Cari Hotel Lain" data-en="← Find Other Hotels">← Cari Hotel Lain</a>
        <a href="hubungi.php" data-id="Hubungi Kami" data-en="Contact Us">Hubungi Kami</a>
      </div>
    </div>
  </div>
</footer>


<!-- ==============================
     RESERVATION MODAL
     ============================== -->
<div class="modal-overlay" id="reservationModal">
  <div class="modal-box">
    <div class="modal-header">
      <h2 class="modal-title" data-id="🏨 Konfirmasi Reservasi" data-en="🏨 Confirm Reservation">🏨 Konfirmasi Reservasi</h2>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>

    <!-- Summary -->
    <div class="modal-booking-summary" id="modalSummary">
      <img id="modalRoomImg" src="img/standart.jpg" alt="Room">
      <div class="summary-info">
        <div class="summary-hotel"><?= htmlspecialchars($hotel['name']) ?></div>
        <div class="summary-room" id="modalRoomName">—</div>
        <div class="summary-price"><span id="modalRoomPrice">Rp0</span><span id="modalPriceNote">/malam</span></div>
      </div>
    </div>

    <form class="modal-form" method="post" id="reservationForm">
      <input type="hidden" name="reserve_submit" value="1">
      <input type="hidden" name="hotel_id" value="<?= $hotelId ?>">
      <input type="hidden" name="room_number" id="hidRoomNumber">
      <input type="hidden" name="room_type" id="hidRoomType">

      <!-- Data Pemesan -->
      <div class="form-row">
        <div class="form-group">
          <label>👤 <span data-id="Nama Lengkap" data-en="Full Name">Nama Lengkap</span> <span class="required">*</span></label>
          <input class="form-input" type="text" name="name" id="formName" placeholder="Nama sesuai KTP" required
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>📞 <span data-id="No. HP" data-en="Phone">No. HP</span> <span class="required">*</span></label>
          <input class="form-input" type="tel" name="phone" id="formPhone" placeholder="08xx-xxxx-xxxx" required
                 value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>
      </div>
      <div class="form-group">
        <label>✉️ Email <span class="required">*</span></label>
        <input class="form-input" type="email" name="email" id="formEmail" placeholder="email@contoh.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <!-- Tanggal -->
      <div class="form-row">
        <div class="form-group">
          <label>📅 <span data-id="Check-in" data-en="Check-in">Check-in</span> <span class="required">*</span></label>
          <input class="form-input" type="date" name="checkin" id="formCheckin"
                 min="<?= date('Y-m-d') ?>" required onchange="updateTotal()">
        </div>
        <div class="form-group">
          <label>📅 <span data-id="Check-out" data-en="Check-out">Check-out</span> <span class="required">*</span></label>
          <input class="form-input" type="date" name="checkout" id="formCheckout"
                 min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required onchange="updateTotal()">
        </div>
      </div>

      <!-- Tamu -->
      <div class="guest-form-row">
        <div class="guest-counter-field">
          <label data-id="KAMAR" data-en="ROOMS">KAMAR</label>
          <div class="guest-counter-ctrl">
            <button type="button" class="gc-btn" onclick="modalCount('mRooms', -1, 1)">−</button>
            <span class="gc-num" id="mRooms">1</span>
            <button type="button" class="gc-btn" onclick="modalCount('mRooms', 1, 5)">+</button>
          </div>
          <input type="hidden" name="rooms" id="hidRooms" value="1">
        </div>
        <div class="guest-counter-field">
          <label data-id="DEWASA" data-en="ADULTS">DEWASA</label>
          <div class="guest-counter-ctrl">
            <button type="button" class="gc-btn" onclick="modalCount('mAdults', -1, 1)">−</button>
            <span class="gc-num" id="mAdults">1</span>
            <button type="button" class="gc-btn" onclick="modalCount('mAdults', 1, 10)">+</button>
          </div>
          <input type="hidden" name="adults" id="hidAdults" value="1">
        </div>
        <div class="guest-counter-field">
          <label data-id="ANAK" data-en="CHILDREN">ANAK</label>
          <div class="guest-counter-ctrl">
            <button type="button" class="gc-btn" onclick="modalCount('mChildren', -1, 0)">−</button>
            <span class="gc-num" id="mChildren">0</span>
            <button type="button" class="gc-btn" onclick="modalCount('mChildren', 1, 6)">+</button>
          </div>
          <input type="hidden" name="children" id="hidChildren" value="0">
        </div>
      </div>

      <!-- Pembayaran -->
      <div class="form-group" style="margin-bottom:10px;">
        <label>💳 <span data-id="Metode Pembayaran" data-en="Payment Method">Metode Pembayaran</span> <span class="required">*</span></label>
      </div>
      <div class="payment-grid">
        <div><input type="radio" name="payment" id="pay1" value="Transfer Bank" class="payment-option" checked><label for="pay1" class="payment-label"><span class="pay-icon">🏦</span><span class="pay-name">Transfer Bank</span></label></div>
        <div><input type="radio" name="payment" id="pay2" value="OVO" class="payment-option"><label for="pay2" class="payment-label"><span class="pay-icon">💜</span><span class="pay-name">OVO</span></label></div>
        <div><input type="radio" name="payment" id="pay3" value="DANA" class="payment-option"><label for="pay3" class="payment-label"><span class="pay-icon">💙</span><span class="pay-name">DANA</span></label></div>
        <div><input type="radio" name="payment" id="pay4" value="Gopay" class="payment-option"><label for="pay4" class="payment-label"><span class="pay-icon">💚</span><span class="pay-name">GoPay</span></label></div>
        <div><input type="radio" name="payment" id="pay5" value="ShopeePay" class="payment-option"><label for="pay5" class="payment-label"><span class="pay-icon">🧡</span><span class="pay-name">ShopeePay</span></label></div>
        <div><input type="radio" name="payment" id="pay6" value="Bayar di Tempat" class="payment-option"><label for="pay6" class="payment-label"><span class="pay-icon">💵</span><span class="pay-name" data-id="Bayar di Tempat" data-en="Pay on Site">Bayar di Tempat</span></label></div>
      </div>

      <!-- Total -->
      <div class="total-estimate">
        <div class="total-row"><span data-id="Harga per malam" data-en="Per night">Harga per malam</span><span id="totalPerMalam">—</span></div>
        <div class="total-row"><span data-id="Durasi" data-en="Duration">Durasi</span><span id="totalMalam">—</span></div>
        <div class="total-row"><span data-id="Pajak & Layanan (10%)" data-en="Tax & Service (10%)">Pajak & Layanan (10%)</span><span id="totalTax">—</span></div>
        <div class="total-row total-final"><span data-id="Total Estimasi" data-en="Estimated Total">Total Estimasi</span><span id="totalFinal" style="color:var(--primary)">—</span></div>
      </div>

      <button type="submit" class="btn-confirm">
        🏨 <span data-id="Konfirmasi Reservasi" data-en="Confirm Reservation">Konfirmasi Reservasi</span>
      </button>
    </form>
  </div>
</div>

<script>
const hotelsData  = <?= json_encode($hotels, JSON_UNESCAPED_UNICODE) ?>;
const bookedRooms = <?= json_encode($booked) ?>;
let selectedRoomPrice = 0;

// ── Open Modal ──
function openModal(hotelId, roomNum, roomType, roomPrice, roomImg) {
  selectedRoomPrice = roomPrice;
  document.getElementById('hidRoomNumber').value = roomNum;
  document.getElementById('hidRoomType').value   = roomType;
  document.getElementById('modalRoomImg').src     = roomImg || 'img/standart.jpg';
  document.getElementById('modalRoomImg').onerror = function(){ this.src = 'img/standart.jpg'; };
  document.getElementById('modalRoomName').textContent  = 'Kamar ' + roomType + ' #' + roomNum;
  document.getElementById('modalRoomPrice').textContent = 'Rp' + parseInt(roomPrice).toLocaleString('id');

  // Pre-fill dates from sessionStorage if available
  const ci = sessionStorage.getItem('checkin');
  const co = sessionStorage.getItem('checkout');
  const adults = sessionStorage.getItem('adults') || 1;
  const children = sessionStorage.getItem('children') || 0;
  if (ci) document.getElementById('formCheckin').value = ci;
  if (co) document.getElementById('formCheckout').value = co;
  document.getElementById('mAdults').textContent = adults;
  document.getElementById('hidAdults').value = adults;
  document.getElementById('mChildren').textContent = children;
  document.getElementById('hidChildren').value = children;

  updateTotal();
  document.getElementById('reservationModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  document.getElementById('reservationModal').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('reservationModal').addEventListener('click', function(e){ if (e.target === this) closeModal(); });

// ── Update Total ──
function updateTotal() {
  const ci = document.getElementById('formCheckin').value;
  const co = document.getElementById('formCheckout').value;
  if (!ci || !co || ci >= co) {
    ['totalPerMalam','totalMalam','totalTax','totalFinal'].forEach(id => { const el = document.getElementById(id); if(el) el.textContent = '—'; });
    return;
  }
  const nights   = Math.max(1, Math.round((new Date(co) - new Date(ci)) / 86400000));
  const subtotal = selectedRoomPrice * nights;
  const tax      = Math.round(subtotal * 0.10);
  const total    = subtotal + tax;
  document.getElementById('totalPerMalam').textContent = 'Rp' + parseInt(selectedRoomPrice).toLocaleString('id');
  document.getElementById('totalMalam').textContent    = nights + ' malam';
  document.getElementById('totalTax').textContent      = 'Rp' + tax.toLocaleString('id');
  document.getElementById('totalFinal').textContent    = 'Rp' + total.toLocaleString('id');
}

// ── Modal Guest Counter ──
function modalCount(elId, delta, min) {
  const el = document.getElementById(elId);
  const hidMap = { mRooms:'hidRooms', mAdults:'hidAdults', mChildren:'hidChildren' };
  const val = Math.max(min, parseInt(el.textContent) + delta);
  el.textContent = val;
  if (hidMap[elId]) document.getElementById(hidMap[elId]).value = val;
}

// ── Date sync ──
document.getElementById('formCheckin').addEventListener('change', function() {
  const co = document.getElementById('formCheckout');
  if (!co.value || co.value <= this.value) {
    const next = new Date(this.value); next.setDate(next.getDate() + 1);
    co.value = next.toISOString().split('T')[0];
    co.min = co.value;
  }
  updateTotal();
});

<?php if ($formError): ?>
// Reopen modal on form error
window.addEventListener('load', () => {
  const num  = '<?= (int)($_POST['room_number'] ?? 0) ?>';
  const type = '<?= htmlspecialchars(addslashes($_POST['room_type'] ?? '')) ?>';
  if (num && type) {
    const hotel = hotelsData.find(h => h.id === <?= $hotelId ?>);
    if (hotel) {
      const room = hotel.rooms.find(r => r.number == num);
      if (room) openModal(hotel.id, room.number, room.type, room.price, room.image);
    }
  }
});
<?php endif; ?>
</script>
</body>
</html>
