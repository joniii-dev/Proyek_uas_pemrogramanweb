<?php
require '../config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) ke('../auth/login.php');
wajib(); // pemilik laporan atau admin (dicek di bawah)
$id = (int)input('id', $_GET);
$r = q('SELECT * FROM pengaduan WHERE id = ?', [$id])->fetch();
if (!$r || (!admin() && ($r['user_id'] != user()['id'] || $r['status'] !== 'Pending'))) {
    pesan('Pengaduan tidak ditemukan atau sudah tidak bisa diubah.', 'er');
    ke('dashboard.php');
}
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post) cek_csrf();
$error = '';

if (admin()) {
    if ($post) {
        if (input('aksi') === 'arsip') {
            q("UPDATE pengaduan SET diarsipkan = 1 - diarsipkan WHERE id = ? AND status = 'Selesai'", [$id]);
            pesan('Arsip diperbarui.');
        } elseif (in_array(input('status'), STATUS)) {
            // Laporan yang dibuka kembali otomatis keluar dari arsip
            q("UPDATE pengaduan SET status = ?, tanggapan_admin = ?, diarsipkan = IF(? = 'Selesai', diarsipkan, 0) WHERE id = ?",
              [input('status'), input('tanggapan') ?: null, input('status'), $id]);
            pesan('Status dan tanggapan disimpan.');
        }
    }
    ke('dashboard.php');
}

$d = ['kategori' => $r['kategori_id'], 'judul' => $r['judul_laporan'], 'isi' => $r['isi_laporan'], 'anonim' => $r['anonim']];
if ($post) {
    $d = ['kategori' => input('kategori'), 'judul' => input('judul'), 'isi' => input('isi'), 'anonim' => !empty($_POST['anonim'])];
    $error = validasi_laporan($d);
    $foto = $r['bukti_foto']; $baru = null;
    if (!$error && ($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        [$baru, $error] = upload_foto($_FILES['foto']);
        if ($baru) $foto = $baru;
    }
    if (!$error) {
        $ok = q("UPDATE pengaduan SET kategori_id = ?, judul_laporan = ?, isi_laporan = ?, bukti_foto = ?, anonim = ?
                 WHERE id = ? AND user_id = ? AND status = 'Pending'",
                [$d['kategori'], $d['judul'], $d['isi'], $foto, (int)$d['anonim'], $id, user()['id']])->rowCount() > 0;
        // Foto lama dihapus (unlink) jika foto diganti; foto baru dibuang jika update gagal
        if ($baru) hapus_foto($ok ? $r['bukti_foto'] : $baru);
        pesan('Perubahan disimpan.');
        ke('dashboard.php?id=' . $id);
    }
}
kepala('Edit pengaduan', 'dashboard'); ?>
<div class="hero"><h1>Edit pengaduan.</h1><p class="lead">Pengaduan hanya bisa diubah selama masih Pending.</p></div>
<section class="card main-pad" style="margin-bottom:40px"><p class="err" role="alert"><?= e($error) ?></p>
<img class="thumb" src="../assets/uploads/<?= e($r['bukti_foto']) ?>" alt="Foto saat ini">
<?php form_laporan($d, true) ?></section>
<?php kaki();
