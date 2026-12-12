<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use DateTimeInterface;

final class StatusDeadline
{
    public const SELESAI = 'Selesai';

    public const TERLAMBAT = 'Terlambat';

    public const HARI_INI = 'Hari ini';

    public const MENDESAK = 'Mendesak';

    public const AMAN = 'Aman';

    /**
     * Tentukan status sebuah tugas berdasarkan deadline dan tanggal hari ini.
     *
     * @return array{status: string, badge: string, peringatan: bool}
     */
    public static function untuk(
        DateTimeInterface|string $deadline,
        bool $selesai,
        DateTimeInterface|string $hariIni,
    ): array {
        if ($selesai) {
            return self::hasil(self::SELESAI, 'success');
        }

        $tanggalDeadline = CarbonImmutable::parse($deadline)->toDateString();
        $tanggalHariIni = CarbonImmutable::parse($hariIni)->toDateString();
        $selisihHari = (int) CarbonImmutable::parse($tanggalHariIni)->diffInDays(
            CarbonImmutable::parse($tanggalDeadline),
            false,
        );

        return match (true) {
            $selisihHari < 0 => self::hasil(self::TERLAMBAT, 'danger'),
            $selisihHari === 0 => self::hasil(self::HARI_INI, 'warning'),
            $selisihHari <= 3 => self::hasil(self::MENDESAK, 'info'),
            default => self::hasil(self::AMAN, 'secondary'),
        };
    }

    /**
     * @return array{status: string, badge: string, peringatan: bool}
     */
    private static function hasil(string $status, string $badge): array
    {
        return [
            'status' => $status,
            'badge' => $badge,
            'peringatan' => in_array($status, [self::TERLAMBAT, self::HARI_INI, self::MENDESAK], true),
        ];
    }
}
