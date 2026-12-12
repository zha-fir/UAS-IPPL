# Ingat Tugas

Aplikasi web sederhana berbasis **Laravel** untuk mencatat tugas kuliah dan memantau deadline secara otomatis. Tanpa login, tanpa ribet — buka halaman, catat tugas, dan aplikasi akan memberi tahu mana yang terlambat, jatuh tempo hari ini, atau mendesak.

> **Lanjutan proyek KELARIN.** Folder `KELARIN-v2` ini merupakan kelanjutan dari proyek **KELARIN**. Tampilannya sudah disesuaikan kembali dan ditambahkan fitur baru: **kelola tugas** (tandai selesai/batalkan, edit, hapus dengan konfirmasi) serta **prioritas pengerjaan** berdasarkan deadline terdekat dan tingkat kesulitan.

![PHP](https://img.shields.io/badge/PHP-8.3%2B-777bb4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13.x-ff2d20?logo=laravel&logoColor=white)
![SQLite](https://img.shields.io/badge/Database-SQLite-003b57?logo=sqlite&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952b3?logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

---

## Daftar Isi

- [Tentang Aplikasi](#tentang-aplikasi)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Cara Penggunaan](#cara-penggunaan)
- [Arti Status](#arti-status)
- [Data Contoh](#data-contoh)
- [Perintah yang Sering Dipakai](#perintah-yang-sering-dipakai)
- [Pengujian](#pengujian)
- [Struktur Proyek](#struktur-proyek)
- [Konfigurasi](#konfigurasi)
- [Hosting (InfinityFree)](#hosting-infinityfree)
- [Troubleshooting](#troubleshooting)
- [Lisensi](#lisensi)

---

## Tentang Aplikasi

**Ingat Tugas** adalah aplikasi satu halaman untuk mahasiswa yang ingin mencatat tugas kuliah beserta deadline-nya. Setiap tugas yang ditambahkan langsung muncul di daftar yang selalu diurutkan dari deadline terdekat, lengkap dengan status berwarna dan banner peringatan.

Versi ini adalah pengembangan lanjutan dari proyek **KELARIN** dengan tampilan yang telah disesuaikan dan penambahan fitur kelola tugas serta prioritas pengerjaan.

Aplikasi ini sengaja dibuat minimalis dan **tidak memerlukan akun**. Semua data disimpan di database SQLite lokal.

> Aplikasi mendukung **menambah, mengedit, menghapus, menandai selesai, dan membatalkan** tugas, serta **prioritas pengerjaan** berdasarkan deadline dan tingkat kesulitan.

## Fitur

- **Tambah tugas lewat modal** — halaman utama tetap fokus pada daftar; tombol mengambang **Tambah Tugas** di kanan bawah membuka formulir berisi mata kuliah, judul, deadline, dan tingkat kesulitan (1–3).
- **Informasi sistem di bagian atas** — strip ringkas menampilkan status aktif, waktu server WITA yang terus berjalan, zona waktu, jumlah tugas tersimpan, dan tanggal hari ini.
- **Header lengket** — navbar tetap berada di atas layar saat halaman di-scroll, sehingga navigasi dan tombol tema selalu terjangkau.
- **Kelola tugas** — tandai selesai, batalkan status selesai, edit, dan hapus dengan konfirmasi.
- **Prioritas pengerjaan** — tugas yang belum selesai diurutkan dari deadline terdekat, lalu kesulitan tertinggi (Sulit → Sedang → Mudah). Tugas selesai dipisahkan ke bagian tersendiri.
- **Status otomatis** per tugas: Selesai, Terlambat, Hari ini, Mendesak, dan Aman.
- **Tombol muat data contoh** untuk mengisi ulang daftar dengan 7 tugas contoh bertanggal relatif (dengan konfirmasi).
- **Banner peringatan** di bagian atas halaman jika ada tugas yang terlambat, jatuh tempo hari ini, atau mendesak (1–3 hari).
- **Kartu ringkasan** berisi jumlah total tugas, terlambat, hari ini, dan mendesak.
- **Validasi server** dengan pesan error berbahasa Indonesia, dan isian tidak hilang saat validasi gagal.
- **Mode gelap & terang** — tombol di navbar, tersimpan di browser, dan otomatis mengikuti tema sistem saat pertama kali dibuka.
- **Tampilan responsif** — di layar kecil tabel berubah menjadi kartu bertumpuk.
- **Keamanan dasar** — semua output di-escape lewat Blade (`{{ }}`) dan form dilindungi CSRF token.
- **Zona waktu** aplikasi: `Asia/Makassar` (WITA).

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Framework | Laravel 13.x |
| Bahasa | PHP 8.3+ |
| Database | SQLite |
| Tampilan | Blade + Bootstrap 5.3 (CDN) |
| Ikon & font | Bootstrap Icons, Plus Jakarta Sans (CDN) |
| Build tool | Tidak ada — tanpa Vite/Node.js |

> Karena CSS dan font dimuat dari CDN, koneksi internet diperlukan agar tampilan tampil sempurna.

## Persyaratan

Sebelum instalasi, pastikan sudah terpasang:

- **PHP 8.3 atau lebih baru** — cek dengan `php -v`
- **Ekstensi PHP `pdo_sqlite` dan `sqlite3` aktif** — cek dengan:
  ```sh
  php -m | grep -i sqlite
  ```
  Output yang diharapkan berisi `pdo_sqlite` dan `sqlite3`.
- **Composer 2** — cek dengan `composer --version`
- **Git** (untuk clone repository)

### Mengaktifkan ekstensi SQLite (Laragon / Windows)

1. Buka file `php.ini` yang dipakai PHP Anda (di Laragon: menu **PHP → php.ini**).
2. Hapus tanda `;` di depan baris berikut:
   ```ini
   extension=pdo_sqlite
   extension=sqlite3
   ```
3. Simpan, lalu restart Laragon/terminal.
4. Verifikasi dengan `php -m | grep -i sqlite`.

## Instalasi

Semua perintah dijalankan dari folder proyek, yaitu folder yang berisi file `artisan`.

### 1. Clone repository

```sh
git clone <URL-REPOSITORY-ANDA>
cd <NAMA-FOLDER-REPOSITORY>
```

### 2. Pasang dependensi PHP

```sh
composer install
```

### 3. Siapkan file environment

```sh
cp .env.example .env
php artisan key:generate
```

Di Windows (Command Prompt/PowerShell) gunakan `copy .env.example .env`, atau cukup salin file lewat file manager. Di Git Bash, perintah `cp` di atas bisa langsung dipakai.

### 4. Buat file database SQLite

```sh
touch database/database.sqlite
```

Di Windows, `touch` tersedia di Git Bash. Alternatif lain: buat file kosong bernama `database.sqlite` di dalam folder `database/`.

Pastikan `.env` memakai koneksi SQLite:

```env
DB_CONNECTION=sqlite
```

Baris `DB_DATABASE` tidak perlu diisi — Laravel otomatis memakai `database/database.sqlite`.

### 5. Jalankan migration dan data contoh

```sh
php artisan migrate --seed
```

Jika ingin database kosong tanpa data contoh, cukup jalankan `php artisan migrate`.

### 6. Jalankan server lokal

```sh
php artisan serve
```

Buka **<http://127.0.0.1:8000>** di browser.

### 7. Cek instalasi (opsional)

```sh
php artisan test
```

Jika semua tes lulus, instalasi berhasil.

## Menjalankan Aplikasi

```sh
php artisan serve
```

- Alamat default: <http://127.0.0.1:8000>
- Untuk mengganti port: `php artisan serve --port=8080`
- Untuk menghentikan server: tekan `Ctrl + C`

Jika memakai Laragon, Anda juga bisa menaruh proyek di folder `www` dan mengaksesnya lewat virtual host Laragon.

## Cara Penggunaan

1. **Buka halaman utama** aplikasi. Di bagian atas terdapat strip **informasi sistem** (status, waktu server, zona waktu, jumlah tugas), lalu judul, kartu ringkasan, daftar tugas belum selesai, dan daftar tugas selesai.
2. **Klik tombol mengambang Tambah Tugas** di kanan bawah untuk membuka modal, lalu isi:
   - **Mata Kuliah** — wajib, maksimal 100 karakter. Contoh: `Basis Data`.
   - **Judul Tugas** — wajib, maksimal 150 karakter. Contoh: `ERD sistem perpustakaan`.
   - **Deadline** — wajib, berupa tanggal yang valid.
   - **Kesulitan** — pilih `1 - Mudah`, `2 - Sedang` (default), atau `3 - Sulit`.
   - Jika validasi gagal, modal terbuka kembali dengan pesan error dan isian yang sudah diisi tetap tersimpan.
3. **Klik Simpan Tugas.** Jika berhasil, muncul notifikasi "Tugas berhasil dicatat." dan tugas langsung masuk daftar.
4. **Baca daftar tugas.** Bagian **Belum Selesai** hanya menampilkan tugas aktif, diurutkan dari deadline terdekat lalu kesulitan tertinggi. Setiap baris menampilkan mata kuliah, judul, deadline, kesulitan, status berwarna, dan tombol aksi.
5. **Kelola tugas lewat tombol aksi:**
   - **Selesai** — memindahkan tugas ke bagian **Selesai**.
   - **Batalkan** — mengembalikan tugas selesai ke daftar belum selesai.
   - **Edit** — membuka halaman untuk mengubah mata kuliah, judul, deadline, dan kesulitan.
   - **Hapus** — menghapus tugas setelah muncul konfirmasi.
6. **Perhatikan banner peringatan** di atas daftar. Banner muncul jika ada tugas berstatus Terlambat, Hari ini, atau Mendesak, beserta jumlahnya.
7. **Pantau kartu ringkasan** untuk melihat jumlah total tugas dan jumlah tugas yang butuh perhatian.
8. **Muat data contoh** dengan tombol di kanan atas halaman. Data tugas lama akan diganti dengan 7 contoh baru setelah Anda menyetujui konfirmasi.
9. **Ganti tema** dengan tombol bulan/matahari di navbar. Pilihan tema diingat browser; jika belum pernah memilih, tema mengikuti pengaturan sistem operasi.

## Arti Status

Status dihitung per tanggal (bukan per jam) menggunakan zona waktu `Asia/Makassar`.

| Status | Arti | Warna badge |
| --- | --- | --- |
| **Selesai** | Tugas ditandai selesai di database (`selesai = true`). Status ini diprioritaskan di atas status lainnya. | Hijau |
| **Terlambat** | Deadline sudah lewat dari hari ini. | Merah |
| **Hari ini** | Deadline jatuh tempo hari ini. | Kuning |
| **Mendesak** | Deadline 1–3 hari ke depan. | Biru |
| **Aman** | Deadline lebih dari 3 hari lagi. | Abu-abu |

Banner peringatan muncul jika jumlah tugas **Terlambat + Hari ini + Mendesak** lebih dari nol.

## Data Contoh

Seeder (`database/seeders/TugasSeeder.php`) dan tombol **Muat data contoh** membuat 7 tugas dengan tanggal relatif terhadap hari ini, sehingga statusnya selalu relevan kapan pun dijalankan:

| Mata Kuliah | Deadline | Kesulitan | Status |
| --- | --- | --- | --- |
| Statistika | H-3 | 3 · Sulit | Terlambat |
| Algoritma dan Pemrograman | H-1 | 3 · Sulit | Terlambat |
| Jaringan Komputer | Hari ini | 2 · Sedang | Hari ini |
| Basis Data | H+1 | 1 · Mudah | Mendesak |
| Struktur Data | H+3 | 2 · Sedang | Mendesak |
| Pemrograman Web | H+14 | 3 · Sulit | Aman |
| Sistem Operasi | H-1 (selesai) | 1 · Mudah | Selesai |

Satu tugas selesai sengaja diberi deadline kemarin untuk menunjukkan bahwa status **Selesai** diprioritaskan di atas Terlambat.

Untuk mengisi ulang data contoh saja tanpa menghapus struktur tabel:

```sh
php artisan db:seed
```

## Perintah yang Sering Dipakai

| Perintah | Kegunaan |
| --- | --- |
| `php artisan serve` | Menjalankan server pengembangan. |
| `php artisan migrate` | Menjalankan migration yang belum dieksekusi. |
| `php artisan migrate --seed` | Migration + isi data contoh. |
| `php artisan migrate:fresh --seed` | Hapus semua tabel, buat ulang, lalu isi data contoh. |
| `php artisan db:seed` | Mengisi ulang data contoh (seeder menghapus data tugas lama terlebih dahulu). |
| `php artisan test` | Menjalankan seluruh tes. |
| `php artisan test tests/Feature/TugasTest.php` | Menjalankan tes fitur tugas saja. |
| `php artisan route:list` | Melihat daftar route aplikasi. |
| `php artisan tinker` | Membuka shell interaktif Laravel. |
| `php artisan config:clear` | Menghapus cache konfigurasi. |
| `php artisan optimize:clear` | Membersihkan cache config, route, view, dan event. |
| `vendor/bin/pint` | Merapikan format kode PHP (Laravel Pint). |

## Pengujian

```sh
php artisan test
```

Saat ini tersedia **24 tes dengan 76 assertion** yang mencakup:

- Aturan status deadline, termasuk batas H-1/H+1/H+3 dan prioritas status Selesai.
- Alur menampilkan daftar tugas dan urutannya.
- Urutan prioritas: deadline terdekat lalu kesulitan tertinggi.
- Validasi input (field wajib, batas panjang, format tanggal, kesulitan 1–3).
- Penyimpanan, edit, hapus, tandai selesai, dan batalkan tugas.
- Pemuatan ulang data contoh lewat tombol.

Menjalankan sebagian tes:

```sh
php artisan test tests/Unit/StatusDeadlineTest.php
php artisan test tests/Feature/TugasTest.php
```

## Struktur Proyek

```
.
├── app/
│   ├── Http/
│   │   ├── Controllers/TugasController.php   # Daftar, simpan, edit, hapus, status, data contoh
│   │   └── Requests/
│   │       ├── StoreTugasRequest.php         # Validasi tambah tugas
│   │       └── UpdateTugasRequest.php        # Validasi edit tugas
│   ├── Models/Tugas.php                      # Model, scope prioritas, label kesulitan
│   └── Support/StatusDeadline.php            # Logika status deadline
├── database/
│   ├── migrations/..._create_tugas_table.php # Skema awal tabel tugas
│   ├── migrations/..._add_kesulitan...php    # Kolom kesulitan (default 2)
│   ├── seeders/TugasSeeder.php               # Data contoh tanggal relatif
│   ├── ingat-tugas-mysql.sql                 # Skema + data contoh MySQL
│   └── database.sqlite                       # Database SQLite (dibuat saat instalasi)
├── resources/views/
│   ├── layouts/app.blade.php                 # Layout, tema terang/gelap, CSS
│   └── tugas/
│       ├── index.blade.php                   # Info sistem, daftar tugas, modal tambah, tombol data contoh
│       ├── edit.blade.php                    # Form edit tugas
│       └── partials/aksi.blade.php           # Tombol aksi per tugas
├── routes/web.php                            # Route daftar, simpan, edit, hapus, status, contoh
├── tests/
│   ├── Unit/StatusDeadlineTest.php
│   ├── Unit/PrioritasTugasTest.php
│   └── Feature/TugasTest.php
└── ...
```

File penting lainnya:

| File | Keterangan |
| --- | --- |
| `app/Support/StatusDeadline.php` | Logika status; menerima `deadline`, `selesai`, dan tanggal hari ini sebagai parameter (tanpa akses database). |
| `app/Http/Requests/StoreTugasRequest.php` | Aturan validasi tambah tugas dan pesan error berbahasa Indonesia. |
| `app/Http/Requests/UpdateTugasRequest.php` | Aturan validasi edit tugas. |
| `app/Http/Controllers/TugasController.php` | Menampilkan daftar, menyimpan, mengedit, menghapus, mengubah status, dan memuat data contoh. |
| `resources/views/layouts/app.blade.php` | Layout Bootstrap 5 via CDN, CSS kustom, mode gelap, navbar lengket, tombol tambah mengambang, dan toggle tema. |
| `resources/views/tugas/index.blade.php` | Strip informasi sistem, header, kartu ringkasan, banner peringatan, tabel tugas, modal tambah, dan tombol tambah mengambang. |

## Konfigurasi

### Zona waktu

Zona waktu diatur di `config/app.php`:

```php
'timezone' => 'Asia/Makassar',
```

Ubah nilai tersebut jika ingin memakai zona waktu lain (misalnya `Asia/Jakarta`).

### Nama aplikasi

Nama yang tampil di judul halaman dan header diambil dari `APP_NAME` di `.env`:

```env
APP_NAME="Ingat Tugas"
```

### Database

Secara default aplikasi memakai SQLite:

```env
DB_CONNECTION=sqlite
```

Database disimpan di `database/database.sqlite`. File ini tidak ikut di-commit ke Git, jadi perlu dibuat sendiri saat instalasi (lihat langkah instalasi).

## Hosting (InfinityFree)

Aplikasi ini bisa dipasang di hosting gratis InfinityFree dengan beberapa penyesuaian: database memakai **MySQL** (bukan SQLite), seluruh aplikasi diunggah ke `htdocs` dengan `.htaccess` root yang mengarahkan permintaan ke `public`, dan skema database diimpor lewat phpMyAdmin karena tidak ada akses SSH/Artisan.

### Instalasi yang sudah berjalan

Versi ini sudah dideploy pada akun hosting InfinityFree tersendiri, terpisah dari instalasi KELARIN lama, sehingga keduanya bisa dibuka bersamaan.

| Situs | URL | Akun InfinityFree | Database |
| --- | --- | --- | --- |
| **KELARIN-v2** (versi ini) | <https://kelarin-v2.rf.gd> | `if0_43676195` | `if0_43676195_kelarin_v2` (host `sql312.infinityfree.com`) |
| Alias KELARIN-v2 | <https://neokelarin.rf.gd> | — (redirect 301 ke `kelarin-v2.rf.gd`) | — |
| KELARIN (versi lama) | <http://kelarin.gt.tc> | `if0_43659559` | `if0_43659559_kelarin` |

Catatan deploy KELARIN-v2:

- Aplikasi diunggah ke `htdocs` sebanyak kurang lebih **6.791 file (27 MB)** tanpa folder `vendor` pengembangan, `tests`, dan `.git`; dependensi dipasang dengan `composer install --no-dev`.
- `.env` produksi memakai `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://kelarin-v2.rf.gd`, `DB_CONNECTION=mysql`, serta `SESSION_DRIVER=file`, `CACHE_STORE=file`, dan `QUEUE_CONNECTION=sync`.
- Database dibuat lewat cPanel lalu diimpor dari `database/ingat-tugas-mysql.sql` menggunakan phpMyAdmin (5 query, tabel `tugas` + 7 data contoh).
- HTTPS aktif otomatis: subdomain gratis InfinityFree memakai sertifikat SSL sistem, jadi tidak perlu memasang sertifikat sendiri.
- `neokelarin.com` belum bisa dipakai karena domain tersebut belum terdaftar; sebagai gantinya disiapkan alias `neokelarin.rf.gd` yang mengarahkan ke situs utama.

- Panduan langkah demi langkah: [docs/DEPLOY-INFINITYFREE.md](docs/DEPLOY-INFINITYFREE.md)
- Skema MySQL + data contoh siap impor: [database/ingat-tugas-mysql.sql](database/ingat-tugas-mysql.sql)

Untuk produksi, gunakan konfigurasi berikut di `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda

DB_CONNECTION=mysql
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

## Troubleshooting

**`could not find driver` saat migration**

Ekstensi `pdo_sqlite` belum aktif. Aktifkan di `php.ini`, lalu restart terminal/server. Cek dengan `php -m | grep -i sqlite`.

**`Database file at path ... does not exist`**

File database belum dibuat. Jalankan `touch database/database.sqlite` (atau buat file kosong dengan nama tersebut di folder `database/`).

**`No application encryption key has been specified`**

Jalankan:

```sh
php artisan key:generate
```

**Port 8000 sudah dipakai**

Jalankan di port lain:

```sh
php artisan serve --port=8080
```

**Halaman error 500 setelah clone**

Biasanya karena `.env` belum ada, `APP_KEY` kosong, atau folder `storage`/`bootstrap/cache` tidak bisa ditulis. Jalankan:

```sh
cp .env.example .env
php artisan key:generate
php artisan optimize:clear
```

**Tampilan polos tanpa warna atau ikon**

Bootstrap, ikon, dan font dimuat dari CDN. Pastikan komputer terhubung ke internet dan tidak ada pemblokir yang memblokir `cdn.jsdelivr.net` atau `fonts.googleapis.com`.

**Data contoh tidak muncul**

Jalankan seeder:

```sh
php artisan db:seed
```

**Perubahan kode tidak terlihat**

Bersihkan cache:

```sh
php artisan optimize:clear
```

## Lisensi

Proyek ini menggunakan lisensi **MIT**. Anda bebas menggunakan, memodifikasi, dan membagikannya dengan tetap menyertakan atribusi lisensi.
