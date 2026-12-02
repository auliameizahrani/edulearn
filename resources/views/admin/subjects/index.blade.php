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
            color: #111827;
            background: #f5f7fc;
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

        /* MAIN */
        .main {
            margin-left: 195px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            height: 65px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 1px solid #e2e8f0;
        }

        .hamburger {
            font-size: 24px;
            color: #333;
            cursor: pointer;
            line-height: 1;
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

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #dce8f8;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
            overflow: hidden;
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-info strong {
            font-size: 13px;
            font-weight: 600;
            color: #111;
        }

        .profile-arrow {
            font-size: 11px;
            color: #666;
            margin-left: 4px;
        }

        /* CONTENT */
        .content {
            min-height: calc(100vh - 65px);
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
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #111;
            margin-bottom: 4px;
        }

        .page-subtitle {
            font-size: 13px;
            color: #222;
        }

        .btn-add {
            height: 36px;
            padding: 0 16px;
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
        }

        .btn-add:hover {
            background: #0753d8;
            color: white;
        }

        /* FILTERS */
        .toolbar {
            display: grid;
            grid-template-columns: 180px 180px minmax(200px, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .filter-select {
            height: 48px;
            width: 100%;
            padding: 0 16px;
            border: 1px solid #e2e8f0;
            outline: none;
            border-radius: 8px;
            background: white;
            font-size: 13px;
            font-weight: 500;
            color: #333;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }

        .search-box {
            height: 48px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 0 16px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }

        .search-box svg {
            width: 18px;
            height: 18px;
            color: #555;
            flex-shrink: 0;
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

        /* TABLE */
        .table-container {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        thead {
            background: #f8fafc;
        }

        th {
            height: 40px;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        td {
            height: 46px;
            padding: 8px 12px;
            font-size: 13px;
            color: #333;
            border-bottom: 1px solid #f1f5f9;
            background: white;
            white-space: nowrap;
        }

        tr:last-child td {
            border-bottom: none;
        }

        th:first-child,
        td:first-child {
            width: 60px;
        }

        th:last-child,
        td:last-child {
            width: 140px;
        }

        .material-name {
            color: #1264f5;
            text-align: left;
            padding-left: 20px;
            font-weight: 500;
        }

        .type-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .type-icon {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .pdf {
            background: #fee2e2;
            color: #ef4444;
        }

        .video {
            background: #e0f2fe;
            color: #0284c7;
        }

        .text {
            background: #dcfce7;
            color: #16a34a;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .btn-edit,
        .btn-delete {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: .2s;
        }

        .btn-edit {
            background: #e0f2fe;
            color: #2563eb;
        }

        .btn-edit:hover {
            background: #bae6fd;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        @media (max-width: 900px) {
            .toolbar {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .search-box {
                grid-column: 1 / -1;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 750px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 65px;
            }

            .logo span,
            .menu a span,
            .logout span,
            .profile-info {
                display: none;
            }

            .logo {
                padding-left: 0;
                justify-content: center;
            }

            .menu a {
                justify-content: center;
                padding: 0;
            }

            .main {
                margin-left: 65px;
            }

            .content {
                padding: 16px;
            }

            .page-title {
                font-size: 20px;
            }

            .page-subtitle {
                font-size: 12px;
            }

            .btn-add {
                font-size: 12px;
                padding: 0 12px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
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
            <a href="{{ route('dashboard') }}"><span>Dashboard</span></a>
            <a href="{{ route('admin.classes.index') }}"><span>Kelas</span></a>
            <a href="{{ route('admin.subjects.index') }}" class="active"><span>Materi</span></a>
            <a href="{{ route('admin.assignments.index') }}">Tugas</a>
            <a href="#"><span>Penilaian</span></a>
            <a href="{{ route('admin.users.index') }}"><span>Pengguna</span></a>
            <a href="{{ route('admin.settings.index') }}"><span>Pengaturan</span></a>
        </nav>

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">
                    <x-lucide-log-out style="width: 16px; height: 16px;" />
                    <span>Logout</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN -->
    <main class="main">

        <header class="topbar">
            <div class="hamburger">☰</div>

            <div class="topbar-right">
                <div class="notification">
                    <x-lucide-bell style="width: 20px; height: 20px;" />
                    <span class="notification-dot"></span>
                </div>
                <div class="profile-info">
                    <div class="avatar">👨🏻‍💻</div>
                    <strong>Admin</strong>
                    <span class="profile-arrow">⌄</span>
                </div>
            </div>
        </header>

        <section class="content">

            <div class="page-header">
                <div>
                    <h1 class="page-title">Materi Pembelajaran</h1>
                    <p class="page-subtitle">
                        Kelola Materi pembelajaran untuk setiap kelas.
                    </p>
                </div>

                <a href="{{ route('admin.subjects.create') }}" class="btn-add">
                    <span style="font-size:16px; font-weight:bold;">＋</span>
                    Tambah Materi
                </a>
            </div>

            <div class="toolbar">

                <select class="filter-select" id="filterClass">
                    <option value="semua">Semua Kelas</option>
                    <option value="X">Kelas X</option>
                    <option value="XI">Kelas XI</option>
                    <option value="XII">Kelas XII</option>
                </select>

                <select class="filter-select" id="filterType">
                    <option value="semua">Semua Materi</option>
                    <option value="pdf">PDF</option>
                    <option value="video">Video</option>
                    <option value="text">Teks</option>
                </select>

                <div class="search-box">
                    <x-lucide-search style="width: 18px; height: 18px; color: #555;" />
                    <input
                        type="text"
                        id="searchMaterial"
                        placeholder="Cari materi...."
                    >
                </div>

            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th style="text-align: left; padding-left: 20px;">Nama Materi</th>
                            <th>Jenis</th>
                            <th style="text-align: left;">Mata Pelajaran</th>
                            <th>Tanggal Upload</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="materialTable">

                        <tr data-class="XII" data-type="pdf">
                            <td>1</td>
                            <td class="material-name">Modul Trigonometri</td>
                            <td>
                                <span class="type-label">
                                    <span class="type-icon pdf">
                                        <x-lucide-file-text style="width: 16px; height: 16px;" />
                                    </span>
                                    PDF
                                </span>
                            </td>
                            <td style="text-align: left;">Matematika</td>
                            <td>10 November 2026</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-edit" title="Edit">
                                        <x-lucide-pencil style="width: 16px; height: 16px;" />
                                    </button>
                                    <button class="btn-delete" title="Hapus">
                                        <x-lucide-trash-2 style="width: 16px; height: 16px;" />
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr data-class="XII" data-type="video">
                            <td>2</td>
                            <td class="material-name">Video Pembahasan Soal</td>
                            <td>
                                <span class="type-label">
                                    <span class="type-icon video">
                                        <x-lucide-video style="width: 16px; height: 16px;" />
                                    </span>
                                    Video
                                </span>
                            </td>
                            <td style="text-align: left;">Matematika</td>
                            <td>8 November 2026</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-edit" title="Edit">
                                        <x-lucide-pencil style="width: 16px; height: 16px;" />
                                    </button>
                                    <button class="btn-delete" title="Hapus">
                                        <x-lucide-trash-2 style="width: 16px; height: 16px;" />
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr data-class="XII" data-type="text">
                            <td>3</td>
                            <td class="material-name">Ringkasan Materi Matriks</td>
                            <td>
                                <span class="type-label">
                                    <span class="type-icon text">
                                        <x-lucide-file-text style="width: 16px; height: 16px;" />
                                    </span>
                                    Teks
                                </span>
                            </td>
                            <td style="text-align: left;">Matematika</td>
                            <td>12 November 2026</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-edit" title="Edit">
                                        <x-lucide-pencil style="width: 16px; height: 16px;" />
                                    </button>
                                    <button class="btn-delete" title="Hapus">
                                        <x-lucide-trash-2 style="width: 16px; height: 16px;" />
                                    </button>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </section>
    </main>

    <script>
        const searchInput = document.getElementById('searchMaterial');
        const filterClass = document.getElementById('filterClass');
        const filterType = document.getElementById('filterType');
        const materialRows = document.querySelectorAll('#materialTable tr');

        function filterMaterials() {
            const keyword = searchInput.value.toLowerCase();
            const selectedClass = filterClass.value;
            const selectedType = filterType.value;

            materialRows.forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                const rowClass = row.dataset.class;
                const rowType = row.dataset.type;

                const matchesSearch = name.includes(keyword);
                const matchesClass =
                    selectedClass === 'semua' || rowClass === selectedClass;
                const matchesType =
                    selectedType === 'semua' || rowType === selectedType;

                row.style.display =
                    matchesSearch && matchesClass && matchesType ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterMaterials);
        filterClass.addEventListener('change', filterMaterials);
        filterType.addEventListener('change', filterMaterials);
    </script>

</body>
</html>