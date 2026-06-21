<?php
session_start();
if (isset($_SESSION['user'])) { header('Location: index.php'); exit; }

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $usersFile = __DIR__ . '/Storage/users.json';
    $users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];
    $found = false;
    foreach ($users as $user) {
        if ($user['username'] === $username && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $username;
            $_SESSION['user_email'] = $user['email'] ?? '';
            header('Location: ' . ($username === 'admin' ? 'dashboard.php' : 'index.php'));
            exit;
        }
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — Novaria Hotel Group</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-page">
  <!-- Left Side -->
  <div class="auth-left">
    <div class="auth-left-bg" style="background-image: url('img/hotels/bali.png');"></div>
    <div class="auth-left-overlay"></div>
    <div class="auth-left-content">
      <p class="auth-quote">"Setiap perjalanan dimulai dari pilihan yang tepat."</p>
      <p class="auth-sub">Temukan akomodasi terbaik bersama Novaria Hotel Group — mitra perjalananmu di seluruh Indonesia.</p>
      <div style="margin-top:24px; display:flex; gap:16px;">
        <div style="text-align:center; background:rgba(255,255,255,0.15); padding:14px 20px; border-radius:12px; backdrop-filter:blur(8px);">
          <div style="font-size:24px; font-weight:800;">4+</div>
          <div style="font-size:12px; opacity:0.8; margin-top:2px;">Kota</div>
        </div>
        <div style="text-align:center; background:rgba(255,255,255,0.15); padding:14px 20px; border-radius:12px; backdrop-filter:blur(8px);">
          <div style="font-size:24px; font-weight:800;">12K+</div>
          <div style="font-size:12px; opacity:0.8; margin-top:2px;">Tamu Puas</div>
        </div>
        <div style="text-align:center; background:rgba(255,255,255,0.15); padding:14px 20px; border-radius:12px; backdrop-filter:blur(8px);">
          <div style="font-size:24px; font-weight:800;">4.8★</div>
          <div style="font-size:12px; opacity:0.8; margin-top:2px;">Rating</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Right Side: Form -->
  <div class="auth-right">
    <div class="auth-form-wrap">
      <div class="auth-logo">
        <div class="logo-icon" style="background:var(--primary-light);border-radius:8px;overflow:hidden;">
          <img src="img/logo.png" alt="Novaria Logo" style="width:44px;height:44px;object-fit:contain;" onerror="this.parentElement.textContent='🏨'">
        </div>
        <span class="logo-text">Novaria</span>
      </div>

      <h1 class="auth-title">Selamat Datang!</h1>
      <p class="auth-subtitle">Masuk ke akun Novaria kamu</p>

      <?php if ($error): ?>
      <div class="auth-error">
        ❌ <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <form method="post" id="loginForm">
        <div class="auth-input-wrap">
          <span class="auth-input-icon">👤</span>
          <input class="auth-input" type="text" name="username" placeholder="Username"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autocomplete="username">
        </div>

        <div class="auth-input-wrap" style="position:relative;">
          <span class="auth-input-icon">🔒</span>
          <input class="auth-input" type="password" name="password" id="passInput"
                 placeholder="Password" required autocomplete="current-password">
          <button type="button" class="show-pass" onclick="togglePass()" id="showPassBtn">👁</button>
        </div>

        <div style="text-align:right; margin-bottom:20px; margin-top:-4px;">
          <a href="#" style="font-size:13px; color:var(--primary); font-weight:500;">Lupa password?</a>
        </div>

        <button type="submit" class="btn-auth">🔑 Masuk</button>
      </form>

      <div class="auth-divider">atau</div>

      <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:20px;">
        <button onclick="showToast('Fitur Google Login segera hadir!', 'error')"
                style="width:100%;padding:12px;border:1.5px solid var(--gray-300);border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;background:white;display:flex;align-items:center;justify-content:center;gap:10px;font-family:var(--font);transition:all 0.2s;"
                onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--gray-300)'">
          <span style="font-size:20px;">🌐</span> Masuk dengan Google
        </button>
      </div>

      <p class="auth-footer">
        Belum punya akun? <a href="register.php">Daftar sekarang →</a>
      </p>
      <p style="text-align:center; margin-top:12px;">
        <a href="index.php" style="font-size:13px; color:var(--text-muted);">← Kembali ke Beranda</a>
      </p>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<script src="css/style.css" type="text/javascript" onerror="void(0)"></script>
<script>
function togglePass() {
  const inp = document.getElementById('passInput');
  const btn = document.getElementById('showPassBtn');
  inp.type = inp.type === 'password' ? 'text' : 'password';
  btn.textContent = inp.type === 'password' ? '👁' : '🙈';
}
function showToast(msg, type) {
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');
  toast.className = `toast ${type === 'error' ? 'error' : ''}`;
  toast.innerHTML = `<span class="toast-icon">${type === 'error' ? '❌' : '✅'}</span><span class="toast-msg">${msg}</span>`;
  container.appendChild(toast);
  setTimeout(() => { toast.style.opacity='0'; toast.style.transform='translateX(40px)'; toast.style.transition='all 0.3s'; setTimeout(() => toast.remove(), 300); }, 3000);
}
</script>
</body>
</html>
