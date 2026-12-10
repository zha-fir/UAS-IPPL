<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTugasRequest;
use App\Models\Tugas;
use App\Support\StatusDeadline;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TugasController extends Controller
{
    /**
     * Tampilkan daftar tugas urut deadline beserta statusnya.
     */
    public function index(): View
    {
        $hariIni = CarbonImmutable::now();

        $barisTugas = Tugas::query()
            ->orderBy('deadline')
            ->orderBy('id')
            ->get()
            ->map(fn (Tugas $tugas): array => [
                'tugas' => $tugas,
                'status' => StatusDeadline::untuk($tugas->deadline, $tugas->selesai, $hariIni),
            ]);

        $jumlahStatus = $barisTugas->countBy(
            fn (array $baris): string => $baris['status']['status']
        );

        return view('tugas.index', [
            'barisTugas' => $barisTugas,
            'ringkasan' => [
                'terlambat' => $jumlahStatus->get(StatusDeadline::TERLAMBAT, 0),
                'hari_ini' => $jumlahStatus->get(StatusDeadline::HARI_INI, 0),
                'mendesak' => $jumlahStatus->get(StatusDeadline::MENDESAK, 0),
            ],
            'tanggalHariIni' => $hariIni->locale('id')->translatedFormat('l, d F Y'),
        ]);
    }

    /**
     * Simpan tugas baru.
     */
    public function store(StoreTugasRequest $request): RedirectResponse
    {
        Tugas::create($request->validated());

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Tugas berhasil dicatat.');
    }
}
