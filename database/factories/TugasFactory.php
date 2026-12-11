<?php

namespace Database\Factories;

use App\Models\Tugas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tugas>
 */
class TugasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mata_kuliah' => fake()->randomElement([
                'Algoritma dan Pemrograman',
                'Basis Data',
                'Jaringan Komputer',
                'Pemrograman Web',
                'Sistem Operasi',
                'Struktur Data',
            ]),
            'judul' => fake()->sentence(3),
            'deadline' => now()->addDays(fake()->numberBetween(1, 14))->toDateString(),
            'kesulitan' => fake()->numberBetween(1, 3),
            'selesai' => false,
        ];
    }
}
