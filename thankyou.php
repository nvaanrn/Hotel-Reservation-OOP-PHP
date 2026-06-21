<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservasi Berhasil! — Novaria Hotel Group</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .success-page {
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
      background: linear-gradient(135deg, #F1F5FF 0%, #E8F0FF 50%, #D0E4FF 100%);
      padding: 40px 24px;
    }
    .success-card {
      background: white; border-radius: 28px;
      box-shadow: 0 16px 64px rgba(0,87,217,0.15);
      padding: 48px 40px; text-align: center;
      max-width: 520px; width: 100%;
    }
    .checkmark {
      width: 100px; height: 100px;
      background: linear-gradient(135deg, var(--success), #4CD9A5);
      border-radius: 50%; margin: 0 auto 28px;
      display: flex; align-items: center; justify-content: center;
      font-size: 48px;
      box-shadow: 0 8px 32px rgba(0,168,107,0.30);
      animation: bounceIn 0.6s cubic-bezier(0.68,-0.55,0.265,1.55);
    }
    @keyframes bounceIn {
      0% { transform: scale(0); opacity: 0; }
      60% { transform: scale(1.15); }
      100% { transform: scale(1); opacity: 1; }
    }
    .confetti { font-size: 36px; margin-bottom: 16px; animation: fadeInDown 0.5s ease; }
    .success-title { font-size: 28px; font-weight: 800; margin-bottom: 10px; color: var(--text); }
    .success-subtitle { font-size: 16px; color: var(--text-muted); line-height: 1.7; margin-bottom: 32px; }
    .step-list { text-align: left; margin-bottom: 32px; }
    .step-item {
      display: flex; gap: 14px; align-items: flex-start;
      padding: 12px 16px; border-radius: 12px; margin-bottom: 10px;
      background: var(--gray-100);
    }
    .step-num {
      width: 28px; height: 28px; background: var(--primary);
      border-radius: 50%; color: white; font-size: 13px; font-weight: 700;
      display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .step-text { font-size: 14px; line-height: 1.5; }
    .step-text strong { font-weight: 700; display: block; }
    .cta-buttons { display: flex; flex-direction: column; gap: 12px; }
  </style>
</head>
<body>
<div class="success-page">
  <div class="success-card">
    <div class="confetti">🎉</div>
    <div class="checkmark">✅</div>

    <h1 class="success-title" data-id="Reservasi Berhasil!" data-en="Reservation Successful!">Reservasi Berhasil!</h1>
    <p class="success-subtitle" data-id="Bukti pembayaranmu telah kami terima. Tim kami akan memverifikasi dan mengirim konfirmasi ke emailmu dalam 1×24 jam." data-en="Your payment proof has been received. Our team will verify and send confirmation to your email within 24 hours.">
      Bukti pembayaranmu telah kami terima. Tim kami akan memverifikasi dan mengirim konfirmasi ke emailmu dalam <strong>1×24 jam</strong>.
    </p>

    <div class="step-list">
      <div class="step-item">
        <div class="step-num">1</div>
        <div class="step-text">
          <strong data-id="Verifikasi Pembayaran" data-en="Payment Verification">Verifikasi Pembayaran</strong>
          <span data-id="Tim kami memproses bukti pembayaran kamu." data-en="Our team processes your payment proof.">Tim kami memproses bukti pembayaran kamu.</span>
        </div>
      </div>
      <div class="step-item">
        <div class="step-num">2</div>
        <div class="step-text">
          <strong data-id="Konfirmasi Email" data-en="Email Confirmation">Konfirmasi Email</strong>
          <span data-id="Email konfirmasi dikirim ke inbox kamu." data-en="Confirmation email sent to your inbox.">Email konfirmasi dikirim ke inbox kamu.</span>
        </div>
      </div>
      <div class="step-item">
        <div class="step-num">3</div>
        <div class="step-text">
          <strong data-id="Siap Check-in! 🏨" data-en="Ready to Check-in! 🏨">Siap Check-in! 🏨</strong>
          <span data-id="Tunjukkan email konfirmasi saat tiba di hotel." data-en="Show the confirmation email upon arrival at the hotel.">Tunjukkan email konfirmasi saat tiba di hotel.</span>
        </div>
      </div>
    </div>

    <div class="cta-buttons">
      <a href="pesanan.php" class="btn-confirm" style="text-decoration:none; justify-content:center;">
        📋 <span data-id="Lihat Pesanan Saya" data-en="View My Orders">Lihat Pesanan Saya</span>
      </a>
      <a href="index.php" style="display:flex; align-items:center; justify-content:center; gap:8px; padding:14px; border:1.5px solid var(--gray-300); border-radius:var(--radius-md); font-size:15px; font-weight:600; color:var(--text); transition:all 0.2s;"
         onmouseover="this.style.borderColor='var(--primary)'; this.style.color='var(--primary)'"
         onmouseout="this.style.borderColor='var(--gray-300)'; this.style.color='var(--text)'">
        🏠 <span data-id="Kembali ke Beranda" data-en="Back to Home">Kembali ke Beranda</span>
      </a>
    </div>

    <div style="margin-top:24px; padding:14px 18px; background:var(--accent-light); border-radius:12px; font-size:13px; color:var(--accent); font-weight:600;">
      ⏰ <span data-id="ID Booking akan muncul di halaman Pesanan Saya." data-en="Booking ID will appear on My Orders page.">ID Booking akan muncul di halaman Pesanan Saya.</span>
    </div>
  </div>
</div>

<script>
// Auto-apply language
const lang = localStorage.getItem('novaria_lang') || 'id';
document.querySelectorAll('[data-id][data-en]').forEach(el => {
  el.textContent = el.dataset[lang] || el.textContent;
});
</script>
</body>
</html>
