@extends('layouts.app')

@section('title', 'Daftar Tugas - Ingat Tugas')

@section('content')
    <div class="system-strip mb-4" role="status" aria-label="Informasi sistem">
        <span class="system-strip-brand">
            <i class="bi bi-activity"></i> Sistem Informasi Tugas
        </span>
        <span class="system-strip-item">
            <span class="system-dot" aria-hidden="true"></span> Aktif
        </span>
        <span class="system-strip-item">
            <i class="bi bi-clock-history"></i>
            <span id="jamSistem">{{ now()->locale('id')->translatedFormat('H:i:s') }}</span> WITA
        </span>
        <span class="system-strip-item">
            <i class="bi bi-database-check"></i> {{ $totalTugas }} tugas tersimpan
        </span>
        <span class="system-strip-item is-optional">
            <i class="bi bi-globe2"></i> Asia/Makassar
        </span>
        <span class="system-strip-item ms-auto">
            <i class="bi bi-calendar-check"></i> {{ $tanggalHariIni }}
        </span>
    </div>

    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
        <div>
            <span class="eyebrow"><i class="bi bi-mortarboard"></i> Dashboard Tugas</span>
            <h1 class="page-title mt-1 mb-1">Daftar Tugas</h1>
            <p class="text-body-secondary mb-0">
                Tugas yang belum selesai, diurutkan dari deadline terdekat lalu kesulitan tertinggi.
            </p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('tugas.contoh') }}" method="POST" class="m-0"
                  onsubmit="return confirm('Muat ulang data contoh? Semua tugas yang ada akan diganti dengan data contoh.');">
                @csrf
                <button type="submit" class="btn btn-outline-brand btn-sm">
                    <i class="bi bi-arrow-repeat me-1"></i> Muat data contoh
                </button>
            </form>
            <div class="today-pill">
                <i class="bi bi-calendar3"></i>
                {{ $tanggalHariIni }}
            </div>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-lg-4 g-2 g-lg-3 mb-4">
        <div class="col">
            <div class="stat-card">
                <span class="stat-icon stat-icon-brand">
                    <i class="bi bi-journal-text"></i>
                </span>
                <div>
                    <div class="stat-value">{{ $totalTugas }}</div>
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
        <div class="col-12">
            <div class="app-card mb-4">
                <div class="app-card-header">
                    <h2><i class="bi bi-list-check me-2 text-primary"></i>Belum Selesai</h2>
                    <div class="d-flex align-items-center gap-2 gap-sm-3">
                        <span class="priority-legend">
                            <i class="bi bi-sort-down me-1"></i>deadline terdekat &middot; kesulitan tertinggi
                        </span>
                        <span class="count-chip">{{ $barisTugas->count() }} tugas</span>
                    </div>
                </div>

                @if ($barisTugas->isEmpty())
                    <div class="empty-state">
                        <span class="empty-icon"><i class="bi bi-inbox"></i></span>
                        <h3 class="h6 fw-bold mb-1">Belum ada tugas aktif</h3>
                        <p class="mb-0 small">Klik tombol di bawah untuk mencatat tugas pertamamu.</p>
                        <button type="button" class="btn btn-brand mt-3" data-bs-toggle="modal" data-bs-target="#modalTambahTugas">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Tugas
                        </button>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table task-table align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Mata Kuliah</th>
                                    <th scope="col">Judul</th>
                                    <th scope="col">Deadline</th>
                                    <th scope="col">Kesulitan</th>
                                    <th scope="col">Status</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barisTugas as $baris)
                                    <tr class="status-row status-{{ $baris['status']['badge'] }}">
                                        <td data-label="Mata Kuliah">
                                            <span class="course-chip">{{ $baris['tugas']->mata_kuliah }}</span>
                                        </td>
                                        <td data-label="Judul">
                                            <span class="task-title">{{ $baris['tugas']->judul }}</span>
                                        </td>
                                        <td data-label="Deadline">
                                            <span @class(['deadline-text', 'is-danger' => $baris['status']['status'] === \App\Support\StatusDeadline::TERLAMBAT])>
                                                <i class="bi bi-calendar-event me-1"></i>{{ $baris['tugas']->deadline->locale('id')->translatedFormat('d M Y') }}
                                            </span>
                                        </td>
                                        <td data-label="Kesulitan">
                                            <span class="badge-difficulty badge-difficulty-{{ $baris['tugas']->kesulitan }}">
                                                {{ $baris['tugas']->kesulitan }} &middot; {{ $baris['tugas']->labelKesulitan() }}
                                            </span>
                                        </td>
                                        <td data-label="Status">
                                            <span class="badge-status badge-status-{{ $baris['status']['badge'] }}">
                                                <span class="dot"></span>{{ $baris['status']['status'] }}
                                            </span>
                                        </td>
                                        <td data-label="Aksi" class="text-end">
                                            @include('tugas.partials.aksi', ['tugas' => $baris['tugas']])
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            @if ($barisSelesai->isNotEmpty())
                <div class="app-card">
                    <div class="app-card-header">
                        <h2><i class="bi bi-check2-circle me-2 text-success"></i>Selesai</h2>
                        <span class="count-chip">{{ $barisSelesai->count() }} tugas</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table task-table align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Mata Kuliah</th>
                                    <th scope="col">Judul</th>
                                    <th scope="col">Deadline</th>
                                    <th scope="col">Kesulitan</th>
                                    <th scope="col">Status</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barisSelesai as $baris)
                                    <tr class="status-row status-{{ $baris['status']['badge'] }}">
                                        <td data-label="Mata Kuliah">
                                            <span class="course-chip">{{ $baris['tugas']->mata_kuliah }}</span>
                                        </td>
                                        <td data-label="Judul">
                                            <span class="task-title done">{{ $baris['tugas']->judul }}</span>
                                        </td>
                                        <td data-label="Deadline">
                                            <span class="deadline-text">
                                                <i class="bi bi-calendar-event me-1"></i>{{ $baris['tugas']->deadline->locale('id')->translatedFormat('d M Y') }}
                                            </span>
                                        </td>
                                        <td data-label="Kesulitan">
                                            <span class="badge-difficulty badge-difficulty-{{ $baris['tugas']->kesulitan }}">
                                                {{ $baris['tugas']->kesulitan }} &middot; {{ $baris['tugas']->labelKesulitan() }}
                                            </span>
                                        </td>
                                        <td data-label="Status">
                                            <span class="badge-status badge-status-{{ $baris['status']['badge'] }}">
                                                <span class="dot"></span>{{ $baris['status']['status'] }}
                                            </span>
                                        </td>
                                        <td data-label="Aksi" class="text-end">
                                            @include('tugas.partials.aksi', ['tugas' => $baris['tugas']])
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

    </div>

    <div class="modal fade" id="modalTambahTugas" tabindex="-1" aria-labelledby="modalTambahTugasLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('tugas.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="modal-header">
                        <div>
                            <h2 class="modal-title h5" id="modalTambahTugasLabel">
                                <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Tugas
                            </h2>
                            <p class="text-body-secondary small mb-0">Isi detail tugas, lalu simpan.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-7">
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

                            <div class="col-md-5">
                                <label for="kesulitan" class="form-label">Kesulitan</label>
                                <select
                                    class="form-select @error('kesulitan') is-invalid @enderror"
                                    id="kesulitan"
                                    name="kesulitan"
                                    required
                                >
                                    @foreach ([1 => '1 - Mudah', 2 => '2 - Sedang', 3 => '3 - Sulit'] as $nilai => $label)
                                        <option value="{{ $nilai }}" @selected((int) old('kesulitan', 2) === $nilai)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kesulitan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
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

                            <div class="col-md-5">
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
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-brand" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-brand">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Tugas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <button
        type="button"
        class="fab-tambah"
        data-bs-toggle="modal"
        data-bs-target="#modalTambahTugas"
        aria-label="Tambah tugas"
        title="Tambah tugas"
    >
        <i class="bi bi-plus-lg"></i><span>Tambah Tugas</span>
    </button>

    <script>
        (function () {
            var jam = document.getElementById('jamSistem');

            if (!jam) {
                return;
            }

            var formatter;

            try {
                formatter = new Intl.DateTimeFormat('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                    timeZone: 'Asia/Makassar'
                });
            } catch (e) {
                formatter = new Intl.DateTimeFormat('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                });
            }

            function tick() {
                jam.textContent = formatter.format(new Date());
            }

            tick();
            setInterval(tick, 1000);
        })();
    </script>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var modalElement = document.getElementById('modalTambahTugas');

                if (!modalElement || typeof bootstrap === 'undefined') {
                    return;
                }

                bootstrap.Modal.getOrCreateInstance(modalElement).show();
                modalElement.addEventListener('shown.bs.modal', function () {
                    var input = modalElement.querySelector('input[name="mata_kuliah"]');

                    if (input) {
                        input.focus();
                    }
                }, { once: true });
            });
        </script>
    @endif
@endsection
