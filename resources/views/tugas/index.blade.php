@extends('layouts.app')

@section('title', 'Daftar Tugas - Ingat Tugas')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
        <div>
            <span class="eyebrow"><i class="bi bi-mortarboard"></i> Dashboard Tugas</span>
            <h1 class="page-title mt-1 mb-1">Daftar Tugas</h1>
            <p class="text-body-secondary mb-0">Semua tugas kuliah, diurutkan dari deadline terdekat.</p>
        </div>
        <div class="today-pill align-self-start align-self-md-auto">
            <i class="bi bi-calendar3"></i>
            {{ $tanggalHariIni }}
        </div>
    </div>

    <div class="row row-cols-2 row-cols-lg-4 g-2 g-lg-3 mb-4">
        <div class="col">
            <div class="stat-card">
                <span class="stat-icon stat-icon-brand">
                    <i class="bi bi-journal-text"></i>
                </span>
                <div>
                    <div class="stat-value">{{ $barisTugas->count() }}</div>
                    <div class="stat-label">Total Tugas</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card">
                <span class="stat-icon stat-icon-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </span>
                <div>
                    <div class="stat-value">{{ $ringkasan['terlambat'] }}</div>
                    <div class="stat-label">Terlambat</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card">
                <span class="stat-icon stat-icon-warning">
                    <i class="bi bi-sun"></i>
                </span>
                <div>
                    <div class="stat-value">{{ $ringkasan['hari_ini'] }}</div>
                    <div class="stat-label">Hari Ini</div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card">
                <span class="stat-icon stat-icon-info">
                    <i class="bi bi-hourglass-split"></i>
                </span>
                <div>
                    <div class="stat-value">{{ $ringkasan['mendesak'] }}</div>
                    <div class="stat-label">Mendesak</div>
                </div>
            </div>
        </div>
    </div>

    @if (session('sukses'))
        <div class="alert alert-success alert-app alert-dismissible fade show" role="alert">
            <span class="alert-icon text-success"><i class="bi bi-check-circle-fill"></i></span>
            <div class="flex-grow-1">
                <strong>Tersimpan.</strong>
                <div>{{ session('sukses') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($ringkasan['terlambat'] + $ringkasan['hari_ini'] + $ringkasan['mendesak'] > 0)
        <div class="alert alert-app {{ $ringkasan['terlambat'] > 0 ? 'alert-danger' : 'alert-warning' }}" role="alert">
            <span class="alert-icon">
                <i class="bi {{ $ringkasan['terlambat'] > 0 ? 'bi-bell-fill' : 'bi-bell' }}"></i>
            </span>
            <div class="flex-grow-1">
                <strong>
                    Perhatian! Ada {{ $ringkasan['terlambat'] + $ringkasan['hari_ini'] + $ringkasan['mendesak'] }}
                    tugas yang perlu segera dikerjakan.
                </strong>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @if ($ringkasan['terlambat'] > 0)
                        <span class="badge-status badge-status-danger"><span class="dot"></span>{{ $ringkasan['terlambat'] }} Terlambat</span>
                    @endif
                    @if ($ringkasan['hari_ini'] > 0)
                        <span class="badge-status badge-status-warning"><span class="dot"></span>{{ $ringkasan['hari_ini'] }} Hari ini</span>
                    @endif
                    @if ($ringkasan['mendesak'] > 0)
                        <span class="badge-status badge-status-info"><span class="dot"></span>{{ $ringkasan['mendesak'] }} Mendesak (1-3 hari)</span>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7 col-xl-8 order-2 order-lg-1">
            <div class="app-card h-100">
                <div class="app-card-header">
                    <h2><i class="bi bi-list-check me-2 text-primary"></i>Semua Tugas</h2>
                    <span class="count-chip">{{ $barisTugas->count() }} tugas</span>
                </div>

                @if ($barisTugas->isEmpty())
                    <div class="empty-state">
                        <span class="empty-icon"><i class="bi bi-inbox"></i></span>
                        <h3 class="h6 fw-bold mb-1">Belum ada tugas</h3>
                        <p class="mb-0 small">Tambahkan tugas pertamamu lewat formulir di samping.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table task-table align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Mata Kuliah</th>
                                    <th scope="col">Judul</th>
                                    <th scope="col">Deadline</th>
                                    <th scope="col" class="text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barisTugas as $baris)
                                    <tr class="status-row status-{{ $baris['status']['badge'] }}">
                                        <td data-label="Mata Kuliah">
                                            <span class="course-chip">{{ $baris['tugas']->mata_kuliah }}</span>
                                        </td>
                                        <td data-label="Judul">
                                            <span @class(['task-title', 'done' => $baris['tugas']->selesai])>
                                                {{ $baris['tugas']->judul }}
                                            </span>
                                        </td>
                                        <td data-label="Deadline">
                                            <span @class(['deadline-text', 'is-danger' => $baris['status']['status'] === \App\Support\StatusDeadline::TERLAMBAT])>
                                                <i class="bi bi-calendar-event me-1"></i>{{ $baris['tugas']->deadline->locale('id')->translatedFormat('d M Y') }}
                                            </span>
                                        </td>
                                        <td data-label="Status" class="text-end">
                                            <span class="badge-status badge-status-{{ $baris['status']['badge'] }}">
                                                <span class="dot"></span>{{ $baris['status']['status'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5 col-xl-4 order-1 order-lg-2">
            <div class="app-card">
                <div class="app-card-header">
                    <h2><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Tugas</h2>
                </div>
                <div class="app-card-body">
                    <form action="{{ route('tugas.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="mata_kuliah" class="form-label">Mata Kuliah</label>
                            <input
                                type="text"
                                class="form-control @error('mata_kuliah') is-invalid @enderror"
                                id="mata_kuliah"
                                name="mata_kuliah"
                                value="{{ old('mata_kuliah') }}"
                                placeholder="Contoh: Basis Data"
                                maxlength="100"
                                required
                            >
                            @error('mata_kuliah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Tugas</label>
                            <input
                                type="text"
                                class="form-control @error('judul') is-invalid @enderror"
                                id="judul"
                                name="judul"
                                value="{{ old('judul') }}"
                                placeholder="Contoh: ERD sistem perpustakaan"
                                maxlength="150"
                                required
                            >
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deadline" class="form-label">Deadline</label>
                            <input
                                type="date"
                                class="form-control @error('deadline') is-invalid @enderror"
                                id="deadline"
                                name="deadline"
                                value="{{ old('deadline') }}"
                                required
                            >
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-brand w-100">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Tugas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
