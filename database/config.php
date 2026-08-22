<?php
// Konfigurasi Database
$host     = "localhost";      // Biasanya 'localhost' jika database & web di server yang sama
$username = "root";           // Username database (sesuaikan dengan hosting)
$password = "";               // Password database (sesuaikan)
$database = "db_anggota"; // Nama database kamu

// Membuat Koneksi
$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek Koneksi
if (!$koneksi) {
    die("Koneksi ke Database Gagal: " . mysqli_connect_error());
}
// echo "Koneksi Berhasil!"; // Buka komentar ini jika ingin tes koneksi

// Mulai session agar status login & role bisa dipakai di semua halaman.
// Cookie di-set ke path "/" (seluruh domain) agar login tetap persisten
// saat pindah antar folder (login-error/, user/, admin/).
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Helper: paksa user sudah login, kalau belum arahkan ke halaman login
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login-error/auth-error.php");
        exit;
    }
}

// Helper: paksa role tertentu (mis. 'admin'), kalau tidak sesuai arahkan ke login
function requireRole($role) {
    requireLogin();
    if (($_SESSION['role'] ?? '') !== $role) {
        header("Location: ../login-error/auth-error.php");
        exit;
    }
}

// Daftar tugas/jabatan yang bisa diberikan ke anggota
$USER_TASKS = ['ketua', 'sekretaris', 'bendahara', 'dokumenter', 'anggota biasa'];

// Label tampilan untuk setiap tugas
$TASK_LABELS = [
    'ketua'        => 'Ketua',
    'sekretaris'   => 'Sekretaris',
    'bendahara'    => 'Bendahara',
    'dokumenter'   => 'Dokumenter',
    'anggota biasa' => 'Anggota Biasa',
];

function taskLabel($t) {
    global $TASK_LABELS;
    return $TASK_LABELS[$t] ?? ucwords($t);
}
?>