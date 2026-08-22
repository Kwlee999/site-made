<?php
include '../database/config.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilih Portal - Admin</title>
  <link rel="stylesheet" href="../assets/pn-admin.css">
  <link rel="stylesheet" href="../assets/account-nav.css">
</head>
<body>

  <!-- Minimal Info Admin + Account Navbar -->
  <div class="admin-bar">
    <span class="logo">AppUI</span>
    <ul class="nav-links">
      <?php include '../inc/account-nav.php'; ?>
    </ul>
  </div>

  <!-- Role Selection Panel (Hanya muncul untuk role admin) [source: 4] -->
  <div class="modal-overlay active" id="panelModal">
    <div class="modal-card">
      <h2>Pilih Portal Website</h2>
      <p class="subheading" style="margin-bottom: 0;">Akun Anda memiliki akses Admin. Silakan pilih antarmuka yang ingin dibuka.</p>

      <div class="panel-options">
        <a href="../user/index.php" class="panel-option-btn">
          <div class="panel-info">
            <h4>Web User</h4>
            <p>Tampilan publik & pengalaman pengguna</p>
          </div>
          <span>&rarr;</span>
        </a>

        <a href="db-admin.php" class="panel-option-btn">
          <div class="panel-info">
            <h4>Web Admin</h4>
            <p>Akses dashboard manajemen & sistem</p>
          </div>
          <span>&rarr;</span>
        </a>
      </div>
    </div>
  </div>

</body>
</html>
