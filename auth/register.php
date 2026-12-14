<?php
require '../config/koneksi.php';
if (user()) ke('../pages/dashboard.php');
$error = ''; $nama = input('nama'); $nim = input('nim'); $email = input('email');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $pw = (string)($_POST['password'] ?? '');
    if ($nama === '' || strlen($nama) > 100 || !preg_match('/^\d{5,15}$/', $nim)) $error = 'Isi nama lengkap dan NIM (5 sampai 15 digit angka).';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) $error = 'Format email tidak valid.';
    elseif (strlen($pw) < 6) $error = 'Kata sandi minimal 6 karakter.';
    elseif ($pw !== ($_POST['password2'] ?? '')) $error = 'Kata sandi dan pengulangannya tidak sama.';
    elseif (q('SELECT 1 FROM users WHERE nim = ? OR email = ?', [$nim, $email])->fetch()) $error = 'NIM atau email sudah terdaftar.';
    else {
        q('INSERT INTO users (nim, nama_lengkap, email, password) VALUES (?, ?, ?, ?)',
          [$nim, $nama, $email, password_hash($pw, PASSWORD_DEFAULT)]);
        pesan('Akun dibuat. Silakan masuk.');
        ke('login.php');
    }
}
kepala('Daftar', '', true); ?>
<section class="auth"><div class="hero"><h1>Daftar akun mahasiswa.</h1></div>
<div class="card">
  <div class="tabs"><a class="btn o s" href="login.php">Masuk</a><a class="btn s" href="register.php">Daftar</a></div>
  <form method="post"><?= csrf() ?>
    <label for="nama">Nama lengkap</label><input id="nama" name="nama" value="<?= e($nama) ?>" required>
    <label for="nim">NIM</label><input id="nim" name="nim" inputmode="numeric" value="<?= e($nim) ?>" required>
    <label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($email) ?>" required>
    <label for="pw">Kata sandi</label><input id="pw" name="password" type="password" autocomplete="new-password" required>
    <label for="pw2">Ulangi kata sandi</label><input id="pw2" name="password2" type="password" autocomplete="new-password" required>
    <button class="btn">Buat akun</button>
  </form>
  <p class="err" role="alert"><?= e($error) ?></p>
</div></section>
<?php kaki();
