<?php
// Partial navbar akun (dipakai di user/ dan admin/).
// Menampilkan avatar + nama, dan dropdown info akun, link profil, dan tombol pindah antar portal.
$accName  = $_SESSION['name'] ?? 'User';
$accEmail = $_SESSION['email'] ?? '';
$accRole  = $_SESSION['role'] ?? 'user';
$accPhoto = $_SESSION['photo'] ?? '';
$accInit  = '';
foreach (explode(' ', trim($accName)) as $part) {
    $accInit .= mb_strtoupper(mb_substr($part, 0, 1));
}
$accInit = substr($accInit, 0, 2);

// Tentukan base path (berbeda untuk user/ vs admin/)
$isAdmin     = basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'admin';
$uploadBase  = $isAdmin ? '../user/uploads/' : 'uploads/';
$profileLink = $isAdmin ? '../user/profile.php' : 'profile.php';
?>
<li class="account-menu">
  <button type="button" class="account-btn" onclick="toggleAccountMenu(event)">
    <?php if ($accPhoto): ?>
      <img class="nav-avatar" src="<?php echo htmlspecialchars($uploadBase . $accPhoto); ?>" alt="Foto profil">
    <?php else: ?>
      <span class="nav-avatar"><?php echo htmlspecialchars($accInit); ?></span>
    <?php endif; ?>
    <span class="nav-account-name"><?php echo htmlspecialchars($accName); ?></span>
  </button>
  <div class="account-dropdown" id="accountDropdown">
    <div class="account-head">
      <?php if ($accPhoto): ?>
        <img class="nav-avatar lg" src="<?php echo htmlspecialchars($uploadBase . $accPhoto); ?>" alt="Foto profil">
      <?php else: ?>
        <span class="nav-avatar lg"><?php echo htmlspecialchars($accInit); ?></span>
      <?php endif; ?>
      <div class="account-id">
        <div class="acc-name"><?php echo htmlspecialchars($accName); ?></div>
        <div class="acc-email"><?php echo htmlspecialchars($accEmail); ?></div>
      </div>
    </div>
    <div class="account-row">
      <span>Role</span>
      <span class="acc-badge"><?php echo htmlspecialchars($accRole); ?></span>
    </div>
    <a href="<?php echo htmlspecialchars($profileLink); ?>" class="acc-profile">Profile</a>
    <?php if ($accRole === 'admin'): ?>
      <a href="../user/index.php" class="acc-admin">Pindah ke Web User</a>
    <?php else: ?>
      <a href="../admin/pn-admin.php" class="acc-admin">Ganti ke Admin Panel</a>
    <?php endif; ?>
    <a href="../login-error/auth-error.php?logout=1" class="acc-logout">Logout</a>
  </div>
</li>

<script>
  function toggleAccountMenu(event) {
    event.stopPropagation();
    const dd = document.getElementById('accountDropdown');
    if (dd) dd.classList.toggle('open');
  }

  document.addEventListener('click', (e) => {
    const menu = document.querySelector('.account-menu');
    const dd = document.getElementById('accountDropdown');
    if (menu && dd && !menu.contains(e.target)) {
      dd.classList.remove('open');
    }
  });
</script>
