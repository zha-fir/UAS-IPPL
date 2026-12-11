# Deploy ke InfinityFree

Panduan ini menjelaskan cara memasang **Ingat Tugas** di hosting gratis InfinityFree. InfinityFree adalah shared hosting tanpa SSH, tanpa Composer, dan tanpa Node.js, jadi seluruh persiapan (dependensi, build, database) dilakukan di komputer sendiri lalu diunggah lewat FTP.

> **Penting:** InfinityFree hanya menyediakan **MySQL**, bukan SQLite. Database lokal (`database/database.sqlite`) tidak dipakai di hosting. Skema dan data contoh untuk MySQL tersedia di `database/ingat-tugas-mysql.sql` pada paket deploy.

## Ringkasan arsitektur

InfinityFree tidak mengizinkan document root diubah; web root selalu folder `htdocs`. Karena Laravel mengharuskan folder `public` menjadi web root, seluruh aplikasi diunggah ke `htdocs` dan sebuah `.htaccess` di root mengarahkan semua permintaan ke `/public`.

```
htdocs/
├── .env                 # konfigurasi produksi (jangan dibagikan)
├── .htaccess            # mengarahkan semua request ke /public
├── app/
├── bootstrap/
├── config/
├── database/
├── public/              # front controller Laravel
├── resources/
├── routes/
├── storage/
├── vendor/              # hasil composer install --no-dev
└── artisan
```

Tanpa `.htaccess` tersebut, file `.env` dan kode aplikasi bisa diakses langsung dari internet.

## Yang perlu disiapkan

1. Akun InfinityFree yang sudah aktif dan sudah login ke Client Area.
2. Domain/subdomain dari InfinityFree, misalnya `ingat-tugas.infinityfreeapp.com`.
3. Database MySQL (dibuat di control panel).
4. Kredensial FTP.
5. Folder paket deploy `infinityfree-deploy/` (sudah disiapkan, berisi `vendor` produksi dan `.env` dengan `APP_KEY` yang sudah dibuat).

Jika ingin membuat paket deploy sendiri dari source code, lihat bagian [Membuat paket deploy](#membuat-paket-deploy).

## Langkah 1 — Buat database MySQL

1. Buka Client Area InfinityFree, masuk ke **Manage** pada hosting yang dipakai.
2. Cari menu **MySQL Databases** (di VistaPanel).
3. Buat database baru, misalnya `ingat_tugas`.
4. Catat empat nilai berikut dari halaman tersebut:
   - **MySQL Host** — bentuknya seperti `sql104.infinityfree.com` (bukan `localhost`)
   - **Database Name** — bentuknya seperti `if0_12345678_ingat_tugas`
   - **Username** — bentuknya seperti `if0_12345678`
   - **Password** — password database yang Anda buat

> Jangan menebak hostname. Gunakan persis nilai yang ditampilkan control panel.

## Langkah 2 — Isi konfigurasi `.env`

Buka `infinityfree-deploy/.env` dengan editor teks, lalu ganti nilai bertanda `GANTI...` dan `sqlXXX`:

```env
APP_NAME="Ingat Tugas"
APP_ENV=production
APP_KEY=base64:...          # sudah terisi, jangan diubah
APP_DEBUG=false             # ubah ke true hanya saat debugging
APP_URL=http://ingat-tugas.infinityfreeapp.com

DB_CONNECTION=mysql
DB_HOST=sql104.infinityfree.com
DB_PORT=3306
DB_DATABASE=if0_12345678_ingat_tugas
DB_USERNAME=if0_12345678
DB_PASSWORD=password_database_anda
```

Catatan:

- `APP_URL` diisi domain Anda. Gunakan `http://` dulu jika SSL belum aktif, lalu ubah ke `https://` setelah sertifikat SSL terpasang. Jika `APP_URL` sudah `https://` padahal SSL belum aktif, form dapat gagal dikirim.
- Biarkan `SESSION_DRIVER=file`, `CACHE_STORE=file`, dan `QUEUE_CONNECTION=sync` — InfinityFree tidak menyediakan Redis maupun worker antrean.
- `APP_KEY` sudah dibuat khusus untuk paket ini. Jangan mengosongkannya; tanpa kunci ini aplikasi akan error.

## Langkah 3 — Impor database lewat phpMyAdmin

Karena tidak ada akses terminal, migration tidak bisa dijalankan dengan `php artisan migrate`. Gunakan file SQL yang sudah disiapkan.

1. Dari control panel, buka **phpMyAdmin**.
2. Pilih database yang baru dibuat di panel kiri.
3. Klik tab **Import**.
4. Klik **Choose File**, pilih `infinityfree-deploy/database/ingat-tugas-mysql.sql`.
5. Klik **Import** (atau **Go**).

File tersebut membuat tabel `tugas` dan mengisi 7 tugas contoh dengan tanggal relatif terhadap hari impor.

> **Perhatian:** file SQL dimulai dengan `DROP TABLE IF EXISTS tugas`, jadi mengimpor ulang akan menghapus seluruh data tugas. Hapus blok `INSERT` jika ingin mulai dari database kosong.

## Langkah 4 — Unggah aplikasi lewat FTP

Gunakan **FileZilla** (gratis) atau FTP client lain. File Manager bawaan InfinityFree tidak cocok untuk mengunggah ribuan file.

1. Buka FileZilla, isi:
   - **Host:** `ftpupload.net`
   - **Username:** username FTP dari Client Area (biasanya `if0_xxxxxxxx`)
   - **Password:** password FTP/hosting Anda
   - **Port:** `21`
2. Klik **Quickconnect**.
3. Aktifkan tampilan file tersembunyi: menu **Server → Force showing hidden files**. Tanpa ini, `.env` dan `.htaccess` tidak terlihat.
4. Masuk ke folder **`htdocs`**.
5. Hapus file bawaan seperti `index.html` atau `index2.html` jika ada, supaya tidak menutupi aplikasi.
6. Unggah **seluruh isi** folder `infinityfree-deploy/` ke dalam `htdocs`, termasuk:
   - folder `app`, `bootstrap`, `config`, `database`, `public`, `resources`, `routes`, `storage`, `vendor`
   - file `artisan`, `composer.json`, `composer.lock`
   - file tersembunyi `.env` dan `.htaccess`
7. Tunggu hingga semua antrean transfer selesai. Ukurannya sekitar **27 MB dan 6.700+ file**, jadi prosesnya bisa memakan waktu 10–40 menit tergantung koneksi.

Struktur akhir di server harus seperti ini:

```
htdocs/.env
htdocs/.htaccess
htdocs/public/index.php
htdocs/vendor/autoload.php
htdocs/app/...
```

Jika `.env` tidak terunggah, aplikasi akan error 500.

## Langkah 5 — Aktifkan SSL (disarankan)

1. Di Client Area, cari menu **Free SSL Certificates**.
2. Pilih domain/subdomain Anda dan minta sertifikat gratis.
3. Ikuti instruksi validasi DNS yang diberikan, lalu tunggu hingga status aktif.
4. Setelah SSL aktif, ubah `APP_URL` di `.env` menjadi `https://domain-anda` lalu unggah ulang file `.env`.

Selama SSL belum aktif, aplikasi tetap bisa diakses lewat `http://`. CDN Bootstrap, ikon, dan font sudah memakai HTTPS sehingga tidak ada masalah campuran konten.

## Langkah 6 — Uji aplikasi

Buka domain Anda di browser, misalnya:

```
https://ingat-tugas.infinityfreeapp.com
```

Kunjungan pertama bisa menampilkan halaman pemeriksaan keamanan InfinityFree selama beberapa detik. Setelah itu halaman **Daftar Tugas** harus muncul lengkap dengan data contoh.

Uji hal berikut:

- Tambah satu tugas baru → muncul notifikasi sukses dan tugas masuk daftar.
- Coba submit form kosong → muncul pesan validasi berbahasa Indonesia.
- Klik tombol tema di navbar → mode gelap/terang berganti dan pilihan tersimpan setelah refresh.
- Buka di ponsel → tabel berubah menjadi kartu bertumpuk.

## Troubleshooting

### HTTP 500

InfinityFree tidak menyediakan log error PHP. Untuk melihat penyebabnya:

1. Ubah sementara `APP_DEBUG=true` di `.env`.
2. Muat ulang halaman, baca pesan errornya.
3. **Kembalikan ke `APP_DEBUG=false`** setelah selesai.

Penyebab umum:

- `.env` tidak terunggah atau `APP_KEY` kosong.
- Kredensial MySQL salah (host harus dari control panel, bukan `localhost`).
- Tabel `tugas` belum diimpor.
- Folder `storage/` atau `bootstrap/cache/` tidak bisa ditulis. Coba atur permission folder menjadi `755` lewat FileZilla (klik kanan → File permissions).
- File PHP hilang karena melebihi 1 MB. Paket ini sudah diperiksa agar tidak ada file PHP/JS di atas 1 MB.

### Halaman tampil polos / tanpa CSS

CSS, ikon, dan font dimuat dari CDN. Pastikan tidak ada pemblokir iklan atau jaringan yang memblokir `cdn.jsdelivr.net` dan `fonts.googleapis.com`.

### Perubahan file tidak terlihat

Hapus isi `storage/framework/views/` di server (jangan hapus foldernya), lalu muat ulang halaman. InfinityFree tidak menyediakan `php artisan optimize:clear`.

### `SQLSTATE[HY000] [1045] Access denied`

Username/password database salah, atau database belum dibuat. Salin ulang nilainya dari control panel. Pastikan `DB_DATABASE` memakai nama lengkap berawalan `if0_...`.

### Error saat mengunggah file

Batas InfinityFree: file PHP/JS/HTML maksimal **1 MB**, `.htaccess` maksimal **10 kB**, file lain maksimal **10 MB**. File yang melebihi batas akan dihapus otomatis tanpa pesan error.

### Situs lambat atau kena limit

Free hosting punya batas CPU, memori, dan jumlah file. Aplikasi ini kecil, tetapi jika trafik tinggi atau Anda menambah banyak dependensi, pertimbangkan hosting berbayar.

## Yang tidak tersedia di InfinityFree

- **SSH / terminal** — semua perintah Artisan harus dijalankan lokal, perubahan skema diimpor lewat phpMyAdmin.
- **Composer** — folder `vendor` harus diunggah dari komputer.
- **Cron job / scheduler** — `php artisan schedule:run` tidak bisa dijalankan.
- **Queue worker** — gunakan `QUEUE_CONNECTION=sync`.
- **Symlink** — `php artisan storage:link` tidak berfungsi (aplikasi ini tidak memakai upload file).
- **Email keluar** — gunakan SMTP eksternal jika nanti diperlukan.

## Cara memperbarui aplikasi

1. Ubah kode dan uji di lokal.
2. Jika ada perubahan skema database, jalankan migration lokal lalu ekspor/impor perubahannya lewat phpMyAdmin.
3. Unggah file yang berubah ke `htdocs` (jangan unggah ulang `vendor` kecuali dependensi berubah).
4. Hapus isi `storage/framework/views/`.
5. Muat ulang halaman.

## Membuat paket deploy

InfinityFree tidak bisa menjalankan Composer, jadi `vendor` harus disiapkan di komputer. Jangan mengunggah `node_modules`, `tests`, atau file cache lokal.

1. Salin proyek ke folder terpisah, misalnya `infinityfree-deploy`, tanpa folder `vendor`, `node_modules`, `.git`, dan `tests`.
2. Dari folder tersebut, pasang dependensi produksi:

   ```sh
   composer install --no-dev --no-interaction
   composer dump-autoload --no-dev
   ```

   Pastikan `optimize-autoloader` bernilai `false` di `composer.json`. Autoloader yang dioptimalkan bisa menghasilkan file PHP di atas 1 MB dan akan ditolak InfinityFree.

3. Buat `.env` produksi (contoh isi ada di [Langkah 2](#langkah-2--isi-konfigurasi-env)) dan isi `APP_KEY` baru:

   ```sh
   php artisan key:generate --show
   ```

4. Buat file `.htaccess` di root paket deploy:

   ```apache
   RewriteEngine On
   RewriteRule (.*) /public/$1 [L]
   ```

5. Pastikan tidak ada file `.php`, `.js`, atau `.html` yang lebih besar dari 1 MB di dalam paket.
6. Hapus isi `bootstrap/cache`, `storage/framework/views`, dan `storage/logs` sebelum diunggah. Folder-folder itu harus tetap ada.

## Keamanan

- Jangan pernah membagikan isi `.env`, password database, atau kredensial FTP.
- Jangan meng-commit `.env` ke Git (sudah diabaikan oleh `.gitignore`).
- Root `.htaccess` membuat permintaan ke `/.env`, `/storage/logs/...`, dan file sensitif lain diarahkan ke folder `public` yang tidak memilikinya, sehingga menghasilkan 404.
- Setelah aplikasi berjalan, pastikan `APP_DEBUG=false`.
