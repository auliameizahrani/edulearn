<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian - EduLearn</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
            z-index: 20;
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

        /* TOPBAR */
        .topbar {
            height: 65px;
            margin-left: 195px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 1px solid #e2e8f0;
        }

        .hamburger {
            border: none;
            background: transparent;
            padding: 0;
            font-size: 24px;
            line-height: 1;
            color: #333;
            cursor: pointer;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .notification {
            position: relative;
            font-size: 20px;
            color: #333;
            cursor: pointer;
        }

        .notification-dot {
            position: absolute;
            width: 7px;
            height: 7px;
            background: red;
            border-radius: 50%;
            top: 1px;
            right: 1px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #dce8f8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            overflow: hidden;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 600;
            margin: 0;
            color: #111;
        }

        .profile-role {
            font-size: 10px;
            color: #777;
            margin: 0;
        }

        .profile-arrow {
            color: #666;
            font-size: 11px;
            margin-left: 4px;
        }

        .main {
            margin-left: 195px;
            padding: 24px 30px 30px 30px;
            min-height: calc(100vh - 65px);
            background: linear-gradient(
                180deg,
                #6ca0ff 0%,
                #b0cbff 35%,
                #f5f7fc 100%
            );
        }

        .heading-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            line-height: 1.2;
            margin: 0 0 4px 0;
            color: #111;
        }

        .page-description {
            font-size: 13px;
            margin: 0;
            color: #222;
        }

        .btn-export {
            height: 36px;
            padding: 0 16px;
            border: none;
            border-radius: 6px;
            background: #1264f5;
            color: white;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: .2s;
            cursor: pointer;
        }

        .btn-export:hover {
            background: #0753d8;
        }

        .btn-export svg {
            width: 16px;
            height: 16px;
        }

        .filter-row {
            display: grid;
            grid-template-columns: 200px 200px minmax(220px, 1fr);
            gap: 16px;
            align-items: center;
            max-width: 900px;
            margin-bottom: 20px;
        }

        .filter-select {
            height: 48px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 14px;
            width: 100%;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }

        .filter-select label {
            display: block;
            font-size: 11px;
            color: #666;
            margin-bottom: 1px;
            font-weight: 500;
        }

        .filter-select select {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 14px;
            font-weight: 600;
            padding: 0;
            color: #111;
        }

        .search-box {
            height: 48px;
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            padding: 0 16px;
            gap: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }

        .search-box svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            color: #555;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            font-size: 13px;
            color: #333;
        }

        .search-box input::placeholder {
            color: #999;
        }

        .category-tabs {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }

        .category-btn {
            width: 110px;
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

        .category-btn:hover {
            background: #bfdbfe;
        }

        .category-btn.active {
            background: white;
            color: #1264f5;
            border: 1px solid #1264f5;
            box-shadow: 3px 4px 0px #1264f5;
        }

        .assessment-card {
            max-width: 900px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            display: flex;
            align-items: center;
            padding: 14px 20px;
            margin-bottom: 16px;
            gap: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .assessment-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            background: #e0f2fe;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0284c7;
        }

        .assessment-icon svg {
            width: 24px;
            height: 24px;
        }

        .assessment-info {
            flex: 1;
            min-width: 0;
        }

        .assessment-title {
            font-size: 14px;
            font-weight: 600;
            margin: 0 0 3px;
            color: #111;
        }

        .assessment-date {
            font-size: 12px;
            color: #666;
            margin: 0;
        }

        .assessment-status {
            background: #dcfce7;
            color: #16a34a;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .table-wrap {
            max-width: 900px;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            margin-bottom: 12px;
        }

        .grade-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            color: #333;
            background: white;
        }

        .grade-table th {
            height: 40px;
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 12px;
            white-space: nowrap;
        }

        .grade-table td {
            height: 46px;
            text-align: center;
            border-bottom: 1px solid #f1f5f9;
            padding: 8px 12px;
            white-space: nowrap;
        }

        .grade-table tr:last-child td {
            border-bottom: none;
        }

        .grade-table td.student-name {
            text-align: left;
            padding-left: 20px;
            font-weight: 500;
        }

        .predicate {
            display: inline-block;
            min-width: 32px;
            padding: 2px 8px;
            border-radius: 12px;
            background: #dcfce7;
            color: #16a34a;
            font-weight: 600;
            font-size: 12px;
        }

        .btn-view {
            padding: 4px 14px;
            border: 1px solid #cbd5e1;
            background: white;
            color: #1264f5;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            transition: .2s;
        }

        .btn-view:hover {
            background: #f8fafc;
        }

        .pagination-row {
            max-width: 900px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            color: #666;
            font-size: 12px;
        }

        .page-number {
            width: 32px;
            height: 32px;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 6px;
            color: #333;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .page-number.active {
            background: #1264f5;
            color: white;
            border-color: #1264f5;
        }

        .pagination-info {
            margin-left: 10px;
        }

        .empty-state, .category-notice {
            max-width: 900px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 40px 20px;
            text-align: center;
            color: #666;
            font-size: 13px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .category-notice {
            display: none;
        }

        @media(max-width: 900px) {
            .filter-row {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .search-box {
                grid-column: 1 / -1;
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 65px;
            }
            .logo span, .menu a span, .logout span,
            .profile-name, .profile-role, .profile-arrow {
                display: none;
            }
            .topbar, .main {
                margin-left: 65px;
            }
            .topbar {
                padding: 0 16px;
            }
            .main {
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
        <a href="{{ route('guru.assignments.index') }}">Tugas</a>
        <a href="{{ route('guru.grades.index') }}" class="active">Penilaian</a>
        <a href="{{ url('/guru/users') }}">Pengguna</a>
        <a href="{{ url('/guru/settings') }}">Pengaturan</a>
    </nav>

    <x-logout-button />
</aside>

<header class="topbar">
    <button class="hamburger" type="button" aria-label="Menu">
        ☰
    </button>

    <div class="topbar-right">
        <div class="notification" id="notificationBell" style="position: relative;">
            <button type="button" id="bellBtn" style="background:none; border:none; cursor:pointer; position:relative; padding:5px;">
                <x-lucide-bell style="width: 22px; height: 22px;" />
                <span id="bellBadge" style="position:absolute; top:-2px; right:-2px; background:#ef4444; color:white; font-size:10px; font-weight:bold; border-radius:50%; width:16px; height:16px; display:none; align-items:center; justify-content:center;">0</span>
            </button>

            <div id="notifDropdown" style="display:none; position:absolute; top:40px; right:0; width:300px; background:white; border:1px solid #e2e8f0; border-radius:10px; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1); z-index:999; overflow:hidden;">
                <div style="padding:12px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; font-weight:600; font-size:14px;">
                    Notifikasi
                    <button id="markAllBtn" style="background:none; border:none; color:#1264f5; font-size:12px; cursor:pointer;">Tandai semua dibaca</button>
                </div>
                <div id="notifList" style="max-height:300px; overflow-y:auto;">
                    <div style="padding:20px; text-align:center; color:#94a3b8; font-size:13px;">Memuat...</div>
                </div>
            </div>
        </div>

        <div class="profile">
            <div class="avatar">👨🏻‍🏫</div>
            <div>
                <p class="profile-name">{{ auth()->user()->name }}</p>
                <p class="profile-role">Guru</p>
            </div>
            <span class="profile-arrow">⌄</span>
        </div>
    </div>
</header>

<main class="main">

    <div class="heading-row">
        <div>
            <h1 class="page-title">Penilaian</h1>
            <p class="page-description">
                Kelola nilai tugas dan lihat hasil penilaian siswa.
            </p>
        </div>

        <button type="button" class="btn-export" id="exportButton">
            <x-lucide-download style="width: 16px; height: 16px;" />
            Export Nilai
        </button>
    </div>

    <form action="{{ route('guru.grades.index') }}" method="GET" class="filter-row">
        <div class="filter-select">
            <label>Kelas</label>
            <select name="class_id" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                @foreach($classSubjects->unique('class_id') as $classSubject)
                    <option value="{{ $classSubject->class_id }}"
                        {{ request('class_id') == $classSubject->class_id ? 'selected' : '' }}>
                        {{ $classSubject->classroom->name ?? 'Kelas' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-select">
            <label>Mata Pelajaran</label>
            <select name="subject_id" onchange="this.form.submit()">
                <option value="">Semua Mapel</option>
                @foreach($classSubjects->unique('subject_id') as $classSubject)
                    <option value="{{ $classSubject->subject_id }}"
                        {{ request('subject_id') == $classSubject->subject_id ? 'selected' : '' }}>
                        {{ $classSubject->subject->name ?? 'Mata Pelajaran' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="search-box">
            <x-lucide-search style="width: 18px; height: 18px; color: #555;" />
            <input type="text"
                    id="searchStudent"
                    placeholder="Cari nama siswa...">
        </div>
    </form>

    <div class="category-tabs">
        <button type="button" class="category-btn active" data-category="tugas">
            Tugas
        </button>
        <button type="button" class="category-btn" data-category="ulangan">
            Ulangan Harian
        </button>
        <button type="button" class="category-btn" data-category="uts">
            UTS
        </button>
        <button type="button" class="category-btn" data-category="uas">
            UAS
        </button>
    </div>

    <div id="taskCategory">

        @forelse($submissions->groupBy('assignment_id') as $assignmentSubmissions)

            @php
                $firstSubmission = $assignmentSubmissions->first();
                $assignment = $firstSubmission->assignment;
                $classSubject = $assignment->classSubject ?? null;

                $className = $classSubject->classroom->name ?? 'Kelas';
                $subjectName = $classSubject->subject->name ?? 'Mata Pelajaran';

                $allGraded = $assignmentSubmissions->every(function ($submission) {
                    return $submission->grade !== null;
                });
            @endphp

            <section class="assignment-group">

                <div class="assessment-card">
                    <div class="assessment-icon">
                        <x-lucide-file-text style="width: 24px; height: 24px;" />
                    </div>

                    <div class="assessment-info">
                        <p class="assessment-title">
                            {{ $subjectName }}: {{ $assignment->title }}
                        </p>
                        <p class="assessment-date">
                            Tanggal: {{ $assignment->created_at->format('d M Y') }} - Kelas {{ $className }}
                        </p>
                    </div>

                    <span class="assessment-status">
                        {{ $allGraded ? 'Selesai' : 'Belum Selesai' }}
                    </span>
                </div>

                <div class="table-wrap">
                    <table class="grade-table">
                        <thead>
                            <tr>
                                <th style="width:60px;">No</th>
                                <th style="text-align: left; padding-left: 20px;">Nama Siswa</th>
                                <th style="width:120px;">Nilai</th>
                                <th style="width:120px;">Predikat</th>
                                <th style="width:140px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($assignmentSubmissions as $index => $submission)
                                <tr class="student-row">
                                    <td>{{ $index + 1 }}</td>

                                    <td class="student-name">
                                        {{ $submission->student->name ?? 'Siswa' }}
                                    </td>

                                    <td>
                                        {{ $submission->grade?->score ?? '-' }}
                                    </td>

                                    <td>
                                        @if($submission->grade?->predicate)
                                            <span class="predicate">
                                                {{ $submission->grade->predicate }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        @if($submission->grade)
                                            <a href="{{ route('guru.grades.edit', $submission->id) }}"
                                                class="btn-view">
                                                Lihat
                                            </a>
                                        @else
                                            <a href="{{ route('guru.grades.create', $submission->id) }}"
                                                class="btn-view">
                                                Nilai
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-row">
                    <span class="page-number active">1</span>
                    <span class="pagination-info">
                        Menampilkan {{ $assignmentSubmissions->count() }} data siswa
                    </span>
                </div>

            </section>

        @empty

            <div class="empty-state">
                Belum ada siswa yang mengumpulkan tugas untuk dinilai.
            </div>

        @endforelse

    </div>

    <div class="category-notice" id="categoryNotice">
        Kategori penilaian ini belum tersedia pada data EduLearn saat ini.
    </div>

</main>

<script>
    const searchInput = document.getElementById('searchStudent');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        document.querySelectorAll('.student-row').forEach(row => {
            const studentName = row.querySelector('.student-name')
                .textContent.toLowerCase();

            row.style.display = studentName.includes(keyword) ? '' : 'none';
        });
    });

    const categoryButtons = document.querySelectorAll('.category-btn');
    const taskCategory = document.getElementById('taskCategory');
    const categoryNotice = document.getElementById('categoryNotice');

    categoryButtons.forEach(button => {
        button.addEventListener('click', function () {
            categoryButtons.forEach(item => item.classList.remove('active'));
            this.classList.add('active');

            if (this.dataset.category === 'tugas') {
                taskCategory.style.display = 'block';
                categoryNotice.style.display = 'none';
            } else {
                taskCategory.style.display = 'none';
                categoryNotice.style.display = 'block';
            }
        });
    });

    document.getElementById('exportButton').addEventListener('click', function () {
        const rows = [
            ['Nama Siswa', 'Tugas', 'Nilai', 'Predikat']
        ];

        document.querySelectorAll('.student-row').forEach(row => {
            if (row.style.display === 'none') return;

            const cells = row.querySelectorAll('td');

            const assignmentTitle = row.closest('.assignment-group')
                .querySelector('.assessment-title').textContent.trim();

            rows.push([
                cells[1].textContent.trim(),
                assignmentTitle,
                cells[2].textContent.trim(),
                cells[3].textContent.trim()
            ]);
        });

        if (rows.length === 1) {
            alert('Tidak ada data nilai untuk diekspor.');
            return;
        }

        const csv = rows.map(row =>
            row.map(value => '"' + String(value).replace(/"/g, '""') + '"').join(',')
        ).join('\n');

        const blob = new Blob(['\uFEFF' + csv], {
            type: 'text/csv;charset=utf-8;'
        });

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'nilai-edulearn.csv';
        link.click();

        URL.revokeObjectURL(url);
    });
</script>
<script>
    const bellBtn = document.getElementById('bellBtn');
    const bellBadge = document.getElementById('bellBadge');
    const notifDropdown = document.getElementById('notifDropdown');
    const notifList = document.getElementById('notifList');
    const markAllBtn = document.getElementById('markAllBtn');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function loadNotifications() {
        fetch('/notifications/data', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => res.json())
        .then(data => {
            if (data.unread_count > 0) {
                bellBadge.style.display = 'flex';
                bellBadge.textContent = data.unread_count > 9 ? '9+' : data.unread_count;
            } else { bellBadge.style.display = 'none'; }

            if (data.notifications.length === 0) {
                notifList.innerHTML = '<div style="padding:20px; text-align:center; color:#94a3b8; font-size:13px;">Belum ada notifikasi.</div>';
                return;
            }

            notifList.innerHTML = data.notifications.map(n => `
                <a href="${n.link || '#'}" class="notif-item" data-id="${n.id}" style="display:block; padding:12px; border-bottom:1px solid #f1f5f9; text-decoration:none; color:inherit; background:${n.is_read ? 'white' : '#eff6ff'};">
                    <div style="font-weight:600; font-size:13px; color:#111;">${n.title}</div>
                    <div style="font-size:12px; color:#64748b; margin-top:2px;">${n.message || ''}</div>
                    <div style="font-size:11px; color:#94a3b8; margin-top:4px;">${n.created_at}</div>
                </a>
            `).join('');
        });
    }

    bellBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = notifDropdown.style.display === 'block';
        notifDropdown.style.display = isOpen ? 'none' : 'block';
        if (!isOpen) loadNotifications();
    });

    document.addEventListener('click', (e) => {
        if (!document.getElementById('notificationBell').contains(e.target)) { notifDropdown.style.display = 'none'; }
    });

    notifList.addEventListener('click', (e) => {
        const item = e.target.closest('.notif-item');
        if (!item) return;
        const link = item.getAttribute('href');
        const id = item.dataset.id;
        if (item.style.background !== 'white') {
            item.style.background = 'white';
            fetch(`/notifications/${id}/read`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } }).then(() => { loadNotifications(); if (link && link !== '#') window.location.href = link; });
        } else { if (link && link !== '#') window.location.href = link; }
    });

    markAllBtn.addEventListener('click', () => {
        fetch('/notifications/read-all', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } }).then(() => loadNotifications());
    });

    loadNotifications();
</script>
</body>
</html>
