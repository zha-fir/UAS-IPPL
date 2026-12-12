<?php

namespace Tests\Support;

use App\Support\StatusDeadline;
use Carbon\CarbonImmutable;
use DateTimeInterface;

/**
 * SALINAN instrumentasi dari App\Support\StatusDeadline::untuk().
 *
 * Ini BUKAN kode aplikasi. Logika percabangan disalin apa adanya dari
 * app/Support/StatusDeadline.php dan hanya ditambah pencatat nomor simpul
 * (catat()) karena Xdebug dan PCOV tidak tersedia di mesin ini.
 * Salinan ini dipakai HANYA untuk merekam simpul yang dilewati.
 */
final class StatusDeadlineInstrumented
{
    /** @var list<int> */
    public static array $jejak = [];

    public static function reset(): void
    {
        self::$jejak = [];
    }

    private static function catat(int $simpul): void
    {
        self::$jejak[] = $simpul;
    }

    /**
     * @return array{status: string, badge: string, peringatan: bool}
     */
    public static function untuk(
        DateTimeInterface|string $deadline,
        bool $selesai,
        DateTimeInterface|string $hariIni,
    ): array {
        self::catat(1); // Masuk

        self::catat(2); // keputusan: selesai?
        if ($selesai) {
            self::catat(3); // return Selesai
            self::catat(14); // Keluar

            return StatusDeadline::untuk($deadline, true, $hariIni);
        }

        self::catat(4); // tanggalDeadline = ...
        $tanggalDeadline = CarbonImmutable::parse($deadline)->toDateString();
        self::catat(5); // tanggalHariIni = ...
        $tanggalHariIni = CarbonImmutable::parse($hariIni)->toDateString();
        self::catat(6); // selisihHari = ...
        $selisihHari = (int) CarbonImmutable::parse($tanggalHariIni)->diffInDays(
            CarbonImmutable::parse($tanggalDeadline),
            false,
        );

        self::catat(7); // keputusan: selisihHari < 0?
        if ($selisihHari < 0) {
            self::catat(8); // return Terlambat
        } else {
            self::catat(9); // keputusan: selisihHari === 0?
            if ($selisihHari === 0) {
                self::catat(10); // return Hari ini
            } else {
                self::catat(11); // keputusan: selisihHari <= 3?
                if ($selisihHari <= 3) {
                    self::catat(12); // return Mendesak
                } else {
                    self::catat(13); // return Aman (default)
                }
            }
        }

        self::catat(14); // Keluar

        return StatusDeadline::untuk($deadline, $selesai, $hariIni);
    }
}
