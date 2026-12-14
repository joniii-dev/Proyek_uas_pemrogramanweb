<?php
require '../config/koneksi.php';
if (user()) ke('../pages/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $id = input('identitas');
    $u = q('SELECT * FROM users WHERE nim = ? OR email = ? LIMIT 1', [$id, $id])->fetch();
    if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama_lengkap'], 'nim' => $u['nim'], 'role' => $u['role']];
        ke('../pages/dashboard.php');
    }
    $error = 'NIM/email atau kata sandi salah.';
}
kepala('Masuk', '', true); ?>
<section class="auth"><div class="hero"><h1>Masuk ke SuaraKampus.</h1></div>
<div class="card">
  <div class="tabs"><a class="btn s" href="login.php">Masuk</a><a class="btn o s" href="register.php">Daftar</a></div>
  <form method="post"><?= csrf() ?>
    <label for="id">NIM atau email</label><input id="id" name="identitas" autocomplete="username" required>
    <label for="pw">Kata sandi</label><input id="pw" name="password" type="password" autocomplete="current-password" required>
    <button class="btn">Masuk</button>
  </form>
  <p class="err" role="alert"><?= e($error) ?></p>
</div></section>
<?php kaki();
