<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi Pembelajaran - EduLearn</title>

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

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #111;
        }

        .upload-btn {
            background: #1264f5;
            color: white;
            border: none;
            border-radius: 6px;
            height: 36px;
            padding: 0 16px;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: .2s;
        }

        .upload-btn:hover {
            background: #0753d8;
            color: white;
        }

        .filters {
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

        .material-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 8px 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .material-item {
            min-height: 76px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #f1f5f9;
            padding: 12px 0;
            gap: 16px;
        }

        .material-item:last-child {
            border-bottom: none;
        }

        .file-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .file-icon.pdf {
            background: #fee2e2;
            color: #ef4444;
        }

        .file-icon.video {
            background: #e0f2fe;
            color: #0284c7;
        }

        .file-icon.text {
            background: #dcfce7;
            color: #16a34a;
        }

        .file-info {
            flex: 1;
            min-width: 0;
        }

        .file-name {
            font-size: 14px;
            font-weight: 600;
            color: #111;
            margin-bottom: 3px;
        }

        .file-meta {
            font-size: 12px;
            color: #666;
        }

        .download-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1264f5;
            text-decoration: none;
            flex-shrink: 0;
            border-radius: 6px;
            transition: .2s;
        }

        .download-btn:hover {
            background: #f8fafc;
            color: #0753d8;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: #888;
            font-size: 13px;
        }

        .success-message {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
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
            <a href="{{ route('guru.materials.index') }}" class="active">Materi</a>
            <a href="{{ url('/guru/assignments') }}">Tugas</a>
            <a href="{{ url('/guru/grades') }}">Penilaian</a>
            <a href="{{ url('/guru/users') }}">Pengguna</a>
            <a href="{{ url('/guru/settings') }}">Pengaturan</a>
        </nav>

        <x-logout-button />
    </aside>

    <main class="main">

        <div class="page-header">
            <h1 class="page-title">Materi Pembelajaran</h1>

            <a href="{{ route('guru.materials.create') }}" class="upload-btn">
                <span style="font-size:16px; font-weight:bold;">＋</span>
                Upload Materi
            </a>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="filters">
            <button class="filter-btn active" data-filter="semua">Semua</button>
            <button class="filter-btn" data-filter="pdf">PDF</button>
            <button class="filter-btn" data-filter="video">Video</button>
            <button class="filter-btn" data-filter="text">Teks</button>
        </div>

        <div class="material-card">

            @forelse($materials as $material)

                @php
                    $type = $material->type;

                    if ($type === 'pdf') {
                        $fileSize = 'File PDF';

                        if ($material->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($material->file_path)) {
                            $bytes = \Illuminate\Support\Facades\Storage::disk('public')->size($material->file_path);

                            $fileSize = $bytes >= 1048576
                                ? number_format($bytes / 1048576, 1) . ' MB'
                                : number_format($bytes / 1024, 1) . ' KB';
                        }
                    } elseif ($type === 'video') {
                        $fileSize = 'Tautan video';
                    } else {
                        $bytes = strlen($material->content ?? '');

                        $fileSize = $bytes >= 1048576
                            ? number_format($bytes / 1048576, 1) . ' MB'
                            : number_format($bytes / 1024, 1) . ' KB';
                    }
                @endphp

                <div class="material-item" data-type="{{ $type }}">
                    @if($type === 'pdf')
                        <div class="file-icon pdf">
                            <x-lucide-file-text style="width: 22px; height: 22px;" />
                        </div>
                    @elseif($type === 'video')
                        <div class="file-icon video">
                            <x-lucide-video style="width: 22px; height: 22px;" />
                        </div>
                    @else
                        <div class="file-icon text">
                            <x-lucide-file-code style="width: 22px; height: 22px;" />
                        </div>
                    @endif

                    <div class="file-info">
                        <div class="file-name">
                            {{ $material->title }}
                        </div>

                        <div class="file-meta">
                            {{ $fileSize }} - Diunggah {{ $material->created_at->format('d M Y') }}
                        </div>
                    </div>

                    @if($type === 'pdf' && $material->file_path)
                        <a
                            href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($material->file_path) }}"
                            class="download-btn"
                            download
                            title="Download PDF"
                        >
                            <x-lucide-download style="width: 20px; height: 20px;" />
                        </a>

                    @elseif($type === 'video' && $material->description)
                        <a
                            href="{{ $material->description }}"
                            class="download-btn"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Buka video"
                        >
                            <x-lucide-external-link style="width: 20px; height: 20px;" />
                        </a>

                    @elseif($type === 'text')
                        <a
                            href="data:text/plain;charset=utf-8,{{ rawurlencode($material->content ?? '') }}"
                            class="download-btn"
                            download="{{ \Illuminate\Support\Str::slug($material->title) }}.txt"
                            title="Download teks"
                        >
                            <x-lucide-download style="width: 20px; height: 20px;" />
                        </a>
                    @endif

                </div>

            @empty
                <div class="empty-state">
                    Belum ada materi pembelajaran.
                </div>
            @endforelse

        </div>

    </main>

    <script>
        const filterButtons = document.querySelectorAll('.filter-btn');
        const materialItems = document.querySelectorAll('.material-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', function () {
                filterButtons.forEach(item => item.classList.remove('active'));
                this.classList.add('active');

                const filter = this.dataset.filter;

                materialItems.forEach(item => {
                    if (filter === 'semua' || item.dataset.type === filter) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>

</body>
</html>