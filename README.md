# Ingat Tugas

Aplikasi web sederhana berbasis **Laravel** untuk mencatat tugas kuliah dan memantau deadline secara otomatis. Tanpa login, tanpa ribet — buka halaman, catat tugas, dan aplikasi akan memberi tahu mana yang terlambat, jatuh tempo hari ini, atau mendesak.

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
- [Troubleshooting](#troubleshooting)
- [Lisensi](#lisensi)

---

## Tentang Aplikasi

**Ingat Tugas** adalah aplikasi satu halaman untuk mahasiswa yang ingin mencatat tugas kuliah beserta deadline-nya. Setiap tugas yang ditambahkan langsung muncul di daftar yang selalu diurutkan dari deadline terdekat, lengkap dengan status berwarna dan banner peringatan.

Aplikasi ini sengaja dibuat minimalis dan **tidak memerlukan akun**. Semua data disimpan di database SQLite lokal.

> Catatan: aplikasi hanya mendukung **menambah** dan **melihat** tugas. Tidak ada fitur edit, hapus, ubah status, atau prioritas.

## Fitur

- **Tambah tugas** dengan tiga isian: mata kuliah, judul tugas, dan tanggal deadline.
- **Daftar otomatis terurut** dari deadline paling dekat.
- **Status otomatis** per tugas: Selesai, Terlambat, Hari ini, Mendesak, dan Aman.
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

1. **Buka halaman utama** aplikasi. Anda akan melihat judul, tanggal hari ini, kartu ringkasan, daftar tugas, dan formulir **Tambah Tugas**.
2. **Isi formulir** di sisi kanan (di ponsel muncul lebih dulu):
   - **Mata Kuliah** — wajib, maksimal 100 karakter. Contoh: `Basis Data`.
   - **Judul Tugas** — wajib, maksimal 150 karakter. Contoh: `ERD sistem perpustakaan`.
   - **Deadline** — wajib, berupa tanggal yang valid.
3. **Klik Simpan Tugas.** Jika berhasil, muncul notifikasi "Tugas berhasil dicatat." dan tugas langsung masuk daftar.
4. **Baca daftar tugas.** Tugas selalu diurutkan dari deadline terdekat. Setiap baris menampilkan mata kuliah, judul, deadline, dan badge status berwarna.
5. **Perhatikan banner peringatan** di atas daftar. Banner muncul jika ada tugas berstatus Terlambat, Hari ini, atau Mendesak, beserta jumlahnya.
6. **Pantau kartu ringkasan** untuk melihat jumlah total tugas dan jumlah tugas yang butuh perhatian.
7. **Ganti tema** dengan tombol bulan/matahari di navbar. Pilihan tema diingat browser; jika belum pernah memilih, tema mengikuti pengaturan sistem operasi.

Karena tidak ada fitur edit/hapus, untuk mengubah atau menghapus data Anda bisa:

- mengubah data langsung di database SQLite (misalnya lewat DB Browser for SQLite), atau
- mengulang database beserta data contoh dari nol:
  ```sh
  php artisan migrate:fresh --seed
  ```

> `migrate:fresh` akan **menghapus seluruh data** di database.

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

Seeder (`database/seeders/TugasSeeder.php`) membuat 7 tugas dengan tanggal relatif terhadap hari ini, sehingga statusnya selalu relevan kapan pun dijalankan:

| Mata Kuliah | Deadline | Status |
| --- | --- | --- |
| Statistika | H-3 | Terlambat |
| Algoritma dan Pemrograman | H-1 | Terlambat |
| Jaringan Komputer | Hari ini | Hari ini |
| Basis Data | H+1 | Mendesak |
| Struktur Data | H+3 | Mendesak |
| Pemrograman Web | H+14 | Aman |
| Sistem Operasi | H-1 (selesai) | Selesai |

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

Saat ini tersedia **15 tes dengan 42 assertion** yang mencakup:

- Aturan status deadline, termasuk batas H-1/H+1/H+3 dan prioritas status Selesai.
- Alur menampilkan daftar tugas dan urutannya.
- Validasi input (field wajib, batas panjang, format tanggal).
- Penyimpanan tugas baru dan pesan sukses.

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
│   │   ├── Controllers/TugasController.php   # Menampilkan daftar & menyimpan tugas
│   │   └── Requests/StoreTugasRequest.php    # Validasi + pesan error
│   ├── Models/Tugas.php                      # Model Eloquent tabel `tugas`
│   └── Support/StatusDeadline.php            # Logika status deadline
├── database/
│   ├── migrations/..._create_tugas_table.php # Skema tabel tugas
│   ├── seeders/TugasSeeder.php               # Data contoh tanggal relatif
│   └── database.sqlite                       # Database SQLite (dibuat saat instalasi)
├── resources/views/
│   ├── layouts/app.blade.php                 # Layout, tema terang/gelap, CSS
│   └── tugas/index.blade.php                 # Halaman daftar tugas + form
├── routes/web.php                            # Dua route: daftar & simpan
├── tests/
│   ├── Unit/StatusDeadlineTest.php
│   └── Feature/TugasTest.php
└── ...
```

File penting lainnya:

| File | Keterangan |
| --- | --- |
| `app/Support/StatusDeadline.php` | Logika status; menerima `deadline`, `selesai`, dan tanggal hari ini sebagai parameter (tanpa akses database). |
| `app/Http/Requests/StoreTugasRequest.php` | Aturan validasi dan pesan error berbahasa Indonesia. |
| `app/Http/Controllers/TugasController.php` | Menampilkan daftar tugas dan menyimpan tugas baru. |
| `resources/views/layouts/app.blade.php` | Layout Bootstrap 5 via CDN, CSS kustom, mode gelap, dan toggle tema. |
| `resources/views/tugas/index.blade.php` | Header, kartu ringkasan, banner peringatan, tabel tugas, dan form. |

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
