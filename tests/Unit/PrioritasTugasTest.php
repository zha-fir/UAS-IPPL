<?php

namespace Tests\Unit;

use App\Models\Tugas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrioritasTugasTest extends TestCase
{
    use RefreshDatabase;

    public function test_tugas_diurutkan_deadline_lalu_kesulitan_tertinggi(): void
    {
        Tugas::factory()->create([
            'judul' => 'Deadline Jauh, Sulit',
            'deadline' => '2026-12-20',
            'kesulitan' => 3,
        ]);
        Tugas::factory()->create([
            'judul' => 'Deadline Dekat, Mudah',
            'deadline' => '2026-12-11',
            'kesulitan' => 1,
        ]);
        Tugas::factory()->create([
            'judul' => 'Deadline Dekat, Sulit',
            'deadline' => '2026-12-11',
            'kesulitan' => 3,
        ]);
        Tugas::factory()->create([
            'judul' => 'Deadline Dekat, Sedang',
            'deadline' => '2026-12-11',
            'kesulitan' => 2,
        ]);

        $urutan = Tugas::query()->urutPrioritas()->pluck('judul')->all();

        $this->assertSame([
            'Deadline Dekat, Sulit',
            'Deadline Dekat, Sedang',
            'Deadline Dekat, Mudah',
            'Deadline Jauh, Sulit',
        ], $urutan);
    }

    public function test_kesulitan_default_adalah_sedang(): void
    {
        $tugas = new Tugas([
            'mata_kuliah' => 'Basis Data',
            'judul' => 'Tanpa kesulitan eksplisit',
            'deadline' => '2026-12-15',
        ]);

        $this->assertSame(2, $tugas->kesulitan);
        $this->assertSame('Sedang', $tugas->labelKesulitan());
    }
}
