<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ingat Tugas')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script>
        (function () {
            var stored = null;
            try {
                stored = localStorage.getItem('ingat-tugas-theme');
            } catch (e) {}

            var theme = stored === 'dark' || stored === 'light'
                ? stored
                : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-500: #5b4df0;
            --brand-600: #4b3ee0;
            --brand-700: #3c31c4;
            --brand-tint: #f1f0ff;
            --brand-soft: #b3a8ff;
            --ink-900: #1b1c2e;
            --ink-600: #5d6077;
            --ink-400: #8b8fa8;
            --surface: #ffffff;
            --surface-soft: #fafaff;
            --surface-page: #f4f5fb;
            --border: #e9eaf5;
            --border-soft: #f1f2f9;
            --danger-text: #c0264a;
            --radius-lg: 18px;
            --radius-md: 12px;
            --shadow-soft: 0 1px 2px rgba(27, 28, 46, .04), 0 12px 32px -12px rgba(27, 28, 46, .14);
            --shadow-hover: 0 2px 4px rgba(27, 28, 46, .05), 0 18px 40px -14px rgba(27, 28, 46, .22);
            --row-accent-muted: #c3c6d8;
        }

        [data-bs-theme='dark'] {
            --brand-500: #8b7dff;
            --brand-600: #7462ff;
            --brand-700: #b3a8ff;
            --brand-tint: #221f4a;
            --brand-soft: #b3a8ff;
            --ink-900: #eef0fa;
            --ink-600: #b6bbd4;
            --ink-400: #8b90ad;
            --surface: #171a2e;
            --surface-soft: #1c2038;
            --surface-page: #0e1020;
            --border: #272b46;
            --border-soft: #232741;
            --danger-text: #ff8fa8;
            --shadow-soft: 0 1px 2px rgba(0, 0, 0, .35), 0 12px 32px -12px rgba(0, 0, 0, .65);
            --shadow-hover: 0 2px 4px rgba(0, 0, 0, .4), 0 18px 40px -14px rgba(0, 0, 0, .8);
            --row-accent-muted: #3a3f60;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: var(--surface-page);
            color: var(--ink-900);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-bottom: 5rem;
            transition: background-color .2s ease, color .2s ease;
        }

        .navbar-app {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: linear-gradient(120deg, #3c31c4 0%, #5b4df0 45%, #7f6bff 100%);
            box-shadow: 0 10px 30px -18px rgba(60, 49, 196, .9);
        }

        .system-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .4rem 1rem;
            padding: .6rem 1rem;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: linear-gradient(90deg, var(--surface), var(--surface-soft));
            box-shadow: var(--shadow-soft);
            font-size: .74rem;
            color: var(--ink-600);
        }

        .system-strip-brand {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-weight: 700;
            color: var(--ink-900);
            white-space: nowrap;
        }

        .system-strip-brand i {
            color: var(--brand-500);
        }

        .system-strip-item {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            white-space: nowrap;
        }

        .system-strip-item i {
            color: var(--ink-400);
        }

        .system-dot {
            width: .5rem;
            height: .5rem;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, .18);
        }

        .system-strip .ms-auto {
            margin-left: auto;
        }

        .fab-tambah {
            position: fixed;
            right: 1.5rem;
            bottom: 1.5rem;
            z-index: 1040;
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            padding: .85rem 1.2rem;
            border: 0;
            border-radius: 999px;
            background: linear-gradient(120deg, var(--brand-600), var(--brand-500));
            color: #fff;
            font-size: .9rem;
            font-weight: 700;
            box-shadow: 0 14px 30px -10px rgba(60, 49, 196, .65);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .fab-tambah:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 18px 36px -10px rgba(60, 49, 196, .75);
        }

        .fab-tambah:focus-visible {
            outline: 3px solid var(--brand-soft);
            outline-offset: 2px;
        }

        @media (max-width: 575.98px) {
            .system-strip {
                gap: .35rem .8rem;
                padding: .55rem .8rem;
                border-radius: var(--radius-md);
                font-size: .7rem;
            }

            .system-strip .ms-auto {
                margin-left: 0;
            }

            .system-strip-item.is-optional {
                display: none;
            }

            .fab-tambah {
                right: 1rem;
                bottom: 1rem;
                width: 3.25rem;
                height: 3.25rem;
                justify-content: center;
                padding: 0;
            }

            .fab-tambah span {
                display: none;
            }
        }

        @media print {
            .fab-tambah {
                display: none;
            }
        }

        .navbar-app .navbar-brand {
            font-weight: 800;
            letter-spacing: -.02em;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .brand-mark {
            display: inline-grid;
            place-items: center;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: .75rem;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .28);
            font-size: 1.15rem;
        }

        .navbar-app .navbar-text {
            color: rgba(255, 255, 255, .78);
            font-size: .8rem;
            letter-spacing: .01em;
        }

        .btn-theme {
            display: grid;
            place-items: center;
            width: 2.35rem;
            height: 2.35rem;
            border-radius: .7rem;
            border: 1px solid rgba(255, 255, 255, .3);
            background: rgba(255, 255, 255, .14);
            color: #fff;
            font-size: 1rem;
            line-height: 1;
            transition: background-color .15s ease, transform .15s ease;
        }

        .btn-theme:hover,
        .btn-theme:focus-visible {
            background: rgba(255, 255, 255, .26);
            color: #fff;
            transform: translateY(-1px);
        }

        main {
            flex: 1;
        }

        .page-title {
            font-weight: 800;
            letter-spacing: -.03em;
            font-size: clamp(1.6rem, 1.2rem + 1.4vw, 2.15rem);
            line-height: 1.15;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--brand-700);
        }

        .today-pill {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .55rem .9rem;
            border-radius: 999px;
            background: var(--surface);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-soft);
            font-size: .85rem;
            font-weight: 600;
            color: var(--ink-600);
            white-space: nowrap;
        }

        .today-pill i {
            color: var(--brand-500);
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: .9rem 1rem;
            height: 100%;
            display: flex;
            align-items: center;
            gap: .8rem;
            box-shadow: 0 1px 2px rgba(27, 28, 46, .04);
        }

        .stat-icon {
            display: grid;
            place-items: center;
            width: 2.4rem;
            height: 2.4rem;
            border-radius: .7rem;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .stat-icon-brand { background: #f1f0ff; color: #5b4df0; }
        .stat-icon-danger { background: #fdecef; color: #c0264a; }
        .stat-icon-warning { background: #fff5e2; color: #a86000; }
        .stat-icon-info { background: #e7f4ff; color: #0369a1; }

        [data-bs-theme='dark'] .stat-icon-brand { background: rgba(124, 107, 255, .16); color: #b3a8ff; }
        [data-bs-theme='dark'] .stat-icon-danger { background: rgba(239, 71, 111, .16); color: #ff8fa8; }
        [data-bs-theme='dark'] .stat-icon-warning { background: rgba(244, 165, 36, .16); color: #f7bf5f; }
        [data-bs-theme='dark'] .stat-icon-info { background: rgba(46, 166, 236, .16); color: #6cc7f5; }

        .stat-value {
            font-size: 1.25rem;
            font-weight: 800;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
            color: var(--ink-900);
        }

        .stat-label {
            font-size: .72rem;
            font-weight: 600;
            color: var(--ink-400);
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .app-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
        }

        .app-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            background: linear-gradient(180deg, var(--surface-soft) 0%, var(--surface) 100%);
        }

        .app-card-header h2 {
            font-size: .95rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -.01em;
            color: var(--ink-900);
        }

        .app-card-body {
            padding: 1.25rem;
        }

        .modal-content {
            background: var(--surface);
            color: var(--ink-900);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-hover);
        }

        .modal-header,
        .modal-footer {
            border-color: var(--border-soft);
            padding: 1rem 1.25rem;
        }

        .modal-body {
            padding: 1.25rem;
        }

        .modal-title {
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .modal-backdrop.show {
            opacity: .55;
        }

        .count-chip {
            display: inline-flex;
            align-items: center;
            padding: .3rem .65rem;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--surface-soft);
            color: var(--ink-600);
            font-size: .75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .alert-app {
            border: 0;
            border-radius: var(--radius-md);
            display: flex;
            gap: .9rem;
            align-items: flex-start;
            padding: 1rem 1.15rem;
            box-shadow: var(--shadow-soft);
        }

        .alert-app .alert-icon {
            display: grid;
            place-items: center;
            width: 2.2rem;
            height: 2.2rem;
            border-radius: .65rem;
            background: rgba(255, 255, 255, .6);
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        [data-bs-theme='dark'] .alert-app .alert-icon {
            background: rgba(255, 255, 255, .12);
        }

        .alert-app strong {
            font-weight: 700;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .4rem .7rem;
            border-radius: 999px;
            font-size: .74rem;
            font-weight: 700;
            letter-spacing: .01em;
            white-space: nowrap;
        }

        .badge-status .dot {
            width: .42rem;
            height: .42rem;
            border-radius: 50%;
            background: currentColor;
        }

        .badge-status-danger { background: #fdecef; color: #c0264a; }
        .badge-status-warning { background: #fff5e2; color: #a86000; }
        .badge-status-info { background: #e7f4ff; color: #0369a1; }
        .badge-status-secondary { background: #eef0f7; color: #5d6077; }
        .badge-status-success { background: #e6f8f0; color: #0b7a52; }

        .badge-difficulty {
            display: inline-flex;
            align-items: center;
            padding: .3rem .6rem;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-difficulty-1 { background: #e6f8f0; color: #0b7a52; }
        .badge-difficulty-2 { background: #fff5e2; color: #a86000; }
        .badge-difficulty-3 { background: #fdecef; color: #c0264a; }

        [data-bs-theme='dark'] .badge-difficulty-1 { background: rgba(18, 184, 134, .16); color: #5fdbb2; }
        [data-bs-theme='dark'] .badge-difficulty-2 { background: rgba(244, 165, 36, .16); color: #f7bf5f; }
        [data-bs-theme='dark'] .badge-difficulty-3 { background: rgba(239, 71, 111, .16); color: #ff8fa8; }

        [data-bs-theme='dark'] .badge-status-danger { background: rgba(239, 71, 111, .16); color: #ff8fa8; }
        [data-bs-theme='dark'] .badge-status-warning { background: rgba(244, 165, 36, .16); color: #f7bf5f; }
        [data-bs-theme='dark'] .badge-status-info { background: rgba(46, 166, 236, .16); color: #6cc7f5; }
        [data-bs-theme='dark'] .badge-status-secondary { background: rgba(139, 144, 173, .18); color: #b6bbd4; }
        [data-bs-theme='dark'] .badge-status-success { background: rgba(18, 184, 134, .16); color: #5fdbb2; }

        .task-table {
            margin: 0;
            --bs-table-bg: transparent;
            --bs-table-color: var(--ink-900);
            --bs-table-hover-bg: transparent;
        }

        .task-table thead th {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: var(--ink-400);
            background: var(--surface-soft);
            border-bottom: 1px solid var(--border-soft);
            padding: .8rem 1.25rem;
            white-space: nowrap;
        }

        .task-table tbody td {
            padding: .95rem 1.25rem;
            border-bottom: 1px solid var(--border-soft);
            vertical-align: middle;
            color: var(--ink-900);
        }

        .task-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .task-table tbody tr {
            transition: background-color .15s ease;
        }

        .task-table tbody tr:hover {
            background-color: var(--surface-soft);
        }

        .task-table tbody td[data-label='Aksi'] {
            white-space: nowrap;
        }

        .task-actions {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: .35rem;
        }

        .priority-legend {
            font-size: .7rem;
            font-weight: 600;
            color: var(--ink-400);
            letter-spacing: .02em;
            white-space: nowrap;
        }

        .status-row td:first-child {
            box-shadow: inset 4px 0 0 var(--row-accent, transparent);
        }

        .status-row.status-danger { --row-accent: #ef476f; }
        .status-row.status-warning { --row-accent: #f4a524; }
        .status-row.status-info { --row-accent: #2ea6ec; }
        .status-row.status-success { --row-accent: #12b886; }
        .status-row.status-secondary { --row-accent: var(--row-accent-muted); }

        .course-chip {
            display: inline-block;
            padding: .25rem .6rem;
            border-radius: .5rem;
            background: var(--brand-tint);
            color: var(--brand-700);
            font-size: .78rem;
            font-weight: 600;
        }

        .task-title {
            font-weight: 600;
            color: var(--ink-900);
            line-height: 1.35;
        }

        .task-title.done {
            text-decoration: line-through;
            text-decoration-color: var(--ink-400);
            color: var(--ink-400);
            font-weight: 500;
        }

        .deadline-text {
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .deadline-text.is-danger {
            color: var(--danger-text);
        }

        .form-label {
            font-size: .78rem;
            font-weight: 700;
            color: var(--ink-600);
            letter-spacing: .01em;
        }

        .form-control {
            border-radius: .7rem;
            border-color: var(--border);
            background-color: var(--surface);
            color: var(--ink-900);
            padding: .65rem .85rem;
            font-size: .92rem;
        }

        .form-control::placeholder {
            color: var(--ink-400);
        }

        .form-select {
            border-radius: .7rem;
            border-color: var(--border);
            background-color: var(--surface);
            color: var(--ink-900);
            padding: .65rem .85rem;
            font-size: .92rem;
        }

        [data-bs-theme='dark'] .form-select {
            background-color: #121528;
            border-color: #2b3050;
            color: var(--ink-900);
        }

        .form-select:focus {
            border-color: var(--brand-500);
            box-shadow: 0 0 0 .22rem rgba(91, 77, 240, .14);
        }

        [data-bs-theme='dark'] .form-control {
            background-color: #121528;
            border-color: #2b3050;
            color: var(--ink-900);
        }

        .form-control:focus {
            border-color: var(--brand-500);
            background-color: var(--surface);
            color: var(--ink-900);
            box-shadow: 0 0 0 .22rem rgba(91, 77, 240, .14);
        }

        [data-bs-theme='dark'] .form-control:focus {
            background-color: #121528;
        }

        .btn-brand {
            background: linear-gradient(120deg, var(--brand-600), #7f6bff);
            border: 0;
            border-radius: .75rem;
            color: #fff;
            font-weight: 700;
            padding: .68rem 1.1rem;
            box-shadow: 0 10px 22px -12px rgba(91, 77, 240, .9);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .btn-brand:hover,
        .btn-brand:focus {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 14px 28px -12px rgba(91, 77, 240, .95);
        }

        .btn-outline-brand {
            border: 1px solid var(--brand-500);
            border-radius: .7rem;
            color: var(--brand-700);
            font-weight: 700;
            background: var(--surface);
        }

        .btn-outline-brand:hover,
        .btn-outline-brand:focus {
            background: var(--brand-tint);
            border-color: var(--brand-600);
            color: var(--brand-700);
        }

        .btn-aksi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .3rem .5rem;
            border-radius: .55rem;
            border: 1px solid transparent;
            font-size: .78rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .btn-aksi-success { background: #e6f8f0; color: #0b7a52; }
        .btn-aksi-warning { background: #fff5e2; color: #a86000; }
        .btn-aksi-secondary { background: var(--brand-tint); color: var(--brand-700); }
        .btn-aksi-danger { background: #fdecef; color: #c0264a; }

        .btn-aksi:hover,
        .btn-aksi:focus { border-color: currentColor; }

        [data-bs-theme='dark'] .btn-aksi-success { background: rgba(18, 184, 134, .16); color: #5fdbb2; }
        [data-bs-theme='dark'] .btn-aksi-warning { background: rgba(244, 165, 36, .16); color: #f7bf5f; }
        [data-bs-theme='dark'] .btn-aksi-secondary { background: var(--brand-tint); color: var(--brand-soft); }
        [data-bs-theme='dark'] .btn-aksi-danger { background: rgba(239, 71, 111, .16); color: #ff8fa8; }

        .empty-state {
            padding: 3rem 1.5rem;
            text-align: center;
            color: var(--ink-600);
        }

        .empty-state .empty-icon {
            display: inline-grid;
            place-items: center;
            width: 4rem;
            height: 4rem;
            border-radius: 1.25rem;
            background: var(--brand-tint);
            color: var(--brand-700);
            font-size: 1.7rem;
            margin-bottom: 1rem;
        }

        .footer-app {
            border-top: 1px solid var(--border);
            color: var(--ink-400);
            font-size: .78rem;
        }

        @media (max-width: 575.98px) {
            .task-table thead {
                display: none;
            }

            .task-table tbody tr {
                display: grid;
                grid-template-columns: minmax(0, 1fr) auto;
                grid-template-areas:
                    'course status'
                    'title title'
                    'deadline difficulty'
                    'actions actions';
                align-items: center;
                gap: .3rem .75rem;
                padding: .9rem 1rem;
                border-bottom: 1px solid var(--border-soft);
            }

            .task-table tbody td {
                padding: 0;
                border: 0;
            }

            .task-table tbody td[data-label='Mata Kuliah'] {
                grid-area: course;
            }

            .task-table tbody td[data-label='Judul'] {
                grid-area: title;
            }

            .task-table tbody td[data-label='Deadline'] {
                grid-area: deadline;
                font-size: .82rem;
            }

            .task-table tbody td[data-label='Kesulitan'] {
                grid-area: difficulty;
                justify-self: start;
            }

            .task-table tbody td[data-label='Status'] {
                grid-area: status;
                justify-self: end;
            }

            .task-table tbody td[data-label='Aksi'] {
                grid-area: actions;
                justify-self: start;
                padding-top: .45rem;
            }

            .task-actions {
                justify-content: flex-start;
            }

            .priority-legend {
                display: none;
            }

            .status-row td:first-child {
                box-shadow: none;
            }

            .status-row {
                box-shadow: inset 4px 0 0 var(--row-accent, transparent);
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-app" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('tugas.index') }}">
                <span class="brand-mark"><i class="bi bi-journal-check"></i></span>
                Ingat Tugas
            </a>
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <span class="navbar-text d-none d-sm-inline">Pengingat deadline kuliah</span>
                <button
                    type="button"
                    class="btn-theme"
                    id="themeToggle"
                    aria-label="Ganti mode gelap"
                    title="Ganti mode gelap"
                >
                    <i class="bi bi-moon-stars" id="themeIcon"></i>
                </button>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        @yield('content')
    </main>

    <footer class="footer-app mt-4">
        <div class="container py-3 d-flex flex-wrap justify-content-between gap-2">
            <span>Ingat Tugas &middot; Catat deadline, jangan sampai lupa.</span>
            <span><i class="bi bi-globe2 me-1"></i> Zona waktu Asia/Makassar</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var root = document.documentElement;
            var toggle = document.getElementById('themeToggle');
            var icon = document.getElementById('themeIcon');

            if (!toggle || !icon) {
                return;
            }

            function syncIcon() {
                var isDark = root.getAttribute('data-bs-theme') === 'dark';
                icon.className = isDark ? 'bi bi-sun' : 'bi bi-moon-stars';
                toggle.setAttribute('aria-label', isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
                toggle.setAttribute('title', isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
            }

            toggle.addEventListener('click', function () {
                var next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-bs-theme', next);

                try {
                    localStorage.setItem('ingat-tugas-theme', next);
                } catch (e) {}

                syncIcon();
            });

            syncIcon();
        })();
    </script>
</body>
</html>
