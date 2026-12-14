<?php
const STATUS = ['Pending', 'Diproses', 'Selesai'];
const DIR_UPLOAD = __DIR__ . '/../assets/uploads/';
const UKURAN_MAKS_FOTO = 2097152; // 2 MB

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function q($sql, $p = []) { global $pdo; $st = $pdo->prepare($sql); $st->execute($p); return $st; }
function ke($url) { header("Location: $url"); exit; }
function pesan($teks, $jenis = '') { $_SESSION['pesan'] = [$teks, $jenis]; }
function user() { return $_SESSION['user'] ?? null; }
function admin() { return (user()['role'] ?? '') === 'admin'; }
function wajib($role = null) {
    if (!user()) ke('../auth/login.php');
    if ($role && user()['role'] !== $role) ke('../pages/dashboard.php');
}
function csrf() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function cek_csrf() {
    if (!$_POST && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) exit('File terlalu besar. Maksimal 2 MB. Kembali dan coba lagi.');
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) exit('Sesi tidak valid. Muat ulang halaman lalu coba lagi.');
}
function input($k, $sumber = null) {
    $v = ($sumber ?? $_POST)[$k] ?? '';
    return is_string($v) ? trim($v) : '';
}
function panjang($s) { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s); }
function kode($r) { return e(sprintf('ADU-%s-%03d', substr($r['tanggal_lapor'], 0, 4), $r['id'])); }
function kategori() { return q('SELECT * FROM kategori ORDER BY nama_kategori')->fetchAll(); }

// Mengembalikan [nama_file, pesan_error]
function upload_foto($f) {
    $err = $f['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_NO_FILE) return [null, 'Lampirkan foto bukti.'];
    if ($err !== UPLOAD_ERR_OK || $f['size'] > UKURAN_MAKS_FOTO) return [null, 'Unggah gagal. Ukuran foto maksimal 2 MB.'];
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $info = @getimagesize($f['tmp_name']);
    if (!in_array($ext, ['jpg', 'jpeg', 'png']) || !$info || !in_array($info['mime'], ['image/jpeg', 'image/png']))
        return [null, 'Foto harus berformat JPG, JPEG, atau PNG.'];
    // Nama unik agar file dengan nama sama tidak saling menimpa
    $nama = uniqid('bukti_', true) . '_' . bin2hex(random_bytes(4)) . ($info['mime'] === 'image/png' ? '.png' : '.jpg');
    if (!move_uploaded_file($f['tmp_name'], DIR_UPLOAD . $nama)) return [null, 'Foto tidak bisa disimpan. Periksa izin folder assets/uploads.'];
    return [$nama, null];
}
function hapus_foto($nama) {
    if ($nama && is_file(DIR_UPLOAD . basename($nama))) unlink(DIR_UPLOAD . basename($nama));
}
function validasi_laporan($d) {
    if ($d['judul'] === '' || panjang($d['judul']) > 150 || panjang($d['isi']) < 15) return 'Lengkapi judul dan uraian (minimal 15 karakter).';
    if (!q('SELECT 1 FROM kategori WHERE id = ?', [$d['kategori']])->fetch()) return 'Pilih kategori.';
    return null;
}
function form_laporan($d, $edit = false) { ?>
  <form method="post" enctype="multipart/form-data">
    <?= csrf() ?>
    <div class="row">
      <div><label for="nama">Nama</label><input id="nama" value="<?= e(user()['nama']) ?>" readonly></div>
      <div><label for="nim">NIM</label><input id="nim" value="<?= e(user()['nim']) ?>" readonly></div>
    </div>
    <div class="chk"><input type="checkbox" id="anon" name="anonim" value="1" <?= $d['anonim'] ? 'checked' : '' ?>>
      <label for="anon" style="margin:0;font-weight:400">Sembunyikan identitas saya (tampil sebagai Anonim)</label></div>
    <div class="row">
      <div><label for="kat">Kategori</label><select id="kat" name="kategori" required>
        <?php foreach (kategori() as $k): ?>
          <option value="<?= $k['id'] ?>" <?= $d['kategori'] == $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
        <?php endforeach ?></select></div>
      <div><label for="jud">Judul</label><input id="jud" name="judul" maxlength="150" value="<?= e($d['judul']) ?>" required></div>
    </div>
    <label for="isi">Uraian pengaduan</label>
    <textarea id="isi" name="isi" minlength="15" required placeholder="Ceritakan apa yang terjadi, di mana, dan kapan."><?= e($d['isi']) ?></textarea>
    <label for="foto">Foto bukti (JPG/PNG, maks. 2 MB)<?= $edit ? ', kosongkan jika tidak diganti' : '' ?></label>
    <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" <?= $edit ? '' : 'required' ?>>
    <button class="btn"><?= $edit ? 'Simpan perubahan' : 'Kirim pengaduan' ?></button>
  </form>
<?php }

function kepala($judul, $aktif = '', $auth = false) {
    $p = $_SESSION['pesan'] ?? null; unset($_SESSION['pesan']); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> – SuaraKampus</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="<?= $auth ? 'onauth' : '' ?>">
<header><div class="w"><div class="logo">SuaraKampus</div>
<?php if (user()):
    $menu = admin() ? ['dashboard' => 'Admin', 'kategori' => 'Kategori']
                    : ['tambah_pengaduan' => 'Ajukan', 'dashboard' => 'Lacak']; ?>
<div class="tools"><nav aria-label="Menu utama">
<?php foreach ($menu as $f => $t): ?><a href="../pages/<?= $f ?>.php" aria-current="<?= $aktif === $f ? 'true' : 'false' ?>"><?= $t ?></a><?php endforeach ?>
</nav><div class="akun"><span class="hint">Halo, <?= e(user()['nama']) ?></span>
<form method="post" action="../auth/logout.php"><?= csrf() ?><button class="btn o s">Keluar</button></form></div></div>
<?php endif ?>
</div></header>
<main class="w">
<?php if ($p): ?><p class="msg <?= e($p[1]) ?>" role="alert"><?= e($p[0]) ?></p><?php endif;
}
function kaki() { ?>
</main>
<footer><div class="w">SuaraKampus · Sistem Pengaduan Mahasiswa</div></footer>
<script>
document.querySelectorAll('[data-yakin]').forEach(b => b.addEventListener('click', ev => {
  if (!confirm(b.dataset.yakin)) ev.preventDefault();
}));
</script>
</body></html>
<?php }
