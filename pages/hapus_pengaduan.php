<?php
require '../config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) ke('../auth/login.php');
wajib(); // pemilik laporan atau admin (dicek di query)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') ke('dashboard.php');
cek_csrf();
$id = (int)input('id');
$r = q('SELECT bukti_foto FROM pengaduan WHERE id = ?', [$id])->fetch();
$sql = 'DELETE FROM pengaduan WHERE id = ?'; $p = [$id];
if (!admin()) { $sql .= " AND user_id = ? AND status = 'Pending'"; $p[] = user()['id']; }
if ($r && q($sql, $p)->rowCount()) {
    hapus_foto($r['bukti_foto']);
    pesan('Pengaduan dihapus.');
} else pesan('Pengaduan tidak bisa dihapus.', 'er');
ke('dashboard.php');
