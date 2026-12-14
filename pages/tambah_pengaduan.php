<?php
require '../config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) ke('../auth/login.php');
wajib('mahasiswa'); // khusus mahasiswa
$d = ['kategori' => input('kategori'), 'judul' => input('judul'), 'isi' => input('isi'), 'anonim' => !empty($_POST['anonim'])];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $error = validasi_laporan($d);
    if (!$error) [$foto, $error] = upload_foto($_FILES['foto'] ?? []);
    if (!$error) {
        q('INSERT INTO pengaduan (user_id, kategori_id, judul_laporan, isi_laporan, bukti_foto, anonim) VALUES (?, ?, ?, ?, ?, ?)',
          [user()['id'], $d['kategori'], $d['judul'], $d['isi'], $foto, (int)$d['anonim']]);
        $id = $pdo->lastInsertId();
        $r = q('SELECT id, tanggal_lapor FROM pengaduan WHERE id = ?', [$id])->fetch();
        pesan('Pengaduan diterima. Kode tiket Anda: ' . kode($r));
        ke('dashboard.php?id=' . $id);
    }
}
kepala('Ajukan pengaduan', 'tambah_pengaduan'); ?>
<div class="hero"><h1>Suara mahasiswa, ditindaklanjuti.</h1>
<p class="lead">Laporkan masalah fasilitas, akademik, atau layanan kampus. Anda akan mendapat kode tiket untuk memantau penanganannya.</p></div>
<div class="grid">
  <section class="card"><h2>Ajukan pengaduan</h2><p class="err" role="alert"><?= e($error) ?></p><?php form_laporan($d) ?></section>
  <aside class="card"><h2>Alur penanganan</h2><ol class="steps">
    <li><i class="dot"></i><div><b>Pending</b><span>Pengaduan masuk, mendapat kode tiket, dan menunggu diperiksa.</span></div></li>
    <li><i class="dot"></i><div><b>Diproses</b><span>Unit terkait menangani masalah.</span></div></li>
    <li><i class="dot"></i><div><b>Selesai</b><span>Tanggapan akhir dikirim kepada Anda.</span></div></li>
  </ol></aside>
</div>
<?php kaki();
