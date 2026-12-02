<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kelas - EduLearn</title>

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
            align-items: center;
            justify-content: space-between;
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
            display: flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 16px;
            border-radius: 6px;
            background: #1264f5;
            color: white;
            font-size: 13px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: .2s;
        }

        .btn-add:hover {
            background: #0753d8;
        }

        /* SEARCH AND FILTER */
        .toolbar {
            display: grid;
            grid-template-columns: 1fr 180px;
            gap: 16px;
            margin-bottom: 24px;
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
            border: none;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: #333;
        }

        .search-box input::placeholder {
            color: #999;
        }

        .filter-select {
            height: 48px;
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
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 12px;
        }

        td {
            height: 46px;
            font-size: 13px;
            color: #333;
            border-bottom: 1px solid #f1f5f9;
            padding: 8px 12px;
            background: white;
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

        .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
        }

        .btn-edit,
        .btn-delete {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: .2s;
        }

        .btn-edit {
            color: #2563eb;
            background: #e0f2fe;
        }

        .btn-edit:hover {
            background: #bae6fd;
        }

        .btn-delete {
            color: #dc2626;
            background: #fee2e2;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            font-size: 12px;
            color: #666;
        }

        .page-btn {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: #333;
        }

        .page-btn.active {
            background: #1264f5;
            color: white;
            border-color: #1264f5;
        }

        .page-info {
            margin-left: 10px;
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

            .toolbar {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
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
            <a href="{{ route('admin.classes.index') }}" class="active"><span>Kelas</span></a>
            <a href="{{ route('admin.subjects.index') }}"><span>Materi</span></a>
            <a href="{{ route('admin.assignments.index') }}">Tugas</a>
            <a href="#">Penilaian</a>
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

        <!-- TOPBAR -->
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

        <!-- CONTENT -->
        <section class="content">

            <div class="page-header">
                <div>
                    <h1 class="page-title">Kelas</h1>
                    <p class="page-subtitle">
                        Kelola data kelas yang tersedia di EduLearn.
                    </p>
                </div>

                <a href="{{ route('admin.classes.create') }}" class="btn-add">
                    <span style="font-size:16px; font-weight:bold;">＋</span>
                    Tambah Kelas
                </a>
            </div>

            <!-- SEARCH -->
            <div class="toolbar">

                <div class="search-box">
                    <x-lucide-search style="width: 18px; height: 18px; color: #555;" />
                    <input
                        type="text"
                        id="searchClass"
                        placeholder="Cari kelas...."
                    >
                </div>

                <select class="filter-select" id="filterClass">
                    <option value="semua">Semua Kelas</option>
                    <option value="X">Kelas X</option>
                    <option value="XI">Kelas XI</option>
                    <option value="XII">Kelas XII</option>
                </select>

            </div>

            <!-- TABLE -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th style="text-align: left; padding-left: 20px;">Nama Kelas</th>
                            <th style="text-align: left;">Wali Kelas</th>
                            <th>Jumlah Siswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="classTable">

                        <tr>
                            <td>1</td>
                            <td style="text-align: left; padding-left: 20px; font-weight: 500;">XII - RPL 1</td>
                            <td style="text-align: left;">Pak Tris</td>
                            <td>32 Siswa</td>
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

                        <tr>
                            <td>2</td>
                            <td style="text-align: left; padding-left: 20px; font-weight: 500;">XII - KL 1</td>
                            <td style="text-align: left;">Pak Putra</td>
                            <td>35 Siswa</td>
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

                        <tr>
                            <td>3</td>
                            <td style="text-align: left; padding-left: 20px; font-weight: 500;">XII - PH 2</td>
                            <td style="text-align: left;">Pak Ali</td>
                            <td>33 Siswa</td>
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

                        <tr>
                            <td>4</td>
                            <td style="text-align: left; padding-left: 20px; font-weight: 500;">XII - RPL 2</td>
                            <td style="text-align: left;">Bu Rina</td>
                            <td>34 Siswa</td>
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

                        <tr>
                            <td>5</td>
                            <td style="text-align: left; padding-left: 20px; font-weight: 500;">XII - RPL 3</td>
                            <td style="text-align: left;">Bu Dewi</td>
                            <td>34 Siswa</td>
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

            <!-- PAGINATION -->
            <div class="pagination">
                <button class="page-btn">‹</button>
                <button class="page-btn active">1</button>
                <button class="page-btn">2</button>
                <button class="page-btn">›</button>

                <span class="page-info">
                    *Menampilkan 1-5 dari 10 data
                </span>
            </div>

        </section>
    </main>

    <script>
        const searchInput = document.getElementById('searchClass');
        const filterSelect = document.getElementById('filterClass');
        const rows = document.querySelectorAll('#classTable tr');

        function filterClasses() {
            const keyword = searchInput.value.toLowerCase();
            const selected = filterSelect.value;

            rows.forEach(row => {
                const name = row.cells[1].textContent.trim();
                const matchesSearch = name.toLowerCase().includes(keyword);
                const matchesFilter =
                    selected === 'semua' || name.startsWith(selected);

                row.style.display =
                    matchesSearch && matchesFilter ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterClasses);
        filterSelect.addEventListener('change', filterClasses);
    </script>

</body>
</html>