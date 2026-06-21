<?php
session_start();

$success = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['contact_name'] ?? '');
    $email   = trim($_POST['contact_email'] ?? '');
    $subject = trim($_POST['contact_subject'] ?? '');
    $message = trim($_POST['contact_message'] ?? '');
    if (!$name || !$email || !$subject || !$message) {
        $error = 'Semua field wajib diisi.';
    } else {
        // In a real app, send email here
        $success = 'Pesan kamu berhasil terkirim! Tim kami akan membalas dalam 1×24 jam.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hubungi Kami — Novaria Hotel Group</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/App/View/partials/navbar.php'; ?>

<div class="page-header-banner">
  <h1>📞 <span data-id="Hubungi Kami" data-en="Contact Us">Hubungi Kami</span></h1>
  <p data-id="Tim kami siap membantu kamu 24 jam sehari, 7 hari seminggu" data-en="Our team is ready to help you 24 hours a day, 7 days a week">
    Tim kami siap membantu kamu 24 jam sehari, 7 hari seminggu
  </p>
</div>

<div class="container" style="padding-top:48px; padding-bottom:60px;">

  <!-- Response Time Banner -->
  <div style="background:var(--primary-light); border-radius:var(--radius-md); padding:16px 24px; margin-bottom:32px; display:flex; align-items:center; gap:16px; border-left:4px solid var(--primary);">
    <span style="font-size:24px;">⚡</span>
    <div>
      <div style="font-weight:700; color:var(--primary);" data-id="Waktu Respons Rata-rata: < 2 Jam" data-en="Average Response Time: < 2 Hours">Waktu Respons Rata-rata: &lt; 2 Jam</div>
      <div style="font-size:13px; color:var(--text-muted);" data-id="Kami berkomitmen untuk merespons setiap pertanyaan secepat mungkin." data-en="We are committed to responding to every inquiry as quickly as possible.">
        Kami berkomitmen untuk merespons setiap pertanyaan secepat mungkin.
      </div>
    </div>
  </div>

  <div class="contact-grid">
    <!-- Contact Info -->
    <div class="contact-info-card">
      <h3 data-id="Informasi Kontak" data-en="Contact Information">Informasi Kontak</h3>
      <p data-id="Jangan ragu untuk menghubungi kami melalui saluran berikut:" data-en="Don't hesitate to reach us through the following channels:">
        Jangan ragu untuk menghubungi kami melalui saluran berikut:
      </p>

      <div class="contact-item">
        <div class="contact-item-icon">📞</div>
        <div class="contact-item-text">
          <div class="contact-type" data-id="Telepon" data-en="Phone">Telepon</div>
          <div class="contact-val">+62 21 1234 5678</div>
          <div style="font-size:12px; opacity:0.7; margin-top:2px;" data-id="Senin–Minggu, 08.00–22.00 WIB" data-en="Mon–Sun, 08:00–22:00 WIB">Senin–Minggu, 08.00–22.00 WIB</div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-item-icon">✉️</div>
        <div class="contact-item-text">
          <div class="contact-type">Email</div>
          <div class="contact-val">hello@novaria.id</div>
          <div style="font-size:12px; opacity:0.7; margin-top:2px;" data-id="Respons dalam 1×24 jam" data-en="Response within 24 hours">Respons dalam 1×24 jam</div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-item-icon">💬</div>
        <div class="contact-item-text">
          <div class="contact-type">WhatsApp</div>
          <div class="contact-val">+62 812 3456 7890</div>
          <div style="font-size:12px; opacity:0.7; margin-top:2px;" data-id="Chat langsung dengan CS" data-en="Chat directly with CS">Chat langsung dengan CS</div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-item-icon">📍</div>
        <div class="contact-item-text">
          <div class="contact-type" data-id="Kantor Pusat" data-en="Head Office">Kantor Pusat</div>
          <div class="contact-val">Jl. M.H. Thamrin No. 45</div>
          <div style="font-size:12px; opacity:0.7; margin-top:2px;">Jakarta Pusat 10340, Indonesia</div>
        </div>
      </div>

      <!-- Social Media -->
      <div style="margin-top:28px; padding-top:24px; border-top:1px solid rgba(255,255,255,0.2);">
        <div style="font-size:13px; font-weight:700; margin-bottom:14px; opacity:0.8;" data-id="Ikuti Kami" data-en="Follow Us">Ikuti Kami</div>
        <div style="display:flex; gap:10px;">
          <?php foreach (['📸 Instagram','👥 Facebook','🐦 Twitter','▶️ YouTube'] as $s): ?>
          <button onclick="showToast('Segera hadir!', 'error')"
                  style="padding:10px 14px; background:rgba(255,255,255,0.15); border:none; border-radius:8px; color:white; cursor:pointer; font-size:13px; font-weight:600; font-family:var(--font); transition:all 0.2s;"
                  onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
            <?= $s ?>
          </button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="contact-form-card">
      <h3 style="font-size:20px; font-weight:800; margin-bottom:6px;" data-id="Kirim Pesan" data-en="Send Message">Kirim Pesan</h3>
      <p style="font-size:14px; color:var(--text-muted); margin-bottom:24px;" data-id="Isi form berikut dan kami akan segera menghubungi kamu." data-en="Fill in the form below and we will contact you shortly.">
        Isi form berikut dan kami akan segera menghubungi kamu.
      </p>

      <?php if ($success): ?>
      <div class="auth-success" style="margin-bottom:20px;">✅ <?= $success ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
      <div class="auth-error" style="margin-bottom:20px;">❌ <?= $error ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="form-row">
          <div class="form-group">
            <label style="font-size:13px;font-weight:600;margin-bottom:6px;display:block;">
              😊 <span data-id="Nama Kamu" data-en="Your Name">Nama Kamu</span> *
            </label>
            <input class="form-input" type="text" name="contact_name"
                   value="<?= htmlspecialchars($_POST['contact_name'] ?? ($currentUser['name'] ?? '')) ?>"
                   placeholder="Nama lengkap" required>
          </div>
          <div class="form-group">
            <label style="font-size:13px;font-weight:600;margin-bottom:6px;display:block;">
              ✉️ <span data-id="Email" data-en="Email">Email</span> *
            </label>
            <input class="form-input" type="email" name="contact_email"
                   value="<?= htmlspecialchars($_POST['contact_email'] ?? '') ?>"
                   placeholder="email@contoh.com" required>
          </div>
        </div>

        <div class="form-group">
          <label style="font-size:13px;font-weight:600;margin-bottom:6px;display:block;">
            📌 <span data-id="Topik / Subjek" data-en="Topic / Subject">Topik / Subjek</span> *
          </label>
          <select class="form-select" name="contact_subject" required>
            <option value="" data-id="-- Pilih Topik --" data-en="-- Select Topic --">-- Pilih Topik --</option>
            <option value="Pertanyaan Reservasi" data-id="Pertanyaan Reservasi" data-en="Reservation Inquiry">Pertanyaan Reservasi</option>
            <option value="Masalah Pembayaran" data-id="Masalah Pembayaran" data-en="Payment Issue">Masalah Pembayaran</option>
            <option value="Komplain Layanan" data-id="Komplain Layanan" data-en="Service Complaint">Komplain Layanan</option>
            <option value="Informasi Hotel" data-id="Informasi Hotel" data-en="Hotel Information">Informasi Hotel</option>
            <option value="Kerja Sama Bisnis" data-id="Kerja Sama Bisnis" data-en="Business Partnership">Kerja Sama Bisnis</option>
            <option value="Lainnya" data-id="Lainnya" data-en="Other">Lainnya</option>
          </select>
        </div>

        <div class="form-group">
          <label style="font-size:13px;font-weight:600;margin-bottom:6px;display:block;">
            📝 <span data-id="Pesan" data-en="Message">Pesan</span> *
          </label>
          <textarea class="form-input" name="contact_message" rows="5"
                    style="resize:vertical; min-height:120px;"
                    placeholder="Ceritakan kebutuhanmu..." required><?= htmlspecialchars($_POST['contact_message'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn-confirm" style="max-width:none;">
          📤 <span data-id="Kirim Pesan" data-en="Send Message">Kirim Pesan</span>
        </button>
      </form>
    </div>
  </div>

  <!-- Map Placeholder -->
  <div style="margin-top:40px; background:white; border-radius:var(--radius-md); box-shadow:var(--shadow-sm); overflow:hidden;">
    <div style="padding:20px 24px; border-bottom:1px solid var(--gray-200); font-size:16px; font-weight:700;" data-id="📍 Temukan Kami" data-en="📍 Find Us">📍 Temukan Kami</div>
    <div style="height:300px; background:linear-gradient(135deg, #e8f0ff 0%, #c5d9ff 50%, #a8c4ff 100%); display:flex; align-items:center; justify-content:center; flex-direction:column; gap:12px; color:var(--primary);">
      <span style="font-size:48px;">🗺️</span>
      <div style="font-size:16px; font-weight:700;" data-id="Peta Lokasi" data-en="Location Map">Peta Lokasi</div>
      <div style="font-size:13px; color:var(--text-muted);">Jl. M.H. Thamrin No. 45, Jakarta Pusat</div>
      <a href="https://maps.google.com/?q=Jl.+MH+Thamrin+Jakarta" target="_blank"
         class="btn btn-primary" style="margin-top:8px; font-size:13px;">
        🗺️ <span data-id="Buka di Google Maps" data-en="Open in Google Maps">Buka di Google Maps</span>
      </a>
    </div>
  </div>

  <!-- FAQ Quick -->
  <div style="margin-top:40px;">
    <h2 style="font-size:22px; font-weight:800; margin-bottom:24px;" data-id="❓ Pertanyaan Umum" data-en="❓ Frequently Asked Questions">❓ Pertanyaan Umum</h2>
    <?php
    $faqs = [
      ['q_id' => 'Bagaimana cara membatalkan reservasi?', 'q_en' => 'How to cancel a reservation?', 'a_id' => 'Buka halaman "Pesanan Saya", klik tombol "Batalkan" pada reservasi yang ingin dibatalkan. Pembatalan berlaku instan.', 'a_en' => 'Open "My Orders", click "Cancel" on the reservation you want to cancel. Cancellation takes effect instantly.'],
      ['q_id' => 'Apakah ada biaya pembatalan?', 'q_en' => 'Is there a cancellation fee?', 'a_id' => 'Untuk pembatalan lebih dari 24 jam sebelum check-in, tidak ada biaya. Untuk pembatalan mendadak, kebijakan hotel berlaku.', 'a_en' => 'For cancellations more than 24 hours before check-in, there is no fee. For last-minute cancellations, hotel policy applies.'],
      ['q_id' => 'Metode pembayaran apa yang diterima?', 'q_en' => 'What payment methods are accepted?', 'a_id' => 'Kami menerima Transfer Bank, OVO, DANA, GoPay, ShopeePay, dan Bayar di Tempat.', 'a_en' => 'We accept Bank Transfer, OVO, DANA, GoPay, ShopeePay, and Pay on Site.'],
    ];
    foreach ($faqs as $idx => $faq):
    ?>
    <div style="background:white; border-radius:var(--radius-md); box-shadow:var(--shadow-sm); margin-bottom:12px; overflow:hidden;">
      <button onclick="toggleFaq(<?= $idx ?>)"
              style="width:100%; padding:18px 24px; border:none; background:transparent; text-align:left; cursor:pointer; display:flex; align-items:center; justify-content:space-between; font-family:var(--font); font-size:15px; font-weight:600; color:var(--text);">
        <span data-id="<?= htmlspecialchars($faq['q_id']) ?>" data-en="<?= htmlspecialchars($faq['q_en']) ?>"><?= htmlspecialchars($faq['q_id']) ?></span>
        <span id="faqArrow<?= $idx ?>" style="transition:0.2s; flex-shrink:0; margin-left:16px;">▼</span>
      </button>
      <div id="faqBody<?= $idx ?>" style="display:none; padding:0 24px 18px; font-size:14px; color:var(--text-muted); line-height:1.7;">
        <span data-id="<?= htmlspecialchars($faq['a_id']) ?>" data-en="<?= htmlspecialchars($faq['a_en']) ?>"><?= htmlspecialchars($faq['a_id']) ?></span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<footer class="footer" style="padding-top:32px; margin-top:40px;">
  <div class="container">
    <div class="footer-bottom" style="border-top:none; padding-top:0;">
      <span>© 2025 Novaria Hotel Group</span>
      <a href="index.php">← Kembali ke Beranda</a>
    </div>
  </div>
</footer>

<script>
function toggleFaq(idx) {
  const body = document.getElementById('faqBody' + idx);
  const arrow = document.getElementById('faqArrow' + idx);
  const isOpen = body.style.display !== 'none';
  body.style.display = isOpen ? 'none' : 'block';
  arrow.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
}
</script>
</body>
</html>
