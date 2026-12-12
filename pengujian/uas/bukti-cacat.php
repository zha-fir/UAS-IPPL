<?php
require __DIR__.'/../../vendor/autoload.php';

use App\Support\StatusDeadline;
use Carbon\CarbonImmutable;

$hariIni = CarbonImmutable::parse('2026-12-12 08:00:00', 'Asia/Makassar');
$deadline = CarbonImmutable::parse('2026-12-11 00:00:00', 'UTC');

echo 'hariIni  = '.$hariIni->toIso8601String().PHP_EOL;
echo 'deadline = '.$deadline->toIso8601String().PHP_EOL;
echo 'tanggal deadline (kalender) = 2026-12-11, sudah lewat dari 2026-12-12'.PHP_EOL;
echo 'harapan (aturan) = Terlambat'.PHP_EOL;
echo 'aktual = '.StatusDeadline::untuk($deadline, false, $hariIni)['status'].PHP_EOL;
