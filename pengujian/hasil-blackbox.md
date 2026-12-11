# Hasil Pengujian Black-Box (BVA) — KELARIN-v2

## Informasi Pengujian

| Item | Keterangan |
| --- | --- |
| URL | http://127.0.0.1:8000 |
| Tanggal & jam | 11 Desember 2026, pukul 20:55 WITA (Asia/Makassar) |
| Browser | Chromium 156.0.8078.4, headless, viewport 1440×900 (dijalankan dengan Playwright 1.66.0) |
| Commit | `04037300ce07cc47d79bbcebb8282dadd7889beb` |
| Metode | Black-box lewat antarmuka: isi modal "Tambah Tugas" → simpan → baca label Status pada baris hasil → hapus hanya tugas uji |

Tanggal acuan pengujian: **11 Desember 2026**. Deadline yang dipakai:

- BB-01: 13 Desember 2026 → sisa **2 hari**
- BB-02: 14 Desember 2026 → sisa **3 hari**
- BB-03: 15 Desember 2026 → sisa **4 hari**

Isian tetap setiap kasus: Mata Kuliah `IPPL`, Judul Tugas `Uji BVA`, Kesulitan `2 - Sedang`.

## Tabel Hasil

| ID | Masukan | Harapan | Aktual | Lulus/Gagal | Bukti |
| --- | --- | --- | --- | --- | --- |
| BB-01 | IPPL / Uji BVA / kesulitan 2 / deadline 13 Des 2026 (sisa 2 hari) | Mendesak | Mendesak | Lulus | `pengujian/BB-01.png` |
| BB-02 | IPPL / Uji BVA / kesulitan 2 / deadline 14 Des 2026 (sisa 3 hari) | Mendesak | Mendesak | Lulus | `pengujian/BB-02.png` |
| BB-03 | IPPL / Uji BVA / kesulitan 2 / deadline 15 Des 2026 (sisa 4 hari) | Aman | Aman | Lulus | `pengujian/BB-03.png` |

## Teks Halaman yang Menjadi Dasar Kolom Aktual

Teks diambil dari badge Status pada baris tugas uji setelah penyimpanan (seluruh isi baris ditampilkan agar dapat ditelusuri):

- BB-01: `IPPL Uji BVA 13 Des 2026 2 · Sedang Mendesak Selesai Edit Hapus`
- BB-02: `IPPL Uji BVA 14 Des 2026 2 · Sedang Mendesak Selesai Edit Hapus`
- BB-03: `IPPL Uji BVA 15 Des 2026 2 · Sedang Aman Selesai Edit Hapus`

Pada ketiga kasus, setelah klik **Simpan Tugas** halaman menampilkan notifikasi "Tersimpan. Tugas berhasil dicatat." dan baris tugas muncul di daftar **Belum Selesai**.

## Catatan Kebersihan Data

Setelah setiap kasus, tugas uji dihapus melalui tombol **Hapus** pada baris tersebut (dialog konfirmasi disetujui). Setelah pengujian selesai, jumlah tugas di database kembali menjadi **8** (jumlah sebelum pengujian) dan tidak ada lagi tugas berjudul "Uji BVA". Tugas lain tidak diubah atau dihapus, dan tidak ada kode aplikasi yang diubah.

## Kesimpulan

Ketiga kasus batas (BVA) berjalan sesuai aturan: sisa 2 dan 3 hari berstatus **Mendesak**, sedangkan sisa 4 hari berstatus **Aman**. Tidak ada kasus yang gagal maupun langkah yang tidak terlaksana.

## Berkas Pendukung

- `pengujian/BB-01.png`, `pengujian/BB-02.png`, `pengujian/BB-03.png` — tangkapan layar tiap kasus (diambil sebelum tugas uji dihapus).
- `pengujian/run-blackbox.cjs` — skrip Playwright yang menjalankan ketiga kasus.
- `pengujian/results.json` — keluaran mentah skrip (nilai aktual dan status penghapusan).
