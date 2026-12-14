<?php
// Konfigurasi standar localhost (XAMPP/Laragon): user "root", password kosong.
// Sesuaikan hanya jika konfigurasi MySQL Anda berbeda.
$host = 'localhost';
$db = 'suarakampus';
$dbUser = 'root';
$dbPass = 'di isi sesuai password mysql masing masing';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $ex) {
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database.sql sudah diimpor.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
require __DIR__ . '/fungsi.php';
