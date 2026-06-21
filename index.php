<?php
session_start();
require_once __DIR__ . '/autoload.php';

$hotelsFile = __DIR__ . '/Storage/hotels.json';
$hotels = file_exists($hotelsFile) ? json_decode(file_get_contents($hotelsFile), true) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Novaria Hotel Group — Pesan kamar hotel terbaik di Jakarta, Bali, Bandung, Surabaya dengan harga terjangkau dan pelayanan bintang lima.">
  <title>Novaria Hotel Group — Temukan Hotel Impianmu</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include __DIR__ . '/App/View/partials/navbar.php'; ?>

<!-- ==============================
     HERO SECTION
     ============================== -->
<section class="hero-section" id="hero">
  <div class="hero-bg" style="background-image: url('img/hotels/hero.png');"></div>
  <div class="hero-overlay"></div>

  <div class="hero-content">
    <h1 class="hero-title">
      <span data-id="Temukan Hotel" data-en="Find Your">Temukan Hotel</span><br>
      <span class="accent" data-id="Impian Kamu" data-en="Dream Hotel">Impian Kamu</span>
    </h1>

    <p class="hero-subtitle" data-id="Ribuan pilihan akomodasi premium di seluruh Indonesia dengan harga terbaik. Pesan sekarang, bayar lebih hemat!" data-en="Thousands of premium accommodations across Indonesia at the best prices. Book now, save more!">
      Ribuan pilihan akomodasi premium di seluruh Indonesia dengan harga terbaik.<br>
      Pesan sekarang, bayar lebih hemat!
    </p>

    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-num">4+</div>
        <div class="stat-label" data-id="Kota" data-en="Cities">Kota</div>
      </div>
      <div class="hero-divider"></div>
      <div class="stat-item">
        <div class="stat-num">12.4K</div>
        <div class="stat-label" data-id="Tamu Puas" data-en="Happy Guests">Tamu Puas</div>
      </div>
      <div class="hero-divider"></div>
      <div class="stat-item">
        <div class="stat-num">4.8★</div>
        <div class="stat-label" data-id="Rating" data-en="Rating">Rating</div>
      </div>
      <div class="hero-divider"></div>
      <div class="stat-item">
        <div class="stat-num">24/7</div>
        <div class="stat-label" data-id="Layanan" data-en="Service">Layanan</div>
      </div>
    </div>

    <!-- ── SEARCH BOX — CLEAN & FIXED ── -->
    <div class="search-box">
      <div class="search-row">

        <!-- Location -->
        <div class="sfield sfield-location" id="locField">
          <label data-id="📍 TUJUAN" data-en="📍 DESTINATION">📍 TUJUAN</label>
          <input type="text" id="searchInput" class="sfield-input"
                 placeholder="Cari kota atau nama hotel..."
                 data-placeholder-id="Cari kota atau hotel..."
                 data-placeholder-en="Search city or hotel..."
                 autocomplete="off"
                 oninput="handleSearch(this.value)"
                 onfocus="this.parentElement.classList.add('focused')">
          <div class="search-suggestions" id="searchSuggestions"></div>
        </div>

        <!-- Check-in -->
        <div class="sfield">
          <label data-id="📅 CHECK-IN" data-en="📅 CHECK-IN">📅 CHECK-IN</label>
          <input type="date" id="searchCheckin" class="sfield-input" min="<?= date('Y-m-d') ?>">
        </div>

        <!-- Check-out -->
        <div class="sfield">
          <label data-id="📅 CHECK-OUT" data-en="📅 CHECK-OUT">📅 CHECK-OUT</label>
          <input type="date" id="searchCheckout" class="sfield-input" min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
        </div>

        <!-- Guests -->
        <div class="sfield sfield-guest" id="guestField" onclick="toggleGuestPicker(event)">
          <label data-id="👥 TAMU" data-en="👥 GUESTS">👥 TAMU</label>
          <div class="sfield-val" id="guestDisplay">2 Dewasa</div>
          <div class="sfield-val-sub" id="guestSub">1 Kamar, 0 Anak</div>
          <div class="guest-picker" id="guestPicker" onclick="event.stopPropagation()">
            <div class="guest-row">
              <div class="guest-info"><div class="guest-type" data-id="Kamar" data-en="Rooms">Kamar</div><div class="guest-hint" data-id="Jumlah kamar" data-en="Rooms count">Jumlah kamar</div></div>
              <div class="guest-counter">
                <button class="counter-btn" onclick="changeCount('rooms', -1)">−</button>
                <span class="counter-num" id="countRooms">1</span>
                <button class="counter-btn" onclick="changeCount('rooms', 1)">+</button>
              </div>
            </div>
            <div class="guest-row">
              <div class="guest-info"><div class="guest-type" data-id="Dewasa" data-en="Adults">Dewasa</div><div class="guest-hint" data-id="≥ 12 tahun" data-en="Age ≥ 12">≥ 12 tahun</div></div>
              <div class="guest-counter">
                <button class="counter-btn" onclick="changeCount('adults', -1)">−</button>
                <span class="counter-num" id="countAdults">2</span>
                <button class="counter-btn" onclick="changeCount('adults', 1)">+</button>
              </div>
            </div>
            <div class="guest-row">
              <div class="guest-info"><div class="guest-type" data-id="Anak-anak" data-en="Children">Anak-anak</div><div class="guest-hint" data-id="2–11 tahun" data-en="Age 2–11">2–11 tahun</div></div>
              <div class="guest-counter">
                <button class="counter-btn" id="childMinus" onclick="changeCount('children', -1)" disabled>−</button>
                <span class="counter-num" id="countChildren">0</span>
                <button class="counter-btn" onclick="changeCount('children', 1)">+</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Search Button -->
        <button class="btn-search" onclick="doSearch()">
          <span class="search-icon">🔍</span>
          <span data-id="Cari" data-en="Search">Cari</span>
        </button>

      </div>
    </div>
    <!-- /search-box -->
  </div>

  <div class="scroll-indicator">
    <div class="scroll-dot"></div>
    <span data-id="SCROLL" data-en="SCROLL">SCROLL</span>
  </div>
</section>


<!-- ==============================
     FILTER CHIPS
     ============================== -->
<section class="filter-section" id="filterSection">
  <div class="container">
    <div class="filter-scroll">
      <button class="filter-chip active" data-city="all" onclick="filterCity('all', this)">
        <span class="chip-icon">🌏</span>
        <span data-id="Semua Kota" data-en="All Cities">Semua Kota</span>
      </button>
      <?php
      $cityIcons = ['Jakarta' => '🏙️', 'Bali' => '🌴', 'Bandung' => '🌿', 'Surabaya' => '⚓'];
      foreach ($hotels as $hotel):
        $icon = $cityIcons[$hotel['city']] ?? '🏨';
      ?>
      <button class="filter-chip" data-city="<?= $hotel['city'] ?>" onclick="filterCity('<?= $hotel['city'] ?>', this)">
        <span class="chip-icon"><?= $icon ?></span>
        <span><?= htmlspecialchars($hotel['city']) ?></span>
      </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ==============================
     HOTELS GRID
     ============================== -->
<section class="section" id="hotelsSection" style="background:var(--gray-100);">
  <div class="container">
    <div class="section-header">
      <div>
        <h2 class="section-title">
          Hotel <span data-id="Pilihan" data-en="Featured">Pilihan</span>
        </h2>
        <p class="section-sub" data-id="Temukan akomodasi terbaik untuk perjalananmu" data-en="Find the best accommodation for your trip">
          Temukan akomodasi terbaik untuk perjalananmu
        </p>
      </div>
      <div style="font-size:13px; color:var(--text-muted);" id="resultCount">
        <?= count($hotels) ?> hotel tersedia
      </div>
    </div>

    <div class="hotels-grid" id="hotelsGrid">
      <?php foreach ($hotels as $hotel): ?>
      <div class="hotel-card"
           data-city="<?= htmlspecialchars($hotel['city']) ?>"
           data-hotel-id="<?= $hotel['id'] ?>">

        <div class="hotel-img-wrap">
          <img src="<?= htmlspecialchars($hotel['image']) ?>"
               alt="<?= htmlspecialchars($hotel['name']) ?>"
               loading="lazy"
               onerror="this.src='img/logo.png'">
          <span class="hotel-badge"><?= $hotel['star'] ?>★</span>
          <button class="hotel-fav" onclick="event.stopPropagation(); toggleFav(this)" title="Simpan">🤍</button>
        </div>

        <div class="hotel-info">
          <h3 class="hotel-name"><?= htmlspecialchars($hotel['name']) ?></h3>
          <div class="hotel-location">📍 <?= htmlspecialchars($hotel['location']) ?></div>

          <div class="hotel-rating">
            <span class="rating-score"><?= $hotel['rating'] ?></span>
            <span class="rating-label">
              <?php
              if ($hotel['rating'] >= 4.9) echo 'Luar Biasa';
              elseif ($hotel['rating'] >= 4.7) echo 'Sangat Bagus';
              else echo 'Bagus';
              ?>
            </span>
            <span class="rating-count"><?= number_format($hotel['reviews']) ?> ulasan</span>
            <span class="hotel-stars"><?= str_repeat('★', $hotel['star']) ?><?= str_repeat('☆', 5 - $hotel['star']) ?></span>
          </div>

          <p class="hotel-desc"><?= htmlspecialchars($hotel['description']) ?></p>

          <div class="hotel-amenities">
            <?php foreach (array_slice($hotel['amenities'], 0, 3) as $a): ?>
            <span class="amenity-tag">✓ <?= htmlspecialchars($a) ?></span>
            <?php endforeach; ?>
            <?php if (count($hotel['amenities']) > 3): ?>
            <span class="amenity-tag">+<?= count($hotel['amenities']) - 3 ?> lagi</span>
            <?php endif; ?>
          </div>

          <div class="hotel-footer">
            <div>
              <div class="hotel-price-label" data-id="Mulai dari" data-en="Starting from">Mulai dari</div>
              <div class="hotel-price">Rp<?= number_format($hotel['price_start'], 0, ',', '.') ?></div>
              <div class="hotel-price-suffix" data-id="/malam" data-en="/night">/malam</div>
            </div>
            <a href="hotel_detail.php?id=<?= $hotel['id'] ?>"
               class="btn-view-rooms"
               onclick="saveSearchToSession()">
              🛏 <span data-id="Lihat Kamar" data-en="View Rooms">Lihat Kamar</span>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div id="noResult" style="display:none; text-align:center; padding:60px 20px;">
      <div style="font-size:60px; margin-bottom:16px;">🔍</div>
      <h3 style="font-size:20px; font-weight:700; margin-bottom:8px;" data-id="Hotel tidak ditemukan" data-en="No hotels found">Hotel tidak ditemukan</h3>
      <p style="color:var(--text-muted);" data-id="Coba kata kunci lain atau pilih kota yang berbeda." data-en="Try different keywords or select a different city.">Coba kata kunci lain atau pilih kota yang berbeda.</p>
      <button onclick="filterCity('all', document.querySelector('.filter-chip[data-city=all]'))" class="btn btn-primary" style="margin-top:20px;">
        ← Tampilkan Semua
      </button>
    </div>
  </div>
</section>


<!-- ==============================
     WHY NOVARIA
     ============================== -->
<section class="section features-section">
  <div class="container">
    <div style="text-align:center; margin-bottom:40px;">
      <h2 class="section-title" data-id="Kenapa Pilih Novaria?" data-en="Why Choose Novaria?">Kenapa Pilih <span>Novaria?</span></h2>
      <p class="section-sub" data-id="Pengalaman menginap terbaik dengan jaminan kepuasan" data-en="Best stay experience with satisfaction guarantee">
        Pengalaman menginap terbaik dengan jaminan kepuasan
      </p>
    </div>
    <div class="features-grid">
      <div class="feature-card animate-fade-up delay-1">
        <div class="feature-icon">🔒</div>
        <h3 class="feature-title" data-id="Pembayaran Aman" data-en="Secure Payment">Pembayaran Aman</h3>
        <p class="feature-desc" data-id="Transaksi terenkripsi SSL 256-bit, mendukung semua metode pembayaran populer." data-en="SSL 256-bit encrypted transactions, supporting all popular payment methods.">Transaksi terenkripsi SSL, mendukung semua metode pembayaran populer.</p>
      </div>
      <div class="feature-card animate-fade-up delay-2">
        <div class="feature-icon">💰</div>
        <h3 class="feature-title" data-id="Harga Terjamin" data-en="Best Price Guarantee">Harga Terjamin</h3>
        <p class="feature-desc" data-id="Kami menjamin harga terbaik. Temukan harga lebih murah? Kami selisihkan!" data-en="We guarantee the best price. Found cheaper? We'll match it!">Kami menjamin harga terbaik. Temukan harga lebih murah? Kami selisihkan!</p>
      </div>
      <div class="feature-card animate-fade-up delay-3">
        <div class="feature-icon">📱</div>
        <h3 class="feature-title" data-id="Pesan Mudah" data-en="Easy Booking">Pesan Mudah</h3>
        <p class="feature-desc" data-id="Reservasi selesai dalam hitungan menit, konfirmasi instan via email." data-en="Reservation done in minutes, instant confirmation via email.">Reservasi selesai dalam hitungan menit, konfirmasi instan via email.</p>
      </div>
      <div class="feature-card animate-fade-up delay-4">
        <div class="feature-icon">🎧</div>
        <h3 class="feature-title" data-id="Dukungan 24 Jam" data-en="24/7 Support">Dukungan 24 Jam</h3>
        <p class="feature-desc" data-id="Tim customer service siap membantu kapan saja dan di mana saja." data-en="Customer service team ready to help anytime, anywhere.">Tim customer service siap membantu kapan saja dan di mana saja.</p>
      </div>
    </div>
  </div>
</section>


<!-- ==============================
     FOOTER
     ============================== -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">
          <div class="brand-name-f">🏨 Novaria Hotel Group</div>
        </div>
        <p class="footer-desc">
          Platform booking hotel terpercaya di Indonesia. Ribuan pilihan akomodasi premium dari Sabang sampai Merauke.
        </p>
        <div class="social-links">
          <a class="social-link" href="#" title="Instagram">📸</a>
          <a class="social-link" href="#" title="Facebook">👥</a>
          <a class="social-link" href="#" title="Twitter">🐦</a>
          <a class="social-link" href="#" title="YouTube">▶️</a>
        </div>
      </div>
      <div class="footer-col">
        <h4 data-id="Layanan" data-en="Services">Layanan</h4>
        <ul>
          <li><a href="index.php" data-id="Cari Hotel" data-en="Search Hotels">Cari Hotel</a></li>
          <li><a href="pesanan.php" data-id="Pesanan Saya" data-en="My Bookings">Pesanan Saya</a></li>
          <li><a href="#" data-id="Promo Spesial" data-en="Special Promos">Promo Spesial</a></li>
          <li><a href="#" data-id="Program Loyalitas" data-en="Loyalty Program">Program Loyalitas</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4 data-id="Perusahaan" data-en="Company">Perusahaan</h4>
        <ul>
          <li><a href="#" data-id="Tentang Kami" data-en="About Us">Tentang Kami</a></li>
          <li><a href="hubungi.php" data-id="Hubungi Kami" data-en="Contact Us">Hubungi Kami</a></li>
          <li><a href="#" data-id="Karir" data-en="Careers">Karir</a></li>
          <li><a href="#" data-id="Blog Travel" data-en="Travel Blog">Blog Travel</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4 data-id="Kontak" data-en="Contact">Kontak</h4>
        <div class="footer-contact-item"><span class="contact-icon">📞</span><span>+62 21 1234 5678</span></div>
        <div class="footer-contact-item"><span class="contact-icon">✉️</span><span>hello@novaria.id</span></div>
        <div class="footer-contact-item"><span class="contact-icon">📍</span><span>Jl. Sudirman No. 45, Jakarta Pusat</span></div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2025 Novaria Hotel Group. <span data-id="Hak cipta dilindungi." data-en="All rights reserved.">Hak cipta dilindungi.</span></span>
      <span>
        <a href="#" data-id="Kebijakan Privasi" data-en="Privacy Policy">Kebijakan Privasi</a> ·
        <a href="#" data-id="Syarat & Ketentuan" data-en="Terms & Conditions">Syarat & Ketentuan</a>
      </span>
    </div>
  </div>
</footer>

<script>
const hotelsData = <?= json_encode($hotels, JSON_UNESCAPED_UNICODE) ?>;

// ── Search suggestions ──
function handleSearch(val) {
  const box = document.getElementById('searchSuggestions');
  if (!val.trim()) { box.classList.remove('show'); return; }
  const q = val.toLowerCase();
  const matches = hotelsData.filter(h =>
    h.name.toLowerCase().includes(q) || h.city.toLowerCase().includes(q) || h.location.toLowerCase().includes(q)
  );
  if (!matches.length) { box.classList.remove('show'); return; }
  box.innerHTML = matches.slice(0,5).map(h =>
    `<div class="suggestion-item" onclick="goToHotel(${h.id}, '${h.city}')">
       <div class="suggestion-icon">🏨</div>
       <div class="suggestion-text">
         <div class="city-name">${h.name}</div>
         <div class="hotel-name">${h.city} · Mulai Rp${parseInt(h.price_start).toLocaleString('id')}/malam</div>
       </div>
     </div>`
  ).join('');
  box.classList.add('show');
}
function goToHotel(id, city) {
  document.getElementById('searchSuggestions').classList.remove('show');
  window.location.href = 'hotel_detail.php?id=' + id;
}
document.addEventListener('click', e => { if (!e.target.closest('#locField')) document.getElementById('searchSuggestions').classList.remove('show'); });

// ── Guest picker ──
let gCounts = { rooms: 1, adults: 2, children: 0 };
function toggleGuestPicker(e) {
  e.stopPropagation();
  const field = document.getElementById('guestField');
  field.classList.toggle('open');
}
document.addEventListener('click', e => { if (!e.target.closest('#guestField')) document.getElementById('guestField').classList.remove('open'); });
function changeCount(k, delta) {
  const min = k === 'children' ? 0 : 1;
  gCounts[k] = Math.max(min, gCounts[k] + delta);
  document.getElementById(`count${k.charAt(0).toUpperCase()+k.slice(1)}`).textContent = gCounts[k];
  document.getElementById('childMinus').disabled = gCounts.children <= 0;
  document.getElementById('guestDisplay').textContent = `${gCounts.adults} Dewasa`;
  document.getElementById('guestSub').textContent = `${gCounts.rooms} Kamar, ${gCounts.children} Anak`;
}

// ── Search button ──
function doSearch() {
  const q = document.getElementById('searchInput').value.trim().toLowerCase();
  const cards = document.querySelectorAll('.hotel-card');
  let found = 0;
  cards.forEach(card => {
    const city = card.dataset.city.toLowerCase();
    const nameEl = card.querySelector('.hotel-name');
    const match = !q || (nameEl && nameEl.textContent.toLowerCase().includes(q)) || city.includes(q);
    card.style.display = match ? '' : 'none';
    if (match) found++;
  });
  document.getElementById('noResult').style.display = found === 0 ? 'block' : 'none';
  document.getElementById('hotelsSection').scrollIntoView({ behavior: 'smooth' });
  if (found > 0) showToast(`${found} hotel ditemukan`, 'success');
  else showToast('Hotel tidak ditemukan', 'error');
}

// ── Filter by city ──
function filterCity(city, btnEl) {
  document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
  if (btnEl) btnEl.classList.add('active');
  const cards = document.querySelectorAll('.hotel-card');
  let found = 0;
  cards.forEach(card => {
    const show = city === 'all' || card.dataset.city === city;
    card.style.display = show ? '' : 'none';
    if (show) found++;
  });
  document.getElementById('noResult').style.display = found === 0 ? 'block' : 'none';
  document.getElementById('resultCount').textContent = found + ' hotel tersedia';
  document.getElementById('hotelsSection').scrollIntoView({ behavior: 'smooth' });
}

// ── Save search state to sessionStorage ──
function saveSearchToSession() {
  const ci = document.getElementById('searchCheckin').value;
  const co = document.getElementById('searchCheckout').value;
  if (ci) sessionStorage.setItem('checkin', ci);
  if (co) sessionStorage.setItem('checkout', co);
  sessionStorage.setItem('adults', gCounts.adults);
  sessionStorage.setItem('children', gCounts.children);
  sessionStorage.setItem('rooms', gCounts.rooms);
}

// ── Fav toggle ──
function toggleFav(btn) { btn.textContent = btn.textContent === '🤍' ? '❤️' : '🤍'; }

// ── Date sync ──
document.getElementById('searchCheckin').addEventListener('change', function() {
  const co = document.getElementById('searchCheckout');
  if (!co.value || co.value <= this.value) {
    const next = new Date(this.value); next.setDate(next.getDate() + 1);
    co.value = next.toISOString().split('T')[0];
    co.min = co.value;
  }
});
</script>
</body>
</html>
