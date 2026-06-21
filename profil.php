<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: login.php?redirect=profil.php'); exit; }

$username  = $_SESSION['user'];
$usersFile = __DIR__ . '/Storage/users.json';
$users     = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];
$currentUser = null; $currentIdx = -1;
foreach ($users as $idx => $u) {
    if ($u['username'] === $username) { $currentUser = $u; $currentIdx = $idx; break; }
}

$success = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName  = trim($_POST['name'] ?? '');
    $newEmail = trim($_POST['email'] ?? '');
    $newPhone = trim($_POST['phone'] ?? '');
    $oldPass  = $_POST['old_password'] ?? '';
    $newPass  = $_POST['new_password'] ?? '';

    if (!$newName || !$newEmail) { $error = 'Nama dan email wajib diisi.'; }
    elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) { $error = 'Format email tidak valid.'; }
    else {
        $users[$currentIdx]['name']  = $newName;
        $users[$currentIdx]['email'] = $newEmail;
        $users[$currentIdx]['phone'] = $newPhone;
        if ($oldPass && $newPass) {
            if (!password_verify($oldPass, $currentUser['password'])) { $error = 'Password lama tidak sesuai.'; }
            elseif (strlen($newPass) < 6) { $error = 'Password baru minimal 6 karakter.'; }
            else { $users[$currentIdx]['password'] = password_hash($newPass, PASSWORD_DEFAULT); }
        }
        if (!$error) {
            file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $currentUser = $users[$currentIdx];
            $success = 'Profil berhasil diperbarui!';
        }
    }
}

$displayName  = $currentUser['name'] ?? $username;
$avatarLetter = strtoupper(substr($displayName, 0, 1));
$joinDate     = isset($currentUser['created']) ? date('d M Y', strtotime($currentUser['created'])) : '—';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Saya — Novaria Hotel Group</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/App/View/partials/navbar.php'; ?>

<!-- Page Header -->
<div class="page-header-banner">
  <h1>👤 <span data-id="Profil Saya" data-en="My Profile">Profil Saya</span></h1>
  <p data-id="Kelola informasi akun dan keamanan" data-en="Manage your account information and security">
    Kelola informasi akun dan keamanan
  </p>
</div>

<div class="container" style="padding-top:40px; padding-bottom:60px;">
  <div class="profile-layout">

    <!-- ── LEFT: Profile Card ── -->
    <div class="profile-sidebar">

      <!-- Profile Card -->
      <div class="profile-card" style="border-radius:var(--radius-md); box-shadow:var(--shadow-sm); overflow:hidden; background:white;">
        <div class="profile-banner" style="position:relative; height:110px; background:linear-gradient(135deg, var(--primary), var(--primary-mid));">
          <div class="profile-avatar-wrap" style="position:absolute; bottom:-44px; left:24px;">
            <?= htmlspecialchars($avatarLetter) ?>
          </div>
        </div>
        <div class="profile-body" style="padding:58px 24px 24px;">
          <div class="profile-name"><?= htmlspecialchars($displayName) ?></div>
          <div class="profile-username">@<?= htmlspecialchars($username) ?></div>

          <div class="profile-meta-item">
            <span class="profile-meta-icon">✉️</span>
            <span><?= htmlspecialchars($currentUser['email'] ?? '—') ?></span>
          </div>
          <div class="profile-meta-item">
            <span class="profile-meta-icon">📞</span>
            <span><?= $currentUser['phone'] ? htmlspecialchars($currentUser['phone']) : '<em style="color:var(--gray-400)">Belum diisi</em>' ?></span>
          </div>
          <div class="profile-meta-item">
            <span class="profile-meta-icon">📅</span>
            <span><span data-id="Bergabung" data-en="Joined">Bergabung</span>: <?= $joinDate ?></span>
          </div>
        </div>
      </div>

      <!-- Quick Nav -->
      <div style="background:white; border-radius:var(--radius-md); box-shadow:var(--shadow-sm); margin-top:16px; overflow:hidden;">
        <a href="pesanan.php" style="display:flex; align-items:center; gap:12px; padding:16px 20px; font-size:14px; font-weight:600; color:var(--text); transition:var(--transition); border-bottom:1px solid var(--gray-200);"
           onmouseover="this.style.background='var(--primary-light)'; this.style.color='var(--primary)'"
           onmouseout="this.style.background=''; this.style.color='var(--text)'">
          📋 <span data-id="Pesanan Saya" data-en="My Bookings">Pesanan Saya</span>
          <span style="margin-left:auto; color:var(--gray-400);">→</span>
        </a>
        <a href="setting.php" style="display:flex; align-items:center; gap:12px; padding:16px 20px; font-size:14px; font-weight:600; color:var(--text); transition:var(--transition); border-bottom:1px solid var(--gray-200);"
           onmouseover="this.style.background='var(--primary-light)'; this.style.color='var(--primary)'"
           onmouseout="this.style.background=''; this.style.color='var(--text)'">
          ⚙️ <span data-id="Pengaturan" data-en="Settings">Pengaturan</span>
          <span style="margin-left:auto; color:var(--gray-400);">→</span>
        </a>
        <a href="logout.php" style="display:flex; align-items:center; gap:12px; padding:16px 20px; font-size:14px; font-weight:600; color:var(--danger); transition:var(--transition);"
           onmouseover="this.style.background='#FFF0F0'"
           onmouseout="this.style.background=''">
          🚪 <span data-id="Keluar" data-en="Logout">Keluar</span>
          <span style="margin-left:auto; color:var(--gray-400);">→</span>
        </a>
      </div>
    </div>

    <!-- ── RIGHT: Edit Forms ── -->
    <div>
      <?php if ($success): ?>
      <div class="auth-success" style="margin-bottom:20px;">✅ <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
      <div class="auth-error" style="margin-bottom:20px;">❌ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <!-- Edit Info -->
      <div class="settings-card">
        <div class="settings-card-header">
          ✏️ <span data-id="Edit Informasi Profil" data-en="Edit Profile Information">Edit Informasi Profil</span>
        </div>
        <div class="settings-card-body">
          <form method="post" id="profileForm">
            <div class="form-row">
              <div class="form-group">
                <label style="font-size:13px; font-weight:600; margin-bottom:6px; display:block;">
                  😊 <span data-id="Nama Lengkap" data-en="Full Name">Nama Lengkap</span> <span style="color:var(--danger)">*</span>
                </label>
                <input class="form-input" type="text" name="name"
                       value="<?= htmlspecialchars($currentUser['name'] ?? '') ?>"
                       placeholder="Nama lengkap" required>
              </div>
              <div class="form-group">
                <label style="font-size:13px; font-weight:600; margin-bottom:6px; display:block;">
                  ✉️ Email <span style="color:var(--danger)">*</span>
                </label>
                <input class="form-input" type="email" name="email"
                       value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>"
                       placeholder="email@contoh.com" required>
              </div>
            </div>
            <div class="form-group">
              <label style="font-size:13px; font-weight:600; margin-bottom:6px; display:block;">
                📞 <span data-id="No. HP" data-en="Phone Number">No. HP</span>
              </label>
              <input class="form-input" type="tel" name="phone"
                     value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>"
                     placeholder="08xx-xxxx-xxxx">
            </div>

            <!-- Username (read-only) -->
            <div class="form-group">
              <label style="font-size:13px; font-weight:600; margin-bottom:6px; display:block;">
                👤 <span data-id="Username" data-en="Username">Username</span>
              </label>
              <input class="form-input" type="text" value="<?= htmlspecialchars($username) ?>" readonly
                     style="background:var(--gray-100); color:var(--gray-500); cursor:not-allowed;">
            </div>

            <button type="submit" class="btn btn-primary">
              💾 <span data-id="Simpan Perubahan" data-en="Save Changes">Simpan Perubahan</span>
            </button>
          </form>
        </div>
      </div>

      <!-- Change Password -->
      <div class="settings-card" style="margin-top:20px;">
        <div class="settings-card-header">
          🔐 <span data-id="Ubah Password" data-en="Change Password">Ubah Password</span>
        </div>
        <div class="settings-card-body">
          <form method="post">
            <!-- Hidden fields to preserve profile data if only changing password -->
            <input type="hidden" name="name"  value="<?= htmlspecialchars($currentUser['name']  ?? '') ?>">
            <input type="hidden" name="email" value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>">
            <input type="hidden" name="phone" value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>">

            <div class="form-row">
              <div class="form-group">
                <label style="font-size:13px; font-weight:600; margin-bottom:6px; display:block;" data-id="Password Lama" data-en="Current Password">Password Lama</label>
                <div style="position:relative;">
                  <input class="form-input" type="password" name="old_password" id="oldPass" placeholder="Password saat ini">
                  <button type="button" onclick="togglePass('oldPass', 'btnOld')" id="btnOld" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);border:none;background:transparent;cursor:pointer;font-size:18px;color:var(--gray-400);">👁</button>
                </div>
              </div>
              <div class="form-group">
                <label style="font-size:13px; font-weight:600; margin-bottom:6px; display:block;" data-id="Password Baru" data-en="New Password">Password Baru</label>
                <div style="position:relative;">
                  <input class="form-input" type="password" name="new_password" id="newPass" placeholder="Min. 6 karakter">
                  <button type="button" onclick="togglePass('newPass', 'btnNew')" id="btnNew" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);border:none;background:transparent;cursor:pointer;font-size:18px;color:var(--gray-400);">👁</button>
                </div>
              </div>
            </div>
            <p style="font-size:12px; color:var(--text-muted); margin-bottom:16px;">
              💡 Kosongkan field password jika tidak ingin menggantinya.
            </p>
            <button type="submit" class="btn btn-outline">
              🔐 <span data-id="Update Password" data-en="Update Password">Update Password</span>
            </button>
          </form>
        </div>
      </div>
    </div>
    <!-- /RIGHT -->

  </div>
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
function togglePass(inputId, btnId) {
  const inp = document.getElementById(inputId);
  const btn = document.getElementById(btnId);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  btn.textContent = inp.type === 'password' ? '👁' : '🙈';
}
</script>
</body>
</html>
