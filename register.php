<?php
session_start();
if (isset($_SESSION['user'])) { header('Location: index.php'); exit; }

$error = null;
$success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name || !$username || !$email || !$password || !$confirm) {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Password dan konfirmasi tidak cocok.';
    } else {
        $usersFile = __DIR__ . '/Storage/users.json';
        $users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];
        $duplicate = false;
        foreach ($users as $u) {
            if ($u['username'] === $username || $u['email'] === $email) { $duplicate = true; break; }
        }
        if ($duplicate) {
            $error = 'Username atau email sudah terdaftar.';
        } else {
            $users[] = [
                'name'     => $name,
                'username' => $username,
                'email'    => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'phone'    => '',
                'created'  => date('Y-m-d H:i:s'),
            ];
            file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
            $_SESSION['user'] = $username;
            $_SESSION['user_email'] = $email;
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun — Novaria Hotel Group</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="auth-page">
  <!-- Left Side -->
  <div class="auth-left">
    <div class="auth-left-bg" style="background-image: url('img/hotels/jakarta.png');"></div>
    <div class="auth-left-overlay"></div>
    <div class="auth-left-content">
      <p class="auth-quote">"Daftar sekarang, nikmati ribuan penawaran eksklusif."</p>
      <p class="auth-sub">Bergabung dengan jutaan traveler Indonesia yang mempercayai Novaria untuk setiap perjalanan mereka.</p>
      <div style="margin-top:28px;">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
          <span style="font-size:22px;">✅</span>
          <span style="font-size:14px; opacity:0.9;">Harga terbaik dijamin</span>
        </div>
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
          <span style="font-size:22px;">✅</span>
          <span style="font-size:14px; opacity:0.9;">Pembayaran 100% aman</span>
        </div>
        <div style="display:flex; align-items:center; gap:10px;">
          <span style="font-size:22px;">✅</span>
          <span style="font-size:14px; opacity:0.9;">Dukungan 24 jam nonstop</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Right Side -->
  <div class="auth-right" style="padding:40px 48px; overflow-y:auto;">
    <div class="auth-form-wrap" style="max-width:400px;">
      <div class="auth-logo">
        <div class="logo-icon">🏨</div>
        <span class="logo-text">Novaria</span>
      </div>

      <h1 class="auth-title">Buat Akun Baru</h1>
      <p class="auth-subtitle">Gratis selamanya · Tanpa biaya tersembunyi</p>

      <?php if ($error): ?>
      <div class="auth-error">❌ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post" id="registerForm">
        <!-- Name -->
        <div class="auth-input-wrap">
          <span class="auth-input-icon">😊</span>
          <input class="auth-input" type="text" name="name" placeholder="Nama Lengkap"
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
        </div>
        <!-- Username -->
        <div class="auth-input-wrap">
          <span class="auth-input-icon">👤</span>
          <input class="auth-input" type="text" name="username" placeholder="Username (unik)"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
        </div>
        <!-- Email -->
        <div class="auth-input-wrap">
          <span class="auth-input-icon">✉️</span>
          <input class="auth-input" type="email" name="email" placeholder="Email Aktif"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <!-- Password -->
        <div class="auth-input-wrap">
          <span class="auth-input-icon">🔒</span>
          <input class="auth-input" type="password" name="password" id="passInput"
                 placeholder="Password (min. 6 karakter)" required>
          <button type="button" class="show-pass" onclick="togglePass()">👁</button>
        </div>
        <!-- Confirm -->
        <div class="auth-input-wrap">
          <span class="auth-input-icon">🔐</span>
          <input class="auth-input" type="password" name="confirm_password" id="confirmInput"
                 placeholder="Konfirmasi Password" required oninput="checkMatch()">
          <span id="matchIcon" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);font-size:18px;"></span>
        </div>

        <!-- Password strength -->
        <div style="margin-bottom:16px;">
          <div style="height:4px; background:var(--gray-200); border-radius:2px; overflow:hidden;">
            <div id="strengthBar" style="height:100%; width:0; transition:all 0.3s; background:var(--danger); border-radius:2px;"></div>
          </div>
          <span id="strengthText" style="font-size:12px; color:var(--text-muted);"></span>
        </div>

        <div style="font-size:12px; color:var(--text-muted); margin-bottom:20px; line-height:1.6;">
          Dengan mendaftar, kamu menyetujui
          <a href="#" style="color:var(--primary);">Syarat & Ketentuan</a> dan
          <a href="#" style="color:var(--primary);">Kebijakan Privasi</a> Novaria.
        </div>

        <button type="submit" class="btn-auth">🚀 Buat Akun Sekarang</button>
      </form>

      <p class="auth-footer" style="margin-top:20px;">
        Sudah punya akun? <a href="login.php">Masuk di sini →</a>
      </p>
      <p style="text-align:center; margin-top:8px;">
        <a href="index.php" style="font-size:13px; color:var(--text-muted);">← Kembali ke Beranda</a>
      </p>
    </div>
  </div>
</div>

<script>
function togglePass() {
  const inp = document.getElementById('passInput');
  inp.type = inp.type === 'password' ? 'text' : 'password';
}
function checkMatch() {
  const p = document.getElementById('passInput').value;
  const c = document.getElementById('confirmInput').value;
  document.getElementById('matchIcon').textContent = c && p === c ? '✅' : (c ? '❌' : '');
  // Strength
  const bar = document.getElementById('strengthBar');
  const txt = document.getElementById('strengthText');
  if (!p) { bar.style.width='0'; txt.textContent=''; return; }
  let score = 0;
  if (p.length >= 6) score++;
  if (p.length >= 10) score++;
  if (/[A-Z]/.test(p)) score++;
  if (/[0-9]/.test(p)) score++;
  if (/[^A-Za-z0-9]/.test(p)) score++;
  const levels = [{w:'20%',c:'var(--danger)',t:'Sangat Lemah'},{w:'40%',c:'#FF8C42',t:'Lemah'},{w:'60%',c:'var(--warning)',t:'Sedang'},{w:'80%',c:'#7ACC5E',t:'Kuat'},{w:'100%',c:'var(--success)',t:'Sangat Kuat'}];
  const lv = levels[Math.min(score-1, 4)] || levels[0];
  bar.style.width=lv.w; bar.style.background=lv.c; txt.textContent=lv.t; txt.style.color=lv.c;
}
document.getElementById('passInput').addEventListener('input', checkMatch);
</script>
</body>
</html>
