# SuaraKampus: Sistem Pengaduan Mahasiswa
Aplikasi web untuk mengirim pengaduan kampus dengan bukti foto, memantau statusnya, dan menanggapinya (admin). Dibuat dengan HTML5 semantik, CSS3 native (tanpa framework), PHP native (PDO), dan MySQL.

## Instalasi (XAMPP / Laragon, PHP 8.0+)
1. Salin folder proyek `2511102441196_Joni_SistemPengaduanMahasiswa` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, menu **Import**, pilih `database.sql` (database `suarakampus` dibuat otomatis).
4. Konfigurasi database di `config/koneksi.php` memakai standar localhost: host `localhost`, database `suarakampus`, user `root`, password kosong. Ubah hanya jika MySQL Anda berbeda.
5. Buka `http://localhost/2511102441196_Joni_SistemPengaduanMahasiswa/`.

## Akun demo
| Peran | NIM / Email | Kata sandi |
|---|---|---|
| Admin | `admin@kampus.ac.id` | `admin123` |
| Mahasiswa | `2511100001` atau `mahasiswa@kampus.ac.id` | `mahasiswa123` |

Akun mahasiswa lain bisa dibuat lewat menu **Daftar**.

## Fitur
- Register, login, logout (`password_hash`, `password_verify`, session)
- Pembatasan akses halaman berdasarkan peran (Admin dan Mahasiswa)
- CRUD pengaduan dan kategori, upload foto JPG/JPEG/PNG maks. 2 MB dengan nama file unik
- Foto lama otomatis dihapus (`unlink`) saat foto diganti atau pengaduan dihapus
- Pencarian (`LIKE`), filter kategori dan status
- Keamanan: prepared statements (PDO), `htmlspecialchars`, token CSRF
- Tambahan dari desain: kode tiket, opsi anonim, arsip laporan selesai

## Struktur database
- `users` (admin dan mahasiswa)
- `kategori`
- `pengaduan`, berelasi ke `users` dan `kategori` melalui `FOREIGN KEY`

## Catatan
Folder `assets/uploads/` harus bisa ditulis oleh server.
