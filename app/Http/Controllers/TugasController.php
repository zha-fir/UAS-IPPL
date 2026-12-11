<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTugasRequest;
use App\Http\Requests\UpdateTugasRequest;
use App\Models\Tugas;
use App\Support\StatusDeadline;
use Carbon\CarbonImmutable;
use Database\Seeders\TugasSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TugasController extends Controller
{
    /**
     * Tampilkan daftar tugas yang belum selesai beserta statusnya.
     */
    public function index(): View
    {
        $hariIni = CarbonImmutable::now();

        $semuaTugas = Tugas::query()
            ->urutPrioritas()
            ->get();

        $barisTugas = $semuaTugas
            ->where('selesai', false)
            ->values()
            ->map(fn (Tugas $tugas): array => [
                'tugas' => $tugas,
                'status' => StatusDeadline::untuk($tugas->deadline, $tugas->selesai, $hariIni),
            ]);

        $barisSelesai = $semuaTugas
            ->where('selesai', true)
            ->values()
            ->map(fn (Tugas $tugas): array => [
                'tugas' => $tugas,
                'status' => StatusDeadline::untuk($tugas->deadline, $tugas->selesai, $hariIni),
            ]);

        $jumlahStatus = $semuaTugas->countBy(
            fn (Tugas $tugas): string => StatusDeadline::untuk($tugas->deadline, $tugas->selesai, $hariIni)['status']
        );

        return view('tugas.index', [
            'barisTugas' => $barisTugas,
            'barisSelesai' => $barisSelesai,
            'ringkasan' => [
                'terlambat' => $jumlahStatus->get(StatusDeadline::TERLAMBAT, 0),
                'hari_ini' => $jumlahStatus->get(StatusDeadline::HARI_INI, 0),
                'mendesak' => $jumlahStatus->get(StatusDeadline::MENDESAK, 0),
            ],
            'totalTugas' => $semuaTugas->count(),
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

    /**
     * Tampilkan formulir edit tugas.
     */
    public function edit(Tugas $tugas): View
    {
        return view('tugas.edit', [
            'tugas' => $tugas,
        ]);
    }

    /**
     * Perbarui data tugas.
     */
    public function update(UpdateTugasRequest $request, Tugas $tugas): RedirectResponse
    {
        $tugas->update($request->validated());

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Tugas berhasil diperbarui.');
    }

    /**
     * Tandai tugas sebagai selesai.
     */
    public function selesaikan(Tugas $tugas): RedirectResponse
    {
        $tugas->update(['selesai' => true]);

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Tugas ditandai selesai.');
    }

    /**
     * Batalkan status selesai pada tugas.
     */
    public function batalkan(Tugas $tugas): RedirectResponse
    {
        $tugas->update(['selesai' => false]);

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Status selesai dibatalkan.');
    }

    /**
     * Hapus tugas.
     */
    public function destroy(Tugas $tugas): RedirectResponse
    {
        $tugas->delete();

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Tugas berhasil dihapus.');
    }

    /**
     * Ganti seluruh data tugas dengan data contoh.
     */
    public function contoh(): RedirectResponse
    {
        (new TugasSeeder)->run();

        return redirect()
            ->route('tugas.index')
            ->with('sukses', 'Data contoh berhasil dimuat ulang.');
    }
}
