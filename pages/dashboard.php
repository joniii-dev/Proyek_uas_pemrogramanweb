<?php
require '../config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) ke('../auth/login.php');
wajib(); // semua peran; tampilan dibedakan admin/mahasiswa
$cari = input('q', $_GET); $kat = input('kategori', $_GET); $status = input('status', $_GET);
$arsip = admin() && $status === 'Arsip';

$where = []; $p = [];
if (admin()) { $where[] = 'p.diarsipkan = ?'; $p[] = (int)$arsip; }
else { $where[] = 'p.user_id = ?'; $p[] = user()['id']; }
if (preg_match('/^ADU-\d{4}-(\d+)$/i', $cari, $m)) { $where[] = 'p.id = ?'; $p[] = (int)$m[1]; }
elseif ($cari !== '') {
    $like = '%' . addcslashes($cari, '%_\\') . '%';
    $where[] = '(p.judul_laporan LIKE ? OR p.isi_laporan LIKE ?)'; array_push($p, $like, $like);
}
if ($kat !== '') { $where[] = 'p.kategori_id = ?'; $p[] = (int)$kat; }
if (in_array($status, STATUS)) { $where[] = 'p.status = ?'; $p[] = $status; }

$dasar = 'SELECT p.*, k.nama_kategori, u.nama_lengkap, u.nim FROM pengaduan p
          JOIN kategori k ON k.id = p.kategori_id JOIN users u ON u.id = p.user_id';
$rows = q($dasar . ' WHERE ' . implode(' AND ', $where) . ' ORDER BY p.tanggal_lapor DESC, p.id DESC', $p)->fetchAll();

function filter_form($cari, $kat, $status) { ?>
  <form class="filter" method="get">
    <input name="q" value="<?= e($cari) ?>" placeholder="Judul, isi, atau kode tiket" aria-label="Cari pengaduan">
    <select name="kategori" aria-label="Kategori"><option value="">Semua kategori</option>
      <?php foreach (kategori() as $k): ?><option value="<?= $k['id'] ?>" <?= $kat == $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option><?php endforeach ?></select>
    <select name="status" aria-label="Status"><option value="">Semua status</option>
      <?php foreach (admin() ? [...STATUS, 'Arsip'] : STATUS as $s): ?><option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select>
    <button class="btn s">Cari</button> <a class="btn o s" href="dashboard.php">Reset</a>
  </form>
<?php }

kepala(admin() ? 'Panel admin' : 'Lacak pengaduan', 'dashboard');

if (admin()):
    $n = q("SELECT COUNT(*) aktif, COALESCE(SUM(status='Pending'),0) Pending, COALESCE(SUM(status='Diproses'),0) Diproses,
            COALESCE(SUM(status='Selesai'),0) Selesai FROM pengaduan WHERE diarsipkan = 0")->fetch(); ?>
<div class="hero"><h1>Panel admin.</h1><p class="lead">Kelola pengaduan yang masuk dan perbarui statusnya.</p></div>
<section class="main-pad">
<div class="stats"><?php foreach ($n as $label => $v): ?><div class="stat"><b><?= (int)$v ?></b><span><?= ucfirst($label) ?></span></div><?php endforeach ?></div>
<div class="card"><h2>Daftar pengaduan</h2>
<?php filter_form($cari, $kat, $status) ?>
<div class="tw"><table><thead><tr><th>Tiket</th><th>Pelapor</th><th>Pengaduan</th><th>Status</th><th>Tanggapan</th></tr></thead><tbody class="rows">
<?php foreach ($rows as $r): $f = 'f' . $r['id']; ?>
<tr>
  <td><b><?= kode($r) ?></b><br><span class="hint"><?= e(substr($r['tanggal_lapor'], 0, 10)) ?></span></td>
  <td><?php if ($r['anonim']): ?><i>Anonim</i><?php else: ?><?= e($r['nama_lengkap']) ?><br><span class="hint"><?= e($r['nim']) ?></span><?php endif ?></td>
  <td><b><?= e($r['judul_laporan']) ?></b><br><span class="hint"><?= e($r['nama_kategori']) ?>: <?= e($r['isi_laporan']) ?></span>
    <a href="../assets/uploads/<?= e($r['bukti_foto']) ?>" target="_blank"><img class="thumb" src="../assets/uploads/<?= e($r['bukti_foto']) ?>" alt="Bukti foto"></a></td>
  <td><div class="chips" role="radiogroup" aria-label="Status"><?php foreach (STATUS as $s): ?>
    <label class="chip"><input type="radio" form="<?= $f ?>" name="status" value="<?= $s ?>" <?= $r['status'] === $s ? 'checked' : '' ?>><?= $s ?></label><?php endforeach ?></div></td>
  <td><textarea form="<?= $f ?>" name="tanggapan" aria-label="Tanggapan" style="min-height:130px;font-size:15px"><?= e($r['tanggapan_admin']) ?></textarea>
    <div class="acts">
      <form id="<?= $f ?>" method="post" action="edit_pengaduan.php?id=<?= $r['id'] ?>"><?= csrf() ?><button class="btn s">Simpan</button></form>
      <?php if ($r['status'] === 'Selesai'): ?>
      <form method="post" action="edit_pengaduan.php?id=<?= $r['id'] ?>"><?= csrf() ?><button class="btn o s" name="aksi" value="arsip"><?= $r['diarsipkan'] ? 'Kembalikan' : 'Arsipkan' ?></button></form>
      <?php endif ?>
      <form method="post" action="hapus_pengaduan.php"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn o s dl" data-yakin="Hapus pengaduan ini beserta fotonya?">Hapus</button></form>
    </div></td>
</tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="5" class="hint">Tidak ada pengaduan yang cocok.</td></tr><?php endif ?>
</tbody></table></div></div></section>

<?php else:
    $pilih = null;
    if ($id = (int)input('id', $_GET)) $pilih = q($dasar . ' WHERE p.id = ? AND p.user_id = ?', [$id, user()['id']])->fetch(); ?>
<div class="hero"><h1>Lacak pengaduan.</h1><p class="lead">Cari dengan kode tiket atau pilih dari daftar untuk melihat perkembangan pengaduan.</p></div>
<div class="grid">
  <section class="card"><?php filter_form($cari, $kat, $status) ?>
    <?php foreach ($rows as $r): ?>
      <p class="item"><a class="btn o s" href="?id=<?= $r['id'] ?>"><?= kode($r) ?></a> <?= e($r['judul_laporan']) ?> <span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></p>
    <?php endforeach; if (!$rows): ?><p class="hint">Tidak ada pengaduan yang cocok.</p><?php endif ?>
  </section>
  <?php if ($pilih): $i = array_search($pilih['status'], STATUS); ?>
  <section class="card"><h2><?= e($pilih['judul_laporan']) ?></h2>
    <p class="hint"><?= kode($pilih) ?>, <?= e($pilih['nama_kategori']) ?>, diajukan <?= e(substr($pilih['tanggal_lapor'], 0, 10)) ?></p>
    <p><?= nl2br(e($pilih['isi_laporan'])) ?></p>
    <img class="foto" src="../assets/uploads/<?= e($pilih['bukti_foto']) ?>" alt="Bukti foto">
    <ol class="steps"><?php foreach (STATUS as $k => $s): ?>
      <li class="<?= $k < $i || $i === 2 ? 'done' : ($k === $i ? 'now' : '') ?>"><i class="dot"></i><div><b><?= $s ?></b></div></li><?php endforeach ?></ol>
    <?php if ($pilih['tanggapan_admin']): ?><p><b>Tanggapan admin:</b> <?= nl2br(e($pilih['tanggapan_admin'])) ?></p>
    <?php else: ?><p class="hint">Belum ada tanggapan dari admin.</p><?php endif ?>
    <?php if ($pilih['status'] === 'Pending'): ?><div class="acts">
      <a class="btn s" href="edit_pengaduan.php?id=<?= $pilih['id'] ?>">Edit</a>
      <form method="post" action="hapus_pengaduan.php"><?= csrf() ?><input type="hidden" name="id" value="<?= $pilih['id'] ?>"><button class="btn o s dl" data-yakin="Hapus pengaduan ini?">Hapus</button></form>
    </div><?php endif ?>
  </section>
  <?php endif ?>
</div>
<?php endif;
kaki();
