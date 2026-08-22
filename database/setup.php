<?php
// Script sekali-pakai: buat database, tabel users, dan seed akun contoh.
// Jalankan sekali lewat CLI atau browser, lalu hapus file ini.
$host     = "localhost";
$username = "root";
$password = "";

$koneksi = mysqli_connect($host, $username, $password);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$database = "db_anggota";
mysqli_query($koneksi, "CREATE DATABASE IF NOT EXISTS `$database`")
    or die("Gagal membuat database: " . mysqli_error($koneksi));
mysqli_select_db($koneksi, $database);

$sql = "CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($koneksi, $sql)
    or die("Gagal membuat tabel users: " . mysqli_error($koneksi));

$adminHash = password_hash("admin123", PASSWORD_DEFAULT);
$userHash  = password_hash("user123", PASSWORD_DEFAULT);

mysqli_query($koneksi,
    "INSERT IGNORE INTO users (name, email, password, role) VALUES
     ('Admin Utama', 'admin@company.com', '$adminHash', 'admin'),
     ('Member Biasa', 'user@company.com', '$userHash', 'user')"
) or die("Gagal seed data: " . mysqli_error($koneksi));

echo "Setup berhasil. Database '$database' dan tabel 'users' siap.\n";
echo "Admin : admin@company.com / admin123\n";
echo "User  : user@company.com  / user123\n";
