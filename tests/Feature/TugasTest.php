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

    public function test_tugas_dengan_deadline_sama_diurutkan_dari_kesulitan_tertinggi(): void
    {
        $deadline = now()->addDays(2)->toDateString();

        Tugas::factory()->create([
            'judul' => 'Tugas Mudah',
            'deadline' => $deadline,
            'kesulitan' => 1,
        ]);
        Tugas::factory()->create([
            'judul' => 'Tugas Sulit',
            'deadline' => $deadline,
            'kesulitan' => 3,
        ]);
        Tugas::factory()->create([
            'judul' => 'Tugas Sedang',
            'deadline' => $deadline,
            'kesulitan' => 2,
        ]);

        $this->get(route('tugas.index'))
            ->assertOk()
            ->assertSeeInOrder(['Tugas Sulit', 'Tugas Sedang', 'Tugas Mudah']);
    }

    public function test_tugas_selesai_dipisahkan_dari_daftar_belum_selesai(): void
    {
        Tugas::factory()->create([
            'judul' => 'Tugas Aktif',
            'selesai' => false,
        ]);
        Tugas::factory()->create([
            'judul' => 'Tugas Sudah Beres',
            'selesai' => true,
        ]);

        $this->get(route('tugas.index'))
            ->assertOk()
            ->assertSee('Tugas Aktif')
            ->assertSee('Tugas Sudah Beres')
            ->assertSeeInOrder(['Belum Selesai', 'Selesai']);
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
            'kesulitan' => 2,
        ]);

        $response->assertRedirect(route('tugas.index'));
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('tugas', [
            'mata_kuliah' => 'Basis Data',
            'judul' => 'Normalisasi tabel',
            'kesulitan' => 2,
            'selesai' => false,
        ]);
    }

    public function test_input_tidak_valid_ditolak(): void
    {
        $response = $this->from(route('tugas.index'))->post(route('tugas.store'), [
            'mata_kuliah' => '',
            'judul' => '',
            'deadline' => 'bukan-tanggal',
            'kesulitan' => 5,
        ]);

        $response->assertRedirect(route('tugas.index'));
        $response->assertSessionHasErrors(['mata_kuliah', 'judul', 'deadline', 'kesulitan']);

        $this->assertDatabaseCount('tugas', 0);
    }

    public function test_form_edit_menampilkan_data_tugas(): void
    {
        $tugas = Tugas::factory()->create([
            'judul' => 'Judul Lama',
            'kesulitan' => 3,
        ]);

        $this->get(route('tugas.edit', $tugas))
            ->assertOk()
            ->assertSee('Judul Lama')
            ->assertSee('value="3" selected', false);
    }

    public function test_tugas_dapat_diperbarui(): void
    {
        $tugas = Tugas::factory()->create([
            'judul' => 'Judul Lama',
            'kesulitan' => 1,
        ]);

        $response = $this->put(route('tugas.update', $tugas), [
            'mata_kuliah' => 'Pemrograman Web',
            'judul' => 'Judul Baru',
            'deadline' => now()->addDays(4)->toDateString(),
            'kesulitan' => 3,
        ]);

        $response->assertRedirect(route('tugas.index'));
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('tugas', [
            'id' => $tugas->id,
            'mata_kuliah' => 'Pemrograman Web',
            'judul' => 'Judul Baru',
            'kesulitan' => 3,
        ]);
    }

    public function test_tugas_dapat_ditandai_selesai_dan_dibatalkan(): void
    {
        $tugas = Tugas::factory()->create(['selesai' => false]);

        $this->patch(route('tugas.selesai', $tugas))
            ->assertRedirect(route('tugas.index'))
            ->assertSessionHas('sukses');
        $this->assertTrue($tugas->refresh()->selesai);

        $this->patch(route('tugas.batal', $tugas))
            ->assertRedirect(route('tugas.index'))
            ->assertSessionHas('sukses');
        $this->assertFalse($tugas->refresh()->selesai);
    }

    public function test_tugas_dapat_dihapus(): void
    {
        $tugas = Tugas::factory()->create();

        $this->delete(route('tugas.destroy', $tugas))
            ->assertRedirect(route('tugas.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('tugas', ['id' => $tugas->id]);
    }

    public function test_tombol_data_contoh_mengisi_ulang_tugas(): void
    {
        Tugas::factory()->count(2)->create();

        $this->post(route('tugas.contoh'))
            ->assertRedirect(route('tugas.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseCount('tugas', 7);
        $this->assertDatabaseHas('tugas', [
            'mata_kuliah' => 'Statistika',
            'kesulitan' => 3,
        ]);
    }
}
