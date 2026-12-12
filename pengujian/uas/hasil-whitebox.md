# White-Box Testing — Basis Path Testing `StatusDeadline::untuk()`

Branch: `uas` (dibuat dari `main` proyek `KELARIN-v2`).
Tanggal uji: 2026-12-12. Tanggal "hari ini" yang dipakai sebagai parameter: **2026-12-12**.
Tanggal sistem tidak dipakai oleh test.

## 1. Lokasi dan kode fungsi

- Path: `app/Support/StatusDeadline.php`
- Fungsi: `App\Support\StatusDeadline::untuk(DateTimeInterface|string $deadline, bool $selesai, DateTimeInterface|string $hariIni): array`
- Fungsi ini yang menentukan status deadline dan punya percabangan (`if` + `match`).
  Helper `hasil()` (baris 50–59) hanya menyusun badge dan flag `peringatan`, tidak menentukan status,
  jadi tidak masuk CFG.

Kode **sesudah perbaikan cacat** (lihat bagian 8), dengan nomor baris:

```php
25    public static function untuk(
26        DateTimeInterface|string $deadline,
27        bool $selesai,
28        DateTimeInterface|string $hariIni,
29    ): array {
30        if ($selesai) {
31            return self::hasil(self::SELESAI, 'success');
32        }
33
34        $tanggalDeadline = CarbonImmutable::parse($deadline)->toDateString();
35        $tanggalHariIni = CarbonImmutable::parse($hariIni)->toDateString();
36        $selisihHari = (int) CarbonImmutable::parse($tanggalHariIni)->diffInDays(
37            CarbonImmutable::parse($tanggalDeadline),
38            false,
39        );
40
41        return match (true) {
42            $selisihHari < 0 => self::hasil(self::TERLAMBAT, 'danger'),
43            $selisihHari === 0 => self::hasil(self::HARI_INI, 'warning'),
44            $selisihHari <= 3 => self::hasil(self::MENDESAK, 'info'),
45            default => self::hasil(self::AMAN, 'secondary'),
46        };
47    }
```

Sebelum perbaikan, baris 34–39 berisi `startOfDay()` + `(int) ... diffInDays(...)` dan `match` berada di baris 38–43.
Nomor simpul tidak berubah; hanya nomor baris bergeser.

## 2. Perilaku yang diharapkan (acuan, bukan dari kode)

| Kondisi | Status yang seharusnya |
|---|---|
| Tugas selesai (`selesai = true`) | Selesai |
| Belum selesai, deadline sudah lewat (sisa < 0) | Terlambat |
| Sisa 0 hari | Hari ini |
| Sisa 1–3 hari | Mendesak |
| Sisa 4 hari atau lebih | Aman |

## 3. CFG: tabel simpul

| Simpul | Baris kode | Isi |
|---|---|---|
| 1 | 25 | Masuk fungsi `untuk()` |
| 2 | 30 | Keputusan `if ($selesai)` |
| 3 | 31 | `return self::hasil(self::SELESAI, 'success')` |
| 4 | 34 | `$tanggalDeadline = ...->toDateString()` |
| 5 | 35 | `$tanggalHariIni = ...->toDateString()` |
| 6 | 36–39 | `$selisihHari = (int) ...->diffInDays(..., false)` |
| 7 | 42 | Keputusan `$selisihHari < 0` |
| 8 | 42 | `return self::hasil(self::TERLAMBAT, 'danger')` |
| 9 | 43 | Keputusan `$selisihHari === 0` |
| 10 | 43 | `return self::hasil(self::HARI_INI, 'warning')` |
| 11 | 44 | Keputusan `$selisihHari <= 3` |
| 12 | 44 | `return self::hasil(self::MENDESAK, 'info')` |
| 13 | 45 | `return self::hasil(self::AMAN, 'secondary')` (default) |
| 14 | 47 | Keluar fungsi |

File sumber graf ada di `pengujian/uas/graph.dot`. Gambar `pengujian/uas/graph.png`
dibuat dari file itu dengan Graphviz 16.1.3:

```
dot -Tpng pengujian/uas/graph.dot -o pengujian/uas/graph.png
```

## 4. Daftar semua sisi

| No | Dari → Ke | Label |
|---|---|---|
| 1 | 1 → 2 | — |
| 2 | 2 → 3 | Ya |
| 3 | 2 → 4 | Tidak |
| 4 | 3 → 14 | — |
| 5 | 4 → 5 | — |
| 6 | 5 → 6 | — |
| 7 | 6 → 7 | — |
| 8 | 7 → 8 | Ya |
| 9 | 7 → 9 | Tidak |
| 10 | 8 → 14 | — |
| 11 | 9 → 10 | Ya |
| 12 | 9 → 11 | Tidak |
| 13 | 10 → 14 | — |
| 14 | 11 → 12 | Ya |
| 15 | 11 → 13 | Tidak |
| 16 | 12 → 14 | — |
| 17 | 13 → 14 | — |

Jumlah: N = 14 simpul, E = 17 sisi.

## 5. Perhitungan V(G)

1. `E - N + 2` = 17 − 14 + 2 = **5**
2. Jumlah simpul keputusan + 1 = 4 (simpul 2, 7, 9, 11) + 1 = **5**

Kedua hasil sama: V(G) = **5**. Jumlah jalur independen P1–P5.

## 6. Jalur independen P1–P5

| Jalur | Urutan simpul | Sisi baru yang ditambahkan | Alasan independen |
|---|---|---|---|
| P1 | 1 → 2 → 3 → 14 | 1→2, 2→3, 3→14 | Jalur dasar: keputusan 2 diambil **Ya** |
| P2 | 1 → 2 → 4 → 5 → 6 → 7 → 8 → 14 | 2→4, 4→5, 5→6, 6→7, 7→8, 8→14 | Keputusan 2 dibalik ke **Tidak**; rantai 4–6 dan arm Terlambat belum ada di P1 |
| P3 | 1 → 2 → 4 → 5 → 6 → 7 → 9 → 10 → 14 | 7→9, 9→10 | Keputusan 7 **Tidak**, keputusan 9 **Ya** |
| P4 | 1 → 2 → 4 → 5 → 6 → 7 → 9 → 11 → 12 → 14 | 9→11, 11→12 | Keputusan 9 **Tidak**, keputusan 11 **Ya** |
| P5 | 1 → 2 → 4 → 5 → 6 → 7 → 9 → 11 → 13 → 14 | 11→13 | Keputusan 11 **Tidak** (arm default Aman) |

Setiap jalur menambah paling sedikit satu sisi yang belum dipakai jalur sebelumnya.
Tidak ada kombinasi jalur yang bisa membentuk jalur lain, jadi kelimanya independen.

## 7. Tabel jalur, masukan, harapan, aktual

Masukan memakai `hariIni = 2026-12-12` (parameter), bukan tanggal sistem.
Harapan diturunkan dari aturan pada bagian 2 **sebelum** test dijalankan.

| Jalur | Deadline | Selesai | Sisa hari | Harapan status | Aktual status | Badge / peringatan | Simpul terlewati (rekaman) | Cabang dilewati | Status |
|---|---|---|---|---|---|---|---|---|---|
| P1 | 2026-12-20 | true | +8 | Selesai | Selesai | success / false | 1-2-3-14 | 2→3 (Ya) | Lulus |
| P2 | 2026-12-11 | false | −1 | Terlambat | Terlambat | danger / true | 1-2-4-5-6-7-8-14 | 2→4 (Tidak), 7→8 (Ya) | Lulus |
| P3 | 2026-12-12 | false | 0 | Hari ini | Hari ini | warning / true | 1-2-4-5-6-7-9-10-14 | 7→9 (Tidak), 9→10 (Ya) | Lulus |
| P4 | 2026-12-15 | false | +3 | Mendesak | Mendesak | info / true | 1-2-4-5-6-7-9-11-12-14 | 9→11 (Tidak), 11→12 (Ya) | Lulus |
| P5 | 2026-12-16 | false | +4 | Aman | Aman | secondary / false | 1-2-4-5-6-7-9-11-13-14 | 11→13 (Tidak) | Lulus |

P4 menguji batas atas "Mendesak" (3 hari). P5 menguji batas bawah "Aman" (4 hari).
P2 menguji deadline lewat.

### Cara jejak direkam (bukan karangan)

- Jejak simpul direkam oleh **salinan fungsi berinstrumentasi**
  `tests/Support/StatusDeadlineInstrumented.php`. File itu menyatakan dirinya salinan.
  Salinan mencatat nomor simpul ke `$jejak`, lalu memanggil fungsi asli untuk hasilnya.
- Setiap test menjalankan salinan (untuk jejak) **dan** fungsi asli (untuk hasil aktual),
  lalu memastikan hasil keduanya identik. Jadi salinan tidak boleh menyimpang dari kode asli.
- Keluaran mentah jejak: `pengujian/uas/trace.json`.
- Selain jejak simpul, **cakupan baris** diukur langsung oleh mesin coverage.
  Xdebug 3.4.0 dipasang dengan `xdebug.mode=coverage`, dan PHPUnit menulis laporan
  ke teks serta Clover XML (`pengujian/uas/coverage-clover.xml`).
  Hasilnya ada di bagian 9 dan di `pengujian/uas/output-test-cakupan.txt`.

Jalur yang tidak bisa dijalankan: **tidak ada**. Kelima jalur dapat dijalankan karena
semua kondisi pada kode bisa dicapai dengan masukan tanggal biasa.

## 8. Cacat dan perbaikan

Ada **satu cacat**, ditemukan di luar lima jalur basis saat memeriksa tipe masukan
yang diterima fungsi (`DateTimeInterface`, jadi zona waktu bisa berbeda).

### Cacat

Bila `deadline` dan `hariIni` memakai zona waktu dengan offset berbeda, selisih dua
tengah malam bisa berupa pecahan hari. Contoh: deadline `2026-12-11 00:00 UTC` dan
hari ini `2026-12-12 08:00 WITA` menghasilkan selisih **−16 jam** (kurang dari satu
hari penuh, ≈ −0,67 hari). Cast `(int)`
memotong pecahan ke arah nol, jadi hasilnya `0`, dan fungsi mengembalikan **"Hari ini"**,
padahal tanggal deadline (11 Desember) sudah lewat dari 12 Desember. Aturan
seharusnya: **Terlambat**.

Bukti sebelum perbaikan (`pengujian/uas/bukti-cacat-sebelum.txt`):

```
hariIni  = 2026-12-12T08:00:00+08:00
deadline = 2026-12-11T00:00:00+00:00
tanggal deadline (kalender) = 2026-12-11, sudah lewat dari 2026-12-12
harapan (aturan) = Terlambat
aktual = Hari ini
```

### Perbaikan

Bandingkan **tanggal kalender**, bukan titik waktu. Kedua tanggal diubah ke string
`Y-m-d` lebih dulu, lalu dihitung selisihnya. Keduanya di-parse di zona waktu aplikasi
yang sama, jadi selisih selalu bilangan bulat hari.

```php
// sebelum
$tanggalDeadline = CarbonImmutable::parse($deadline)->startOfDay();
$tanggalHariIni = CarbonImmutable::parse($hariIni)->startOfDay();
$selisihHari = (int) $tanggalHariIni->diffInDays($tanggalDeadline, false);

// sesudah
$tanggalDeadline = CarbonImmutable::parse($deadline)->toDateString();
$tanggalHariIni = CarbonImmutable::parse($hariIni)->toDateString();
$selisihHari = (int) CarbonImmutable::parse($tanggalHariIni)->diffInDays(
    CarbonImmutable::parse($tanggalDeadline),
    false,
);
```

Sesudah perbaikan (`pengujian/uas/bukti-cacat-sesudah.txt`):

```
harapan (aturan) = Terlambat
aktual = Terlambat
```

Test regresi: `regresi_deadline_lewat_dengan_zona_waktu_berbeda_tetap_terlambat` di
`tests/Unit/StatusDeadlineBasisPathTest.php`.

Catatan: pada alur aplikasi normal, kedua masukan memakai zona waktu aplikasi
(`Asia/Makassar`), jadi cacat ini tidak muncul di halaman. Cacat muncul karena fungsi
menerima `DateTimeInterface` dari pemanggil mana pun.

### Jalankan ulang semua jalur sesudah perbaikan

```
Tests:    6 passed (16 assertions)   # 5 jalur + 1 regresi
```

Test lama `tests/Unit/StatusDeadlineTest.php` juga dijalankan ulang: **9 passed**.

## 9. Cakupan sisi dan simpul

- Cakupan sisi: **17/17 = 100%**
  - P1: 1→2, 2→3, 3→14
  - P2: 2→4, 4→5, 5→6, 6→7, 7→8, 8→14
  - P3: 7→9, 9→10, 10→14
  - P4: 9→11, 11→12, 12→14
  - P5: 11→13, 13→14
- Cakupan simpul: **14/14 = 100%**
- Cakupan jalur basis: **5/5 = 100%**

### Cakupan baris (diukur mesin coverage)

Perintah:

```
php vendor/bin/phpunit tests/Unit/StatusDeadlineBasisPathTest.php \
  tests/Unit/StatusDeadlineTest.php \
  --coverage-text --coverage-clover pengujian/uas/coverage-clover.xml
```

Ringkasan `App\Support\StatusDeadline`:

| Ukuran | Hasil |
|---|---|
| Methods | 100.00% (2/2) |
| Lines / statements | **100.00% (17/17)** |

Tidak ada baris yang tidak tereksekusi. Rincian per baris ada di
`pengujian/uas/coverage-clover.xml`. Jumlah hitungan per baris di berkas itu
bergantung pada berapa test yang dijalankan dalam satu perintah (15 test pada
jalankan terakhir), jadi yang dipakai di laporan ini hanya ringkasan 17/17.

## 10. Commit

Branch: `uas`. Ada dua commit:

1. `Uji whitebox basis path untuk StatusDeadline` — perbaikan kode, test, bukti, laporan awal.
2. `Pasang Xdebug dan Graphviz untuk cakupan baris penuh` — pemasangan alat, cakupan baris, `graph.png`.

Hash lengkap: `git log --oneline` pada branch `uas`.

## 11. Versi dan alat

| Alat | Versi / keterangan |
|---|---|
| PHP | 8.4.27 (ZTS, VS17, x64, Laragon) |
| Laravel | 13.46.0 |
| PHPUnit | 12.5.48 |
| Carbon | 3.15.2 |
| Coverage driver | Xdebug 3.4.0 (`xdebug.mode=coverage`), PCOV: tidak ada |
| Library coverage | phpunit/php-code-coverage 12.5.8 |
| Jejak simpul | salinan berinstrumentasi `tests/Support/StatusDeadlineInstrumented.php` |
| Graphviz | 16.1.3 (portable, `C:\laragon\bin\graphviz\Graphviz-16.1.3-win64\bin`) |
| Shell | Git Bash di Windows |

Perintah test:

```
php artisan test --compact tests/Unit/StatusDeadlineBasisPathTest.php
php artisan test --compact tests/Unit/StatusDeadlineTest.php
php vendor/bin/phpunit tests/Unit/StatusDeadlineBasisPathTest.php tests/Unit/StatusDeadlineTest.php \
  --coverage-text --coverage-clover pengujian/uas/coverage-clover.xml
```

## 12. Alat yang dipasang untuk pengujian menyeluruh

Sebelumnya dua batasan menghalangi pengujian menyeluruh. Keduanya sudah dipasang.

| Batasan | Tindakan | Bukti |
|---|---|---|
| Tidak ada pengukur cakupan baris | Pasang Xdebug 3.4.0 untuk PHP 8.4 ZTS VS17 x64 di `ext/` PHP Laragon, lalu tambah `zend_extension` + `xdebug.mode=coverage` di `php.ini` | `php -m` menampilkan Xdebug; PHPUnit menulis `--coverage-text` |
| Tidak ada Graphviz | Pasang Graphviz 16.1.3 versi portable (tanpa admin) di `C:\laragon\bin\graphviz` | `dot -V` = 16.1.3; `graph.png` terbentuk |

Catatan pemasangan:

- `php.ini` asli dicadangkan ke `php.ini.bak-sebelum-whitebox`.
- PCOV tidak dipakai karena PCOV tidak mendukung PHP ZTS. Xdebug mendukung ZTS.
- Graphviz resmi lewat `winget` gagal (`0x800704c7`, butuh izin admin), jadi dipakai
  arsip ZIP resmi dari GitLab Graphviz. Tidak perlu hak admin.
- Dampak ke kecepatan: Xdebug memperlambat test (6 test menjadi sekitar 15 detik
  pada jalankan pertama). Hasil test tidak berubah: tetap lulus.
- Cakupan baris hanya dihitung untuk `app/Support/StatusDeadline.php`; angka
  ringkasan global (13,19%) bukan sasaran uji ini.
