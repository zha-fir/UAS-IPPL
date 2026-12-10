<?php

namespace Tests\Unit;

use App\Support\StatusDeadline;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StatusDeadlineTest extends TestCase
{
    private const HARI_INI = '2026-12-10';

    #[DataProvider('batasSisaHari')]
    public function test_batas_sisa_hari_menentukan_status(
        int $sisaHari,
        string $statusDiharapkan,
        string $badgeDiharapkan,
        bool $peringatanDiharapkan,
    ): void {
        $deadline = CarbonImmutable::parse(self::HARI_INI)->addDays($sisaHari)->toDateString();

        $hasil = StatusDeadline::untuk($deadline, false, self::HARI_INI);

        $this->assertSame($statusDiharapkan, $hasil['status'], "sisa {$sisaHari} hari");
        $this->assertSame($badgeDiharapkan, $hasil['badge'], "sisa {$sisaHari} hari");
        $this->assertSame($peringatanDiharapkan, $hasil['peringatan'], "sisa {$sisaHari} hari");
    }

    /**
     * @return array<string, array{int, string, string, bool}>
     */
    public static function batasSisaHari(): array
    {
        return [
            'sisa -1 hari: terlambat' => [-1, StatusDeadline::TERLAMBAT, 'danger', true],
            'sisa 0 hari: hari ini' => [0, StatusDeadline::HARI_INI, 'warning', true],
            'sisa 1 hari: mendesak' => [1, StatusDeadline::MENDESAK, 'info', true],
            'sisa 3 hari: masih mendesak' => [3, StatusDeadline::MENDESAK, 'info', true],
            'sisa 4 hari: aman' => [4, StatusDeadline::AMAN, 'secondary', false],
        ];
    }

    #[DataProvider('contohDeadlineSelesai')]
    public function test_tugas_selesai_selalu_berstatus_selesai(string $deadline): void
    {
        $hasil = StatusDeadline::untuk($deadline, true, self::HARI_INI);

        $this->assertSame(StatusDeadline::SELESAI, $hasil['status']);
        $this->assertSame('success', $hasil['badge']);
        $this->assertFalse($hasil['peringatan']);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function contohDeadlineSelesai(): array
    {
        return [
            'selesai meski deadline kemarin' => ['2026-12-09'],
            'selesai meski deadline hari ini' => ['2026-12-10'],
            'selesai meski deadline besok' => ['2026-12-11'],
        ];
    }

    public function test_status_dihitung_per_hari_di_zona_waktu_asia_makassar(): void
    {
        $hariIni = CarbonImmutable::parse('2026-12-10 23:30:00', 'Asia/Makassar');
        $besok = CarbonImmutable::parse('2026-12-11 00:15:00', 'Asia/Makassar');

        $hasil = StatusDeadline::untuk($besok, false, $hariIni);

        $this->assertSame(StatusDeadline::MENDESAK, $hasil['status']);
    }
}
