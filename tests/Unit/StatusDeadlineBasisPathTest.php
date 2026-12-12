<?php

namespace Tests\Unit;

use App\Support\StatusDeadline;
use PHPUnit\Framework\Attributes\AfterClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\StatusDeadlineInstrumented;
use Tests\TestCase;

/**
 * Basis Path Testing untuk App\Support\StatusDeadline::untuk().
 *
 * Satu test untuk tiap jalur independen P1..P5 (V(G) = 5).
 * Hari ini SELALU diberikan sebagai parameter (2026-12-12), bukan tanggal sistem.
 *
 * Xdebug/PCOV tidak tersedia, jadi jejak simpul direkam oleh SALINAN
 * berinstrumentasi di Tests\Support\StatusDeadlineInstrumented.
 * Hasil aktual tetap diambil dari kode aplikasi asli, lalu dibandingkan
 * dengan hasil salinan agar salinan tidak menyimpang.
 */
class StatusDeadlineBasisPathTest extends TestCase
{
    private const HARI_INI = '2026-12-12';

    /** @var list<array<string, mixed>> */
    private static array $rekaman = [];

    #[AfterClass]
    public static function tulisTrace(): void
    {
        $berkas = dirname(__DIR__, 2).'/pengujian/uas/trace.json';

        $data = [
            'fungsi' => 'App\\Support\\StatusDeadline::untuk',
            'berkas' => 'app/Support/StatusDeadline.php',
            'hari_ini_parameter' => self::HARI_INI,
            'php' => PHP_VERSION,
            'sumber_jejak' => 'SALINAN berinstrumentasi Tests\\Support\\StatusDeadlineInstrumented (jejak simpul; cakupan baris diukur Xdebug)',
            'xdebug' => phpversion('xdebug') ?: 'tidak ada',
            'waktu' => date('c'),
            'jalur' => self::$rekaman,
        ];

        @mkdir(dirname($berkas), 0777, true);
        file_put_contents($berkas, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);
    }

    #[Test]
    public function p1_tugas_selesai_lalu_selesai(): void
    {
        $this->jalankan(
            jalur: 'P1',
            deadline: '2026-12-20',
            selesai: true,
            harapanStatus: 'Selesai',
            harapanSimpul: [1, 2, 3, 14],
        );
    }

    #[Test]
    public function p2_belum_selesai_deadline_sudah_lewat_lalu_terlambat(): void
    {
        $this->jalankan(
            jalur: 'P2',
            deadline: '2026-12-11',
            selesai: false,
            harapanStatus: 'Terlambat',
            harapanSimpul: [1, 2, 4, 5, 6, 7, 8, 14],
        );
    }

    #[Test]
    public function p3_sisa_nol_hari_lalu_hari_ini(): void
    {
        $this->jalankan(
            jalur: 'P3',
            deadline: '2026-12-12',
            selesai: false,
            harapanStatus: 'Hari ini',
            harapanSimpul: [1, 2, 4, 5, 6, 7, 9, 10, 14],
        );
    }

    #[Test]
    public function p4_sisa_tiga_hari_lalu_mendesak(): void
    {
        $this->jalankan(
            jalur: 'P4',
            deadline: '2026-12-15',
            selesai: false,
            harapanStatus: 'Mendesak',
            harapanSimpul: [1, 2, 4, 5, 6, 7, 9, 11, 12, 14],
        );
    }

    #[Test]
    public function p5_sisa_empat_hari_lalu_aman(): void
    {
        $this->jalankan(
            jalur: 'P5',
            deadline: '2026-12-16',
            selesai: false,
            harapanStatus: 'Aman',
            harapanSimpul: [1, 2, 4, 5, 6, 7, 9, 11, 13, 14],
        );
    }

    #[Test]
    public function regresi_deadline_lewat_dengan_zona_waktu_berbeda_tetap_terlambat(): void
    {
        $hariIni = \Carbon\CarbonImmutable::parse('2026-12-12 08:00:00', 'Asia/Makassar');
        $deadline = \Carbon\CarbonImmutable::parse('2026-12-11 00:00:00', 'UTC');

        $hasil = StatusDeadline::untuk($deadline, false, $hariIni);

        $this->assertSame('Terlambat', $hasil['status'], 'tanggal 2026-12-11 sudah lewat dari 2026-12-12');
    }

    /**
     * @param  list<int>  $harapanSimpul
     */
    private function jalankan(
        string $jalur,
        string $deadline,
        bool $selesai,
        string $harapanStatus,
        array $harapanSimpul,
    ): void {
        StatusDeadlineInstrumented::reset();

        $hasilSalinan = StatusDeadlineInstrumented::untuk($deadline, $selesai, self::HARI_INI);
        $simpul = StatusDeadlineInstrumented::$jejak;

        $hasil = StatusDeadline::untuk($deadline, $selesai, self::HARI_INI);

        self::$rekaman[] = [
            'jalur' => $jalur,
            'deadline' => $deadline,
            'hari_ini' => self::HARI_INI,
            'selesai' => $selesai,
            'sisa_hari' => (int) \Carbon\CarbonImmutable::parse(self::HARI_INI)
                ->startOfDay()
                ->diffInDays(\Carbon\CarbonImmutable::parse($deadline)->startOfDay(), false),
            'masukan' => ['deadline' => $deadline, 'selesai' => $selesai, 'hariIni' => self::HARI_INI],
            'harapan_status' => $harapanStatus,
            'aktual' => $hasil,
            'harapan_simpul' => $harapanSimpul,
            'simpul_dilewati' => $simpul,
            'simpul_sesuai_harapan' => $simpul === $harapanSimpul,
            'aktual_sama_dengan_salinan' => $hasil === $hasilSalinan,
        ];

        $this->assertSame($harapanStatus, $hasil['status'], "{$jalur}: status");
        $this->assertSame(
            $harapanSimpul,
            $simpul,
            "{$jalur}: simpul yang dilewati (rekaman salinan berinstrumentasi)",
        );
        $this->assertSame(
            $hasil,
            $hasilSalinan,
            "{$jalur}: hasil salinan berinstrumentasi harus sama dengan kode asli",
        );
    }
}
