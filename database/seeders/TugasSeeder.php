<?php

namespace Database\Seeders;

use App\Models\Tugas;
use Illuminate\Database\Seeder;

class TugasSeeder extends Seeder
{
    /**
     * Seed contoh tugas dengan tanggal relatif terhadap hari ini.
     */
    public function run(): void
    {
        Tugas::query()->delete();

        $hariIni = now()->startOfDay();

        $contohTugas = [
            [
                'mata_kuliah' => 'Statistika',
                'judul' => 'Tugas regresi linear',
                'deadline' => $hariIni->copy()->subDays(3),
                'kesulitan' => 3,
                'selesai' => false,
            ],
            [
                'mata_kuliah' => 'Algoritma dan Pemrograman',
                'judul' => 'Analisis kompleksitas algoritma sorting',
                'deadline' => $hariIni->copy()->subDay(),
                'kesulitan' => 3,
                'selesai' => false,
            ],
            [
                'mata_kuliah' => 'Jaringan Komputer',
                'judul' => 'Laporan praktikum subnetting',
                'deadline' => $hariIni->copy(),
                'kesulitan' => 2,
                'selesai' => false,
            ],
            [
                'mata_kuliah' => 'Basis Data',
                'judul' => 'ERD sistem perpustakaan',
                'deadline' => $hariIni->copy()->addDay(),
                'kesulitan' => 1,
                'selesai' => false,
            ],
            [
                'mata_kuliah' => 'Struktur Data',
                'judul' => 'Implementasi linked list',
                'deadline' => $hariIni->copy()->addDays(3),
                'kesulitan' => 2,
                'selesai' => false,
            ],
            [
                'mata_kuliah' => 'Pemrograman Web',
                'judul' => 'Membuat aplikasi CRUD Laravel',
                'deadline' => $hariIni->copy()->addDays(14),
                'kesulitan' => 3,
                'selesai' => false,
            ],
            [
                'mata_kuliah' => 'Sistem Operasi',
                'judul' => 'Resume manajemen memori',
                'deadline' => $hariIni->copy()->subDay(),
                'kesulitan' => 1,
                'selesai' => true,
            ],
        ];

        foreach ($contohTugas as $contoh) {
            Tugas::create([
                'mata_kuliah' => $contoh['mata_kuliah'],
                'judul' => $contoh['judul'],
                'deadline' => $contoh['deadline']->toDateString(),
                'kesulitan' => $contoh['kesulitan'],
                'selesai' => $contoh['selesai'],
            ]);
        }
    }
}
