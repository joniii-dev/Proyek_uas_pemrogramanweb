<?php
require '../config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) ke('../auth/login.php');
wajib('admin'); // khusus admin
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $id = (int)input('id'); $nama = input('nama'); $aksi = input('aksi');
    try {
        if ($aksi === 'hapus') { q('DELETE FROM kategori WHERE id = ?', [$id]); pesan('Kategori dihapus.'); }
        elseif ($nama === '' || strlen($nama) > 50) pesan('Nama kategori wajib diisi, maksimal 50 karakter.', 'er');
        elseif ($aksi === 'ubah') { q('UPDATE kategori SET nama_kategori = ? WHERE id = ?', [$nama, $id]); pesan('Kategori disimpan.'); }
        else { q('INSERT INTO kategori (nama_kategori) VALUES (?)', [$nama]); pesan('Kategori ditambahkan.'); }
    } catch (PDOException $ex) {
        if ($ex->getCode() !== '23000') throw $ex;
        pesan($aksi === 'hapus' ? 'Kategori masih dipakai pengaduan, jadi tidak bisa dihapus.' : 'Nama kategori sudah ada.', 'er');
    }
    ke('kategori.php');
}
kepala('Kategori', 'kategori'); ?>
<div class="hero"><h1>Kategori pengaduan.</h1><p class="lead">Tambah, ubah, atau hapus kategori.</p></div>
<div class="grid">
  <section class="card"><h2>Daftar kategori</h2>
  <?php foreach (kategori() as $k): ?>
    <form class="filter" method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $k['id'] ?>">
      <input name="nama" maxlength="50" value="<?= e($k['nama_kategori']) ?>" aria-label="Nama kategori" required>
      <button class="btn s" name="aksi" value="ubah">Simpan</button>
      <button class="btn o s dl" name="aksi" value="hapus" formnovalidate data-yakin="Hapus kategori ini?">Hapus</button>
    </form>
  <?php endforeach ?></section>
  <section class="card"><h2>Tambah kategori</h2>
    <form method="post"><?= csrf() ?><label for="n">Nama kategori</label><input id="n" name="nama" maxlength="50" required>
      <button class="btn" name="aksi" value="tambah">Tambah kategori</button></form></section>
</div>
<?php kaki();
