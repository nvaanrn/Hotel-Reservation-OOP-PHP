<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$isLoggedIn  = isset($_SESSION['user']);
$username    = $_SESSION['user'] ?? '';

$displayName = $username;
$avatarLetter = strtoupper(substr($username, 0, 1));
if ($isLoggedIn) {
    $usersFile = __DIR__ . '/../../Storage/users.json';
    if (file_exists($usersFile)) {
        $users = json_decode(file_get_contents($usersFile), true) ?? [];
        foreach ($users as $u) {
            if ($u['username'] === $username) {
                $displayName  = $u['name'] ?? $username;
                $avatarLetter = strtoupper(substr($displayName, 0, 1));
                break;
            }
        }
    }
}

$navItems = [
    ['href' => 'index.php',   'icon' => '🏠', 'id_text' => 'Beranda',      'en_text' => 'Home',       'page' => 'index'],
    ['href' => 'pesanan.php', 'icon' => '📋', 'id_text' => 'Pesanan Saya', 'en_text' => 'My Bookings','page' => 'pesanan', 'auth' => true],
    ['href' => 'profil.php',  'icon' => '👤', 'id_text' => 'Profil',       'en_text' => 'Profile',    'page' => 'profil',  'auth' => true],
    ['href' => 'setting.php', 'icon' => '⚙️', 'id_text' => 'Pengaturan',   'en_text' => 'Settings',   'page' => 'setting', 'auth' => true],
    ['href' => 'hubungi.php', 'icon' => '📞', 'id_text' => 'Hubungi Kami', 'en_text' => 'Contact Us', 'page' => 'hubungi'],
];
?>
<nav class="navbar" id="mainNavbar">
  <div class="navbar-inner">

    <!-- Brand / Logo -->
    <a href="index.php" class="navbar-brand">
      <div class="brand-logo">
        <img src="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 1) ?>img/logo.png"
             alt="Novaria Logo"
             onerror="this.parentElement.innerHTML='<span style=\'font-size:24px;color:var(--primary)\'>🏨</span>'">
      </div>
      <div class="brand-text">
        <span class="brand-name">Novaria</span>
        <span class="brand-tagline">Hotel Group</span>
      </div>
    </a>

    <!-- Desktop Nav -->
    <div class="navbar-menu">
      <?php foreach ($navItems as $item): ?>
        <?php if (!empty($item['auth']) && !$isLoggedIn) continue; ?>
        <a href="<?= $item['href'] ?>"
           class="nav-link<?= $currentPage === $item['page'] ? ' active' : '' ?>"
           data-en="<?= $item['en_text'] ?>"
           data-id="<?= $item['id_text'] ?>">
          <span class="nav-icon"><?= $item['icon'] ?></span>
          <span class="nav-text"><?= $item['id_text'] ?></span>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Actions -->
    <div class="navbar-actions">

      <!-- Language Toggle -->
      <button class="lang-toggle" id="langToggle" onclick="toggleLang()" title="Switch Language">
        <span class="lang-flag" id="langFlag">🇮🇩</span>
        <span id="langLabel">ID</span>
      </button>

      <?php if ($isLoggedIn): ?>
        <div class="user-avatar" tabindex="0">
          <div class="avatar-circle"><?= htmlspecialchars($avatarLetter) ?></div>
          <span class="avatar-name"><?= htmlspecialchars($displayName) ?></span>
          <span style="font-size:11px; color:var(--gray-400);">▾</span>
          <div class="user-dropdown">
            <a href="profil.php">👤 <span data-id="Profil Saya" data-en="My Profile">Profil Saya</span></a>
            <a href="pesanan.php">📋 <span data-id="Pesanan Saya" data-en="My Bookings">Pesanan Saya</span></a>
            <a href="setting.php">⚙️ <span data-id="Pengaturan" data-en="Settings">Pengaturan</span></a>
            <div class="divider"></div>
            <a href="logout.php" class="logout-link">🚪 <span data-id="Keluar" data-en="Logout">Keluar</span></a>
          </div>
        </div>
      <?php else: ?>
        <a href="login.php" class="btn-login-nav">
          🔑 <span data-id="Masuk" data-en="Login">Masuk</span>
        </a>
      <?php endif; ?>

      <button class="hamburger" id="hamburger" onclick="toggleMobileMenu()" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>

  </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
  <?php foreach ($navItems as $item): ?>
    <?php if (!empty($item['auth']) && !$isLoggedIn) continue; ?>
    <a href="<?= $item['href'] ?>"
       class="nav-link<?= $currentPage === $item['page'] ? ' active' : '' ?>"
       data-en="<?= $item['en_text'] ?>"
       data-id="<?= $item['id_text'] ?>">
      <span class="nav-icon"><?= $item['icon'] ?></span>
      <span class="nav-text"><?= $item['id_text'] ?></span>
    </a>
  <?php endforeach; ?>
  <?php if ($isLoggedIn): ?>
    <a href="logout.php" class="nav-link" style="color:var(--danger)">🚪 <span data-id="Keluar" data-en="Logout">Keluar</span></a>
  <?php else: ?>
    <a href="login.php" class="nav-link" style="color:var(--primary)">🔑 <span data-id="Masuk" data-en="Login">Masuk</span></a>
  <?php endif; ?>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<script>
// ── Navbar scroll effect ──
const navbar = document.getElementById('mainNavbar');
window.addEventListener('scroll', () => { navbar.classList.toggle('scrolled', window.scrollY > 20); });

// ── Mobile menu ──
function toggleMobileMenu() {
  document.getElementById('mobileMenu').classList.toggle('open');
  document.getElementById('hamburger').classList.toggle('open');
}

// ── Language ──
const LANG_KEY = 'novaria_lang';
let currentLang = localStorage.getItem(LANG_KEY) || 'id';
function applyLang(lang) {
  currentLang = lang;
  localStorage.setItem(LANG_KEY, lang);
  document.querySelectorAll('[data-id][data-en]').forEach(el => {
    el.textContent = el.dataset[lang] || el.textContent;
  });
  const inputsPI = document.querySelectorAll('[data-placeholder-id][data-placeholder-en]');
  inputsPI.forEach(el => { el.placeholder = el.dataset[lang === 'id' ? 'placeholderId' : 'placeholderEn'] || el.placeholder; });
  const flagEl  = document.getElementById('langFlag');
  const labelEl = document.getElementById('langLabel');
  if (flagEl)  flagEl.textContent  = lang === 'id' ? '🇮🇩' : '🇬🇧';
  if (labelEl) labelEl.textContent = lang.toUpperCase();
}
function toggleLang() { applyLang(currentLang === 'id' ? 'en' : 'id'); }
document.addEventListener('DOMContentLoaded', () => applyLang(currentLang));

// ── Toast ──
function showToast(msg, type = 'success') {
  const c = document.getElementById('toastContainer');
  if (!c) return;
  const t = document.createElement('div');
  t.className = `toast ${type === 'error' ? 'error' : ''}`;
  t.innerHTML = `<span class="toast-icon">${type === 'error' ? '❌' : '✅'}</span><span class="toast-msg">${msg}</span>`;
  c.appendChild(t);
  setTimeout(() => { t.style.cssText += 'opacity:0;transform:translateX(40px);transition:all 0.3s;'; setTimeout(() => t.remove(), 300); }, 3000);
}
</script>
