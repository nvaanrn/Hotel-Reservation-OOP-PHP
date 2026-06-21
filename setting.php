<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: login.php?redirect=setting.php'); exit; }
$username = $_SESSION['user'];

$success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save settings to session/cookie
    $lang = $_POST['lang'] ?? 'id';
    $_SESSION['lang'] = $lang;
    setcookie('novaria_lang', $lang, time() + (365 * 24 * 3600), '/');
    $success = 'Pengaturan berhasil disimpan!';
}
$currentLang = $_SESSION['lang'] ?? ($_COOKIE['novaria_lang'] ?? 'id');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaturan — Novaria Hotel Group</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/App/View/partials/navbar.php'; ?>

<div class="page-header-banner">
  <h1>⚙️ <span data-id="Pengaturan" data-en="Settings">Pengaturan</span></h1>
  <p data-id="Atur preferensi aplikasi dan akun kamu" data-en="Configure your app and account preferences">
    Atur preferensi aplikasi dan akun kamu
  </p>
</div>

<div class="container" style="padding-top:40px; padding-bottom:60px; max-width:800px;">

  <?php if ($success): ?>
  <div class="auth-success" style="margin-bottom:20px;">✅ <?= $success ?></div>
  <?php endif; ?>

  <form method="post">
    <!-- Language -->
    <div class="settings-card">
      <div class="settings-card-header">
        🌐 <span data-id="Bahasa & Regional" data-en="Language & Regional">Bahasa & Regional</span>
      </div>
      <div class="settings-card-body">
        <div class="settings-item">
          <div>
            <div class="settings-label" data-id="Bahasa Tampilan" data-en="Display Language">Bahasa Tampilan</div>
            <div class="settings-value" data-id="Pilih bahasa untuk antarmuka aplikasi" data-en="Select language for the app interface">
              Pilih bahasa untuk antarmuka aplikasi
            </div>
          </div>
          <select name="lang" class="form-select" style="width:160px;">
            <option value="id" <?= $currentLang === 'id' ? 'selected' : '' ?>>🇮🇩 Indonesia</option>
            <option value="en" <?= $currentLang === 'en' ? 'selected' : '' ?>>🇬🇧 English</option>
          </select>
        </div>
        <div class="settings-item">
          <div>
            <div class="settings-label" data-id="Zona Waktu" data-en="Timezone">Zona Waktu</div>
            <div class="settings-value">WIB (UTC+7) — Jakarta</div>
          </div>
          <span style="font-size:13px; color:var(--success);">✓ <span data-id="Otomatis" data-en="Auto">Otomatis</span></span>
        </div>
        <div class="settings-item">
          <div>
            <div class="settings-label" data-id="Format Mata Uang" data-en="Currency Format">Format Mata Uang</div>
            <div class="settings-value">IDR — Rupiah Indonesia</div>
          </div>
          <span style="font-size:13px; color:var(--success);">✓ <span data-id="Otomatis" data-en="Auto">Otomatis</span></span>
        </div>
      </div>
    </div>

    <!-- Notifications -->
    <div class="settings-card">
      <div class="settings-card-header">
        🔔 <span data-id="Notifikasi" data-en="Notifications">Notifikasi</span>
      </div>
      <div class="settings-card-body">
        <?php
        $notifItems = [
          ['id' => 'n1', 'label_id' => 'Konfirmasi Reservasi via Email', 'label_en' => 'Reservation Confirmation Email', 'val_id' => 'Kirim email saat reservasi berhasil', 'val_en' => 'Send email on successful reservation', 'default' => true],
          ['id' => 'n2', 'label_id' => 'Pengingat Check-in', 'label_en' => 'Check-in Reminder', 'val_id' => 'Notifikasi H-1 sebelum check-in', 'val_en' => 'Notify 1 day before check-in', 'default' => true],
          ['id' => 'n3', 'label_id' => 'Promo & Penawaran Spesial', 'label_en' => 'Promos & Special Offers', 'val_id' => 'Informasi diskon eksklusif', 'val_en' => 'Exclusive discount info', 'default' => false],
        ];
        foreach ($notifItems as $ni):
        ?>
        <div class="settings-item">
          <div>
            <div class="settings-label" data-id="<?= $ni['label_id'] ?>" data-en="<?= $ni['label_en'] ?>"><?= $ni['label_id'] ?></div>
            <div class="settings-value" style="font-size:12px;" data-id="<?= $ni['val_id'] ?>" data-en="<?= $ni['val_en'] ?>"><?= $ni['val_id'] ?></div>
          </div>
          <label style="position:relative; display:inline-block; width:44px; height:24px; cursor:pointer;">
            <input type="checkbox" name="<?= $ni['id'] ?>" <?= $ni['default'] ? 'checked' : '' ?>
                   style="opacity:0;width:0;height:0;" onchange="toggleSwitch(this)">
            <span id="sw_<?= $ni['id'] ?>" style="position:absolute;inset:0;background:<?= $ni['default'] ? 'var(--success)' : 'var(--gray-300)' ?>;border-radius:12px;transition:0.3s;">
              <span style="position:absolute;top:3px;<?= $ni['default'] ? 'right:3px' : 'left:3px' ?>;width:18px;height:18px;background:white;border-radius:50;transition:0.3s;border-radius:50%;"></span>
            </span>
          </label>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Privacy -->
    <div class="settings-card">
      <div class="settings-card-header">
        🔐 <span data-id="Privasi & Keamanan" data-en="Privacy & Security">Privasi & Keamanan</span>
      </div>
      <div class="settings-card-body">
        <div class="settings-item">
          <div>
            <div class="settings-label" data-id="Autentikasi Dua Faktor" data-en="Two-Factor Authentication">Autentikasi Dua Faktor</div>
            <div class="settings-value" style="font-size:12px;" data-id="Lapisan keamanan ekstra untuk akun kamu" data-en="Extra security layer for your account">Lapisan keamanan ekstra untuk akun kamu</div>
          </div>
          <button type="button" class="btn btn-outline" style="padding:8px 16px; font-size:13px;"
                  onclick="showToast('Fitur ini segera hadir!', 'error')"
                  data-id="Aktifkan" data-en="Enable">Aktifkan</button>
        </div>
        <div class="settings-item">
          <div>
            <div class="settings-label" data-id="Riwayat Login" data-en="Login History">Riwayat Login</div>
            <div class="settings-value" style="font-size:12px;" data-id="Lihat perangkat yang mengakses akun" data-en="View devices accessing your account">Lihat perangkat yang mengakses akun</div>
          </div>
          <button type="button" class="btn btn-outline" style="padding:8px 16px; font-size:13px;"
                  onclick="showToast('Fitur ini segera hadir!', 'error')"
                  data-id="Lihat" data-en="View">Lihat</button>
        </div>
      </div>
    </div>

    <!-- About -->
    <div class="settings-card">
      <div class="settings-card-header">
        ℹ️ <span data-id="Tentang Aplikasi" data-en="About App">Tentang Aplikasi</span>
      </div>
      <div class="settings-card-body">
        <div class="settings-item">
          <div class="settings-label" data-id="Versi Aplikasi" data-en="App Version">Versi Aplikasi</div>
          <span class="settings-value">v2.0.0</span>
        </div>
        <div class="settings-item">
          <div class="settings-label" data-id="Platform" data-en="Platform">Platform</div>
          <span class="settings-value">PHP / Web</span>
        </div>
        <div class="settings-item">
          <div class="settings-label">
            <a href="hubungi.php" style="color:var(--primary);" data-id="Hubungi Dukungan" data-en="Contact Support">Hubungi Dukungan</a>
          </div>
          <span style="color:var(--primary);">→</span>
        </div>
      </div>
    </div>

    <div style="margin-top:24px; display:flex; gap:12px;">
      <button type="submit" class="btn btn-primary">
        💾 <span data-id="Simpan Pengaturan" data-en="Save Settings">Simpan Pengaturan</span>
      </button>
      <a href="profil.php" class="btn btn-outline" data-id="Kembali ke Profil" data-en="Back to Profile">← Profil</a>
    </div>
  </form>
</div>

<footer class="footer" style="padding-top:32px;">
  <div class="container">
    <div class="footer-bottom" style="border-top:none; padding-top:0;">
      <span>© 2025 Novaria Hotel Group</span>
      <a href="index.php">← Kembali ke Beranda</a>
    </div>
  </div>
</footer>

<script>
function toggleSwitch(input) {
  const sw = document.getElementById('sw_' + input.name);
  if (!sw) return;
  const dot = sw.querySelector('span');
  if (input.checked) {
    sw.style.background = 'var(--success)';
    dot.style.right = '3px'; dot.style.left = 'auto';
  } else {
    sw.style.background = 'var(--gray-300)';
    dot.style.left = '3px'; dot.style.right = 'auto';
  }
}
</script>
</body>
</html>
