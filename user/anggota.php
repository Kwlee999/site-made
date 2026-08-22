<?php
include '../database/config.php';
requireLogin();

$uid = $_SESSION['user_id'];

$stmt = mysqli_prepare($koneksi, "SELECT name, email, role, photo, created_at FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $name, $email, $role, $photo, $createdAt);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$total  = (mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM users")))[0];
$admins = (mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM users WHERE role = 'admin'")))[0];
$year   = $createdAt ? date('Y', strtotime($createdAt)) : date('Y');

// Inisial untuk avatar fallback
$init = '';
foreach (explode(' ', trim($name)) as $p) { $init .= mb_strtoupper(mb_substr($p, 0, 1)); }
$init = substr($init, 0, 2);

$members = mysqli_query($koneksi, "SELECT id, name, photo, task FROM users ORDER BY FIELD(task,'ketua','sekretaris','bendahara','dokumenter','anggota biasa'), name");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota</title>
    <link rel="stylesheet" href="../assets/home.css">
    <link rel="stylesheet" href="../assets/account-nav.css">
    <link rel="stylesheet" href="../assets/anggota.css">
</head>

<body>
    <nav id="navbar">
        <div class="logo">DashboardUI</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="profile.php">Profile</a></li>
            <?php include '../inc/account-nav.php'; ?>
        </ul>
    </nav>

    <div class="anggota-wrap">
        <h1 class="anggota-title">Statistik Akun</h1>
        <p class="anggota-sub">Ringkasan data keanggotaan Anda di DashboardUI.</p>

        <div class="stats-bar">

            <!-- Kartu Akun: ikon = foto profil, label = nama akun -->
            <div class="stat-card account-card">
                <div class="stat-photo">
                    <?php if ($photo): ?>
                        <img src="uploads/<?php echo htmlspecialchars($photo); ?>" alt="Foto profil">
                    <?php else: ?>
                        <span class="stat-initials"><?php echo htmlspecialchars($init); ?></span>
                    <?php endif; ?>
                </div>
                <div class="stat-number">#<?php echo htmlspecialchars($uid); ?></div>
                <div class="stat-label"><?php echo htmlspecialchars($name); ?></div>
                <div class="stat-tag"><?php echo htmlspecialchars($role === 'admin' ? 'Administrator' : 'Member'); ?></div>
            </div>

            <!-- Total Anggota -->
            <div class="stat-card">
                <div class="stat-icon">&#128101;</div>
                <div class="stat-number"><?php echo number_format($total); ?></div>
                <div class="stat-label">Total Anggota</div>
            </div>

            <!-- Admin -->
            <div class="stat-card">
                <div class="stat-icon">&#128737;</div>
                <div class="stat-number"><?php echo number_format($admins); ?></div>
                <div class="stat-label">Admin</div>
            </div>

            <!-- Bergabung -->
            <div class="stat-card">
                <div class="stat-icon">&#10003;</div>
                <div class="stat-number"><?php echo htmlspecialchars($year); ?></div>
                <div class="stat-label">Bergabung</div>
            </div>

        </div>

        <h2 class="anggota-title roster-title">Daftar Anggota</h2>
        <div class="roster">
            <?php while ($m = mysqli_fetch_assoc($members)): ?>
                <div class="roster-item">
                    <div class="roster-info">
                        <div class="roster-name"><?php echo htmlspecialchars($m['name']); ?></div>
                        <div class="roster-task"><?php echo htmlspecialchars(taskLabel($m['task'])); ?></div>
                    </div>
                    <div class="roster-photo">
                        <?php if ($m['photo']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($m['photo']); ?>" alt="Foto <?php echo htmlspecialchars($m['name']); ?>">
                        <?php else: ?>
                            <?php
                                $mi = '';
                                foreach (explode(' ', trim($m['name'])) as $p) { $mi .= mb_strtoupper(mb_substr($p, 0, 1)); }
                                echo htmlspecialchars(substr($mi, 0, 2));
                            ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>

</html>
