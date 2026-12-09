# Panduan Deploy "Kas Anak Magang" ke cPanel (tanpa terminal)

Paket ini adalah aplikasi **Laravel 10 + MySQL** yang siap diunggah ke hosting
ArenHost (cPanel). Semua dependency (`vendor/`), CSS, dan JS sudah ikut di dalam
zip, jadi **tidak perlu** Composer/Node/SSH di server.

---

## Isi paket

```
kas-anak-magang/
├── app/                 kode aplikasi
├── bootstrap/           (folder cache harus writable)
├── config/
├── database/
├── public/              document root: index.php, .htaccess, css, js
├── resources/           view Blade
├── routes/
├── storage/             (harus writable) bukti transfer di storage/app/proofs
├── vendor/              dependency sudah terpasang
├── artisan
├── composer.json / composer.lock
├── database.sql         struktur + data awal (seed)
├── .env.production      contoh konfigurasi produksi
└── PANDUAN-DEPLOY.md    file ini
```

Akun bawaan (WAJIB diganti setelah login):
- Admin: `admin` / `admin123`
- Anggota: `anggota1` … `anggota6` / `kas12345`

---

## Langkah 1 — Upload & ekstrak

1. Login cPanel ArenHost.
2. Buka **File Manager** → masuk ke `/home/uangkasm`.
3. Upload file zip paket ini, lalu **Extract**.
4. Pastikan terbentuk folder `kas-anak-magang` (berisi `artisan`, `public`, dll).

---

## Langkah 2 — Buat database MySQL

1. cPanel → **MySQL® Databases**.
2. Buat database baru, misal nama: `kas` → nama lengkap menjadi `uangkasm_kas`.
3. Buat user baru + password kuat, misal `uangkasm_kas`.
4. Tambahkan user ke database tadi dengan **All Privileges**.
5. Catat tiga nilai ini (akan dipakai di `.env`):
   - Nama database: `uangkasm_kas`
   - User: `uangkasm_kas`
   - Password: (yang kamu buat)

---

## Langkah 3 — Import database

1. cPanel → **phpMyAdmin**.
2. Pilih database `uangkasm_kas` di panel kiri.
3. Tab **Import** → **Choose File** → pilih `database.sql` (ada di folder
   `kas-anak-magang`) → **Go**.
4. Jika berhasil, akan muncul 9 tabel (`users`, `periods`, `payments`,
   `expenses`, `settings`, dst) dan beberapa baris data awal.
   - Kalau sempat gagal lalu diulang, drop dulu semua tabel di database itu,
     baru import ulang.

---

## Langkah 4 — Atur file `.env`

1. Di File Manager, buka folder `kas-anak-magang`.
2. **Rename** `.env.production` menjadi `.env`
   (aktifkan *Show Hidden Files* di File Manager kalau tidak terlihat).
3. Klik kanan `.env` → **Edit**, isi bagian berikut:

```
APP_URL=https://uangkasmahub.my.id

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=uangkasm_kas
DB_USERNAME=uangkasm_kas
DB_PASSWORD=password_yang_kamu_buat
```

4. Simpan. Jangan ubah `APP_KEY` (sudah terisi) — kalau diubah, sesi login lama
   akan tidak valid.

---

## Langkah 5 — Arahkan domain ke folder `public`

Pilih **salah satu** cara berikut.

### Cara A (disarankan) — ubah document root domain

1. cPanel → **Domains** (atau **Addon Domains / Subdomains**).
2. Pada domain `uangkasmahub.my.id`, ubah **Document Root** menjadi:
   ```
   /home/uangkasm/kas-anak-magang/public
   ```
3. Simpan. Selesai — buka `https://uangkasmahub.my.id`.

> Jika hosting tidak mengizinkan ubah document root, pakai Cara B.

### Cara B — tetap pakai `public_html` (shim `index.php`)

> Sebelumnya `public_html` berisi sisa aplikasi Next.js. **Backup dulu** (mis.
> rename `public_html` → `public_html_lama` lalu buat `public_html` baru), agar
> file lama tidak bentrok.

1. Buka folder `kas-anak-magang/public` di File Manager.
2. **Copy** semua isinya (`css/`, `js/`, `.htaccess`) ke `/home/uangkasm/public_html`.
   Jangan timpa `index.php` dulu.
3. Edit `/home/uangkasm/public_html/index.php` dan ganti seluruh isinya dengan:

```php
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$base = __DIR__.'/../kas-anak-magang';

if (file_exists($maintenance = $base.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $base.'/vendor/autoload.php';

$app = require_once $base.'/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
```

4. Pastikan `/home/uangkasm/public_html/.htaccess` ada (berisi aturan rewrite
   Laravel). Kalau belum ada, salin dari `kas-anak-magang/public/.htaccess`.

---

## Langkah 6 — Izin folder (writable)

Lewat File Manager:

1. Klik kanan folder `storage` → **Permissions** → isi `775`, centang
   **Recurse into subdirectories** → **Change Permissions**.
2. Lakukan hal sama untuk folder `bootstrap/cache`.
3. Pastikan folder ini ada (buat jika hilang):
   `kas-anak-magang/storage/app/proofs`.

---

## Langkah 7 — Uji aplikasi

1. Buka `https://uangkasmahub.my.id`.
2. Login `admin` / `admin123`.
3. Segera:
   - **Akun** → ganti password admin.
   - **Pengaturan** → isi nama grup, bank, nomor rekening, atas nama, iuran.
   - **Anggota** → tambah/ubah anggota, atau ganti password tiap anggota.
4. Coba alur: login anggota → unggah bukti transfer → login admin → verifikasi.

---

## Pemecahan masalah

| Gejala | Penyebab & solusi |
| --- | --- |
| **500 Server Error** | Lihat `kas-anak-magang/storage/logs/laravel.log`. Sementara set `APP_DEBUG=true` di `.env` untuk melihat detail, lalu kembalikan ke `false`. |
| **This page isn’t working / 404 semua halaman** | Document root belum ke `public`, atau `.htaccess` hilang. Ulangi Langkah 5. |
| **CSS/JS tidak muncul (halaman polos)** | Folder `public/css` & `public/js` belum tersalin ke document root. Salin ulang (Cara B) atau pastikan docroot = `public`. |
| **SQLSTATE: Access denied / Unknown database** | Isian `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env` belum sesuai database cPanel. |
| **SQLSTATE: Table 'users' doesn't exist** | `database.sql` belum diimport ke database yang benar (Langkah 3). |
| **Login selalu kembali ke halaman login** | Folder `storage/framework/sessions` tidak writable. Set permissions `storage` ke 775 secara rekursif. |
| **Upload bukti gagal** | `storage/app/proofs` tidak ada / tidak writable, atau ukuran > 8 MB. |
| **Tidak bisa unggah file besar** | Naikkan `upload_max_filesize` & `post_max_size` di cPanel → **MultiPHP INI Editor** (mis. 10M). |

---

## Keamanan & catatan

- Gunakan versi PHP **8.1 / 8.2** (cPanel → **MultiPHP Manager**). Ekstensi yang
  dibutuhkan: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`,
  `xml`, `ctype`, `json`.
- Setelah semuanya berjalan, kamu boleh menghapus `database.sql` dari server
  (data sudah masuk database).
- Bukti transfer disimpan **di luar** web root (`storage/app/proofs`) dan hanya
  bisa dilihat oleh pengguna yang login lewat route `/bukti/{file}`.
- Jangan pernah membagikan isi `.env` (berisi password database & `APP_KEY`).
- Ganti semua password bawaan sebelum dipakai anggota sungguhan.
