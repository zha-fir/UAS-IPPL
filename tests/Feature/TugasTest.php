<?php

namespace Tests\Feature;

use App\Models\Tugas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TugasTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_menampilkan_tugas_urut_deadline(): void
    {
        Tugas::factory()->create([
            'judul' => 'Tugas Paling Akhir',
            'deadline' => now()->addDays(10)->toDateString(),
        ]);
        Tugas::factory()->create([
            'judul' => 'Tugas Paling Awal',
            'deadline' => now()->addDay()->toDateString(),
        ]);

        $response = $this->get(route('tugas.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['Tugas Paling Awal', 'Tugas Paling Akhir']);
    }

    public function test_banner_peringatan_tampil_untuk_tugas_hari_ini(): void
    {
        Tugas::factory()->create([
            'deadline' => now()->toDateString(),
            'selesai' => false,
        ]);

        $this->get(route('tugas.index'))
            ->assertOk()
            ->assertSee('Perhatian!');
    }

    public function test_tugas_baru_dapat_disimpan(): void
    {
        $response = $this->post(route('tugas.store'), [
            'mata_kuliah' => 'Basis Data',
            'judul' => 'Normalisasi tabel',
            'deadline' => now()->addDays(5)->toDateString(),
        ]);

        $response->assertRedirect(route('tugas.index'));
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('tugas', [
            'mata_kuliah' => 'Basis Data',
            'judul' => 'Normalisasi tabel',
            'selesai' => false,
        ]);
    }

    public function test_input_tidak_valid_ditolak(): void
    {
        $response = $this->from(route('tugas.index'))->post(route('tugas.store'), [
            'mata_kuliah' => '',
            'judul' => '',
            'deadline' => 'bukan-tanggal',
        ]);

        $response->assertRedirect(route('tugas.index'));
        $response->assertSessionHasErrors(['mata_kuliah', 'judul', 'deadline']);

        $this->assertDatabaseCount('tugas', 0);
    }
}
