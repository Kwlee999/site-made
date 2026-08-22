<?php
include '../database/config.php';
requireLogin();

$userId   = $_SESSION['user_id'];
$error    = '';
$success  = '';

// Ambil data profil saat ini
$stmt = mysqli_prepare($koneksi, "SELECT name, email, photo FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $curName, $curEmail, $curPhoto);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $newPass = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $removePhoto = isset($_POST['remove_photo']);

    if ($name === '' || $email === '') {
        $error = 'Nama dan email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $chk = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ? AND id <> ?");
        mysqli_stmt_bind_param($chk, 'si', $email, $userId);
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);
        if (mysqli_stmt_num_rows($chk) > 0) {
            $error = 'Email sudah digunakan oleh akun lain.';
        }
        mysqli_stmt_close($chk);
    }

    $passHash = null;
    if ($error === '' && $newPass !== '') {
        if (strlen($newPass) < 6) {
            $error = 'Password minimal 6 karakter.';
        } elseif ($newPass !== $confirm) {
            $error = 'Konfirmasi password tidak cocok.';
        } else {
            $passHash = password_hash($newPass, PASSWORD_DEFAULT);
        }
    }

    $photoName = $curPhoto;

    // Upload / ganti foto
    if ($error === '' && isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $file    = $_FILES['photo'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo   = new finfo(FILEINFO_MIME_TYPE);
        $mime    = $finfo->file($file['tmp_name']);

        if ($file['size'] > $maxSize) {
            $error = 'Ukuran foto maksimal 2MB.';
        } elseif (!in_array($mime, $allowed, true)) {
            $error = 'Format foto harus JPG, PNG, GIF, atau WEBP.';
        } else {
            $extMap   = ['image/gif' => 'gif', 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $photoName = uniqid('p_') . '.' . $extMap[$mime];
            $dest      = __DIR__ . '/uploads/' . $photoName;
            if (!move_uploaded_file($file['tmp_name'], $dest)) {
                $error = 'Gagal mengunggah foto.';
            } else {
                if ($curPhoto && $curPhoto !== $photoName && file_exists(__DIR__ . '/uploads/' . $curPhoto)) {
                    @unlink(__DIR__ . '/uploads/' . $curPhoto);
                }
            }
        }
    }

    // Hapus foto
    if ($error === '' && $removePhoto && $curPhoto) {
        if (file_exists(__DIR__ . '/uploads/' . $curPhoto)) {
            @unlink(__DIR__ . '/uploads/' . $curPhoto);
        }
        $photoName = null;
    }

    // Simpan perubahan
    if ($error === '') {
        if ($passHash !== null) {
            $up = mysqli_prepare($koneksi, "UPDATE users SET name = ?, email = ?, photo = ?, password = ? WHERE id = ?");
            mysqli_stmt_bind_param($up, 'ssssi', $name, $email, $photoName, $passHash, $userId);
        } else {
            $up = mysqli_prepare($koneksi, "UPDATE users SET name = ?, email = ?, photo = ? WHERE id = ?");
            mysqli_stmt_bind_param($up, 'sssi', $name, $email, $photoName, $userId);
        }

        if (mysqli_stmt_execute($up)) {
            $_SESSION['name']  = $name;
            $_SESSION['email'] = $email;
            $_SESSION['photo'] = $photoName;
            $curName  = $name;
            $curEmail = $email;
            $curPhoto = $photoName;
            $success  = 'Profil berhasil diperbarui.';
        } else {
            $error = 'Gagal menyimpan perubahan.';
        }
        mysqli_stmt_close($up);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Akun</title>
    <link rel="stylesheet" href="../assets/home.css">
    <link rel="stylesheet" href="../assets/account-nav.css">
    <link rel="stylesheet" href="../assets/profile.css">
</head>

<body>
    <nav id="navbar">
        <div class="logo">DashboardUI</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <?php include '../inc/account-nav.php'; ?>
        </ul>
    </nav>

    <div class="profile-wrap">
        <div class="profile-card">
            <h2>Profile Akun</h2>

            <?php if ($success): ?>
                <div class="auth-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="auth-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="profile-photo">
                    <?php if ($curPhoto): ?>
                        <img class="nav-avatar" src="uploads/<?php echo htmlspecialchars($curPhoto); ?>" alt="Foto profil">
                    <?php else: ?>
                        <span class="nav-avatar"><?php
                            $init = '';
                            foreach (explode(' ', trim($curName)) as $p) { $init .= mb_strtoupper(mb_substr($p, 0, 1)); }
                            echo htmlspecialchars(substr($init, 0, 2));
                        ?></span>
                    <?php endif; ?>
                    <div>
                        <label class="file-label" for="photo">Foto Profil</label>
                        <input type="file" id="photo" name="photo" accept="image/*">
                        <?php if ($curPhoto): ?>
                            <label class="remove-check"><input type="checkbox" name="remove_photo"> Hapus foto</label>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($curName); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($curEmail); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password Baru (kosongkan jika tidak diubah)</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter">
                </div>

                <div class="form-group">
                    <label for="confirm">Konfirmasi Password Baru</label>
                    <input type="password" id="confirm" name="confirm" placeholder="Ulangi password baru">
                </div>

                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <a href="index.php" class="btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</body>

</html>
