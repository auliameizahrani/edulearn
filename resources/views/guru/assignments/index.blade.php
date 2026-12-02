<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tugas - EduLearn</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f5f7fc;
            color: #111827;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 195px;
            height: 100vh;
            background: #00102e;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .logo {
            height: 65px;
            display: flex;
            align-items: center;
            padding-left: 20px;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .logo svg {
            width: 36px;
            height: 30px;
        }

        .logo span {
            font-size: 19px;
            font-weight: bold;
        }

        .menu {
            padding: 24px 10px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu a {
            height: 44px;
            padding: 0 16px;
            display: flex;
            align-items: center;
            font-size: 14px;
            color: #b3c2e2;
            border-radius: 8px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #1264f5;
            color: white;
        }

        .logout {
            padding: 20px;
        }

        .logout button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 0;
            background: transparent;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 195px;
            min-height: 100vh;
            padding: 24px 30px 30px 30px;
            background: linear-gradient(
                180deg,
                #6ca0ff 0%,
                #b0cbff 35%,
                #f5f7fc 100%
            );
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #111;
            margin: 0;
        }

        .btn-upload {
            height: 36px;
            padding: 0 16px;
            border: none;
            border-radius: 6px;
            background: #1264f5;
            color: white;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: .2s;
        }

        .btn-upload:hover {
            background: #0753d8;
            color: white;
        }

        /* FILTER TABS */
        .filter-tabs {
            display: flex;
            gap: 14px;
            margin-bottom: 24px;
        }

        .filter-btn {
            width: 86px;
            height: 36px;
            border: none;
            border-radius: 18px;
            background: #dbeafe;
            color: #1e3a8a;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: .2s;
        }

        .filter-btn:hover {
            background: #bfdbfe;
        }

        .filter-btn.active {
            background: white;
            color: #1264f5;
            border: 1px solid #1264f5;
            box-shadow: 3px 4px 0px #1264f5;
        }

        /* TASK LIST PANEL */
        .task-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 8px 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .task-item {
            min-height: 76px;
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
            gap: 16px;
        }

        .task-item:last-child {
            border-bottom: none;
        }

        .task-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .task-icon.document {
            background: #dcfce7;
            color: #16a34a;
        }

        .task-icon.video {
            background: #e0f2fe;
            color: #0284c7;
        }

        .task-icon svg {
            width: 24px;
            height: 24px;
        }

        .task-info {
            flex: 1;
            min-width: 0;
        }

        .task-name {
            font-size: 14px;
            font-weight: 600;
            color: #111;
            margin: 0 0 3px;
            overflow-wrap: anywhere;
        }

        .task-detail {
            font-size: 12px;
            color: #666;
            margin: 0;
        }

        .task-status {
            padding: 5px 12px;
            border-radius: 20px;
            background: #dcfce7;
            color: #16a34a;
            font-size: 12px;
            font-weight: 600;
            margin: 0 10px;
        }

        .task-status.finished {
            background: #f1f5f9;
            color: #64748b;
        }

        .task-status.draft {
            background: #fef3c7;
            color: #d97706;
        }

        .task-menu {
            position: relative;
        }

        .task-menu summary {
            list-style: none;
            cursor: pointer;
            color: #94a3b8;
            font-size: 20px;
            line-height: 1;
            padding: 4px 8px;
        }

        .task-menu summary::-webkit-details-marker {
            display: none;
        }

        .dropdown-content {
            position: absolute;
            right: 0;
            top: 30px;
            width: 135px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            z-index: 20;
            padding: 6px;
        }

        .dropdown-content a,
        .dropdown-content button {
            display: block;
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            color: #334155;
            text-decoration: none;
            font-size: 12px;
            padding: 8px;
            border-radius: 4px;
        }

        .dropdown-content a:hover,
        .dropdown-content button:hover {
            background: #f8fafc;
        }

        .dropdown-content button.delete {
            color: #ef4444;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: #888;
            font-size: 13px;
        }

        .success-message {
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 65px;
            }
            .logo span, .menu a span, .logout span {
                display: none;
            }
            .main {
                margin-left: 65px;
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">
        <svg viewBox="0 0 100 75" fill="none">
            <path d="M2 22L50 4L98 22L50 40L2 22Z" fill="white"/>
            <path d="M20 30V47Q50 68 80 47V30L50 42L20 30Z" fill="white"/>
            <path d="M91 24V52" stroke="white" stroke-width="3"/>
            <circle cx="91" cy="56" r="3" fill="white"/>
        </svg>
        <span>EduLearn</span>
    </div>

    <nav class="menu">
        <a href="{{ url('/guru/dashboard') }}">Dashboard</a>
        <a href="{{ route('guru.classes.index') }}">Kelas</a>
        <a href="{{ route('guru.materials.index') }}">Materi</a>
        <a href="{{ route('guru.assignments.index') }}" class="active">Tugas</a>
        <a href="{{ url('/guru/grades') }}">Penilaian</a>
        <a href="{{ url('/guru/users') }}">Pengguna</a>
        <a href="{{ url('/guru/settings') }}">Pengaturan</a>
    </nav>

<x-logout-button />
</aside>

<main class="main">

    <div class="top-header">
        <h1 class="page-title">Manajemen Tugas</h1>

        <a href="{{ route('guru.assignments.create') }}" class="btn-upload">
            <span style="font-size:16px; font-weight:bold;">＋</span>
            Upload Tugas
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="filter-tabs">
        <button type="button" class="filter-btn active" data-filter="semua">
            Semua
        </button>

        <button type="button" class="filter-btn" data-filter="aktif">
            Aktif
        </button>

        <button type="button" class="filter-btn" data-filter="selesai">
            Selesai
        </button>
    </div>

    <div class="task-card">

        @forelse($assignments as $assignment)

            @php
                $isPublished = $assignment->status === 'published';

                $isFinished = $isPublished
                    && $assignment->deadline
                    && \Carbon\Carbon::parse($assignment->deadline)->isPast();

                $filterStatus = !$isPublished
                    ? 'draf'
                    : ($isFinished ? 'selesai' : 'aktif');

                $statusLabel = !$isPublished
                    ? 'Draf'
                    : ($isFinished ? 'Selesai' : 'Aktif');

                $className = $assignment->classSubject->classroom->name ?? 'Kelas';
                $subjectName = $assignment->classSubject->subject->name ?? 'Mata Pelajaran';
            @endphp

            <div class="task-item" data-status="{{ $filterStatus }}">

                <div class="task-icon document">
                    <x-lucide-file-text style="width: 22px; height: 22px;" />
                </div>

                <div class="task-info">
                    <p class="task-name">
                        {{ $subjectName }}: {{ $assignment->title }}
                    </p>

                    <p class="task-detail">
                        {{ $className }}

                        @if($assignment->deadline)
                            / Deadline {{ \Carbon\Carbon::parse($assignment->deadline)->format('d M Y') }}
                        @else
                            / Tanpa deadline
                        @endif
                    </p>
                </div>

                <span class="task-status
                    {{ $filterStatus === 'selesai' ? 'finished' : '' }}
                    {{ $filterStatus === 'draf' ? 'draft' : '' }}">
                    {{ $statusLabel }}
                </span>

                <details class="task-menu">
                    <summary>⋮</summary>

                    <div class="dropdown-content">
                        <a href="{{ route('guru.assignments.edit', $assignment->id) }}">
                            Edit Tugas
                        </a>

                        <form action="{{ route('guru.assignments.destroy', $assignment->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete">
                                Hapus Tugas
                            </button>
                        </form>
                    </div>
                </details>

            </div>

        @empty

            <div class="empty-state">
                Belum ada tugas pembelajaran.
            </div>

        @endforelse

        <div class="empty-state" id="filterEmpty" style="display:none;">
            Tidak ada tugas pada kategori ini.
        </div>

    </div>

</main>

<script>
    const filterButtons = document.querySelectorAll('.filter-btn');
    const taskItems = document.querySelectorAll('.task-item');
    const filterEmpty = document.getElementById('filterEmpty');

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            filterButtons.forEach(item => item.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            let visibleCount = 0;

            taskItems.forEach(task => {
                const status = task.dataset.status;

                const show =
                    filter === 'semua' ||
                    (filter === 'aktif' && status === 'aktif') ||
                    (filter === 'selesai' && status === 'selesai');

                task.style.display = show ? 'flex' : 'none';

                if (show) visibleCount++;
            });

            filterEmpty.style.display = visibleCount === 0 ? 'block' : 'none';
        });
    });
</script>

</body>
</html>
