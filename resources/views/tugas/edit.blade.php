@extends('layouts.app')

@section('title', 'Edit Tugas - Ingat Tugas')

@section('content')
    <div class="mb-4">
        <a href="{{ route('tugas.index') }}" class="text-decoration-none small fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar tugas
        </a>
        <h1 class="page-title mt-2 mb-1">Edit Tugas</h1>
        <p class="text-body-secondary mb-0">Perbarui detail tugas lalu simpan perubahan.</p>
    </div>

    <div class="row">
        <div class="col-lg-8 col-xxl-7">
            <div class="app-card">
                <div class="app-card-header">
                    <h2><i class="bi bi-pencil-square me-2 text-primary"></i>Detail Tugas</h2>
                </div>
                <div class="app-card-body">
                    <form action="{{ route('tugas.update', $tugas) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="mata_kuliah" class="form-label">Mata Kuliah</label>
                            <input
                                type="text"
                                class="form-control @error('mata_kuliah') is-invalid @enderror"
                                id="mata_kuliah"
                                name="mata_kuliah"
                                value="{{ old('mata_kuliah', $tugas->mata_kuliah) }}"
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
                                value="{{ old('judul', $tugas->judul) }}"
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
                                value="{{ old('deadline', $tugas->deadline->toDateString()) }}"
                                required
                            >
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="kesulitan" class="form-label">Kesulitan</label>
                            <select
                                class="form-select @error('kesulitan') is-invalid @enderror"
                                id="kesulitan"
                                name="kesulitan"
                                required
                            >
                                @foreach ([1 => '1 - Mudah', 2 => '2 - Sedang', 3 => '3 - Sulit'] as $nilai => $label)
                                    <option value="{{ $nilai }}" @selected((int) old('kesulitan', $tugas->kesulitan) === $nilai)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kesulitan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-brand">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('tugas.index') }}" class="btn btn-outline-brand">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
