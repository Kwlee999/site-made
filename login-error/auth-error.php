<?php
include '../database/config.php';

/** @var mysqli $koneksi */
$error   = '';
$message = '';
$mode    = 'login';

// Logout: hancurkan session dan tampilkan form login bersih
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode     = $_POST['mode'] ?? 'login';
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($mode === 'register') {
        // ---- REGISTRASI ----
        $name = trim($_POST['name'] ?? '');

        if ($name === '' || $email === '' || $password === '') {
            $error = 'Silakan isi nama, email, dan password.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } else {
            $check = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ?");
            mysqli_stmt_bind_param($check, 's', $email);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) > 0) {
                $error = 'Email sudah terdaftar.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins  = mysqli_prepare($koneksi, "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
                mysqli_stmt_bind_param($ins, 'sss', $name, $email, $hash);
                if (mysqli_stmt_execute($ins)) {
                    $message = 'Registrasi berhasil! Silakan login dengan akun Anda.';
                    $mode    = 'login';
                } else {
                    $error = 'Gagal registrasi. Silakan coba lagi.';
                }
                mysqli_stmt_close($ins);
            }
            mysqli_stmt_close($check);
        }
    } else {
        // ---- LOGIN ----
        if ($email !== '' && $password !== '') {
            $stmt = mysqli_prepare($koneksi, "SELECT id, name, email, password, role, photo FROM users WHERE email = ?");
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            $id = $name = $emailDb = $role = $photoDb = null;
            /** @var string $hash */
            $hash = '';
            mysqli_stmt_bind_result($stmt, $id, $name, $emailDb, $hash, $role, $photoDb);

            if (mysqli_stmt_fetch($stmt)) {
                if (password_verify($password, $hash)) {
                    $_SESSION['user_id'] = $id;
                    $_SESSION['name']    = $name;
                    $_SESSION['email']   = $emailDb;
                    $_SESSION['role']    = $role;
                    $_SESSION['photo']   = $photoDb;

                    if ($role === 'admin') {
                        header('Location: ../admin/pn-admin.php');
                        exit;
                    } else {
                        header('Location: ../user/index.php');
                        exit;
                    }
                }
            }
            mysqli_stmt_close($stmt);
            $error = 'Email atau password salah.';
        } else {
            $error = 'Silakan isi email dan password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth & Error Handling Module</title>
    <link rel="stylesheet" href="../assets/au-er.css">
</head>

<body>

    <!-- Split-Screen Auth View[cite: 3] -->
    <main id="authView" class="auth-container fade-in visible">

        <!-- Left: Form Area[cite: 3] -->
        <div class="auth-form-panel">
            <div class="auth-header">
                <h2 id="formTitle">Sign In</h2>
                <p id="formSubtitle">Enter your credentials to access your account dashboard.</p>
            </div>

            <?php if ($error): ?>
                <div class="auth-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($message): ?>
                <div class="auth-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form class="auth-form" method="POST" action="">
                <input type="hidden" name="mode" id="modeInput" value="<?php echo htmlspecialchars($mode); ?>">

                <div class="form-group hidden" id="nameGroup">
                    <label for="name">Full name</label>
                    <input type="text" id="name" name="name" placeholder="John Doe" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="name@company.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-primary" id="submitBtn">Sign In</button>
            </form>

            <div class="auth-toggle">
                <span id="toggleText">Don't have an account?</span>
                <a href="#" id="toggleBtn" onclick="toggleAuthMode(event)">Sign Up</a>
            </div>
        </div>

        <!-- Right: Visual Graphic Area[cite: 3] -->
        <div class="auth-visual-panel">
            <div class="ui-graphic-card">
                <div class="graphic-line accent"></div>
                <div class="graphic-line medium"></div>
                <div class="graphic-line short"></div>
                <div style="margin-top: 1.5rem;" class="graphic-line"></div>
                <div class="graphic-line short"></div>
            </div>
        </div>

    </main>

    <!-- Error 404 View (Fallback jika koneksi database gagal) -->
    <section id="errorView" class="error-container fade-in hidden">
        <div class="error-code">404</div>
        <h1 class="error-title">Page Not Found</h1>
        <p class="error-description">
            We couldn't process your sign-in connection or locate the requested resource. The service might be temporarily unavailable or the page was moved.[cite: 3]
        </p>
        <div class="cta-container">
            <button onclick="resetToAuth()" class="btn-primary" style="padding: 0.85rem 1.5rem;">Go Back Home</button>
            <button onclick="contactSupport()" class="btn-secondary">Contact Support</button>
        </div>
    </section>

    <script>
        let isSignUp = (document.getElementById('modeInput').value === 'register');

        function applyMode(signUp) {
            isSignUp = signUp;
            const title = document.getElementById('formTitle');
            const subtitle = document.getElementById('formSubtitle');
            const submitBtn = document.getElementById('submitBtn');
            const toggleText = document.getElementById('toggleText');
            const toggleBtn = document.getElementById('toggleBtn');
            const nameGroup = document.getElementById('nameGroup');
            const nameInput = document.getElementById('name');
            const modeInput = document.getElementById('modeInput');

            modeInput.value = signUp ? 'register' : 'login';

            if (signUp) {
                title.textContent = 'Create Account';
                subtitle.textContent = 'Get started with your free account today.';
                submitBtn.textContent = 'Sign Up';
                toggleText.textContent = 'Already have an account?';
                toggleBtn.textContent = 'Sign In';
                nameGroup.classList.remove('hidden');
                nameInput.setAttribute('required', 'required');
            } else {
                title.textContent = 'Sign In';
                subtitle.textContent = 'Enter your credentials to access your account dashboard.';
                submitBtn.textContent = 'Sign In';
                toggleText.textContent = "Don't have an account?";
                toggleBtn.textContent = 'Sign Up';
                nameGroup.classList.add('hidden');
                nameInput.removeAttribute('required');
            }
        }

        function toggleAuthMode(event) {
            event.preventDefault();
            applyMode(!isSignUp);
        }

        // Sesuaikan tampilan dengan mode terakhir (mis. setelah validasi gagal)
        applyMode(isSignUp);

        function resetToAuth() {
            const errorView = document.getElementById('errorView');
            errorView.classList.remove('visible');
            errorView.classList.add('hidden');

            const authView = document.getElementById('authView');
            authView.classList.remove('hidden');
            authView.classList.add('visible');
        }

        function contactSupport() {
            alert('Redirecting to support desk...');
        }
    </script>
</body>

</html>
