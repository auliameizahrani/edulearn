<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tugas - EduLearn</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f5f7fc;
            color: #111827;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 195px;
            height: 100vh;
            background: #00102e;
            color: white;
            z-index: 10;
            display: flex;
            flex-direction: column;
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
            text-decoration: none;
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
            border: 0;
            background: transparent;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            cursor: pointer;
        }

        .main {
            margin-left: 195px;
            min-height: 100vh;
        }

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
            cursor: pointer;
            line-height: 1;
            color: #333;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 24px;
            font-size: 13px;
        }

        .notification {
            position: relative;
            font-size: 20px;
            color: #333;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .notification::after {
            content: "";
            position: absolute;
            top: 1px;
            right: 1px;
            width: 7px;
            height: 7px;
            background: red;
            border-radius: 50%;
        }

        .profile-wrapper {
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
            justify-content: center;
            align-items: center;
            font-size: 18px;
        }

        .profile-wrapper strong {
            font-size: 13px;
            font-weight: 600;
            color: #111;
        }

        .profile-arrow {
            font-size: 11px;
            color: #666;
        }

        .content {
            min-height: calc(100vh - 65px);
            padding: 24px 30px 30px 30px;
            background: linear-gradient(180deg, #6ca0ff 0%, #b0cbff 35%, #f5f7fc 100%);
        }

        .heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .heading h1 {
            font-size: 24px;
            font-weight: 700;
            color: #111;
            margin-bottom: 4px;
        }

        .heading p {
            font-size: 13px;
            color: #222;
        }

        .add-button {
            display: flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 16px;
            border-radius: 6px;
            border: none;
            background: #1264f5;
            color: white;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: .2s;
        }

        .add-button:hover {
            background: #0753d8;
        }

        .filters {
            display: grid;
            grid-template-columns: 180px 180px minmax(200px, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .filter-select,
        .search-box {
            height: 48px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0 16px;
            font-size: 13px;
            font-weight: 500;
            outline: none;
            color: #333;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }

        .filter-select {
            cursor: pointer;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 12px;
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

        .table-wrapper {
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
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            padding: 8px 12px;
            height: 40px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        td {
            padding: 8px 12px;
            height: 46px;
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

        .task-title {
            text-align: left;
            padding-left: 20px;
            font-weight: 500;
            color: #111;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
        }

        .edit-btn,
        .delete-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
        }

        .edit-btn {
            background: #e0f2fe;
            color: #2563eb;
        }

        .edit-btn:hover {
            background: #bae6fd;
        }

        .delete-btn {
            background: #fee2e2;
            color: #dc2626;
        }

        .delete-btn:hover {
            background: #fecaca;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 65px;
            }

            .logo span,
            .menu a span,
            .logout span,
            .profile-wrapper strong,
            .profile-arrow {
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

            .logout {
                padding: 20px;
                justify-content: center;
            }

            .main {
                margin-left: 65px;
            }

            .filters {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .content {
                padding: 16px;
            }

            .table-wrapper {
                overflow-x: auto;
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
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.classes.index') }}">Kelas</a>
        <a href="{{ route('admin.subjects.index') }}">Materi</a>
        <a href="{{ route('admin.assignments.index') }}" class="active">Tugas</a>
        <a href="#">Penilaian</a>
        <a href="{{ route('admin.users.index') }}">Pengguna</a>
        <a href="{{ route('admin.settings.index') }}">Pengaturan</a>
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

<main class="main">

    <header class="topbar">
        <div class="hamburger">☰</div>

        <div class="top-right">
            <div class="notification">
                <x-lucide-bell style="width: 20px; height: 20px;" />
            </div>
            <div class="profile-wrapper">
                <div class="avatar">👨🏻‍💻</div>
                <strong>Admin</strong>
                <span class="profile-arrow">⌄</span>
            </div>
        </div>
    </header>

    <section class="content">

        <div class="heading">
            <div>
                <h1>Manajemen Tugas</h1>
                <p>Buat dan kelola tugas pembelajaran.</p>
            </div>

            <a href="#" class="add-button">
    <span style="font-size:16px; font-weight:bold;">＋</span>
    Buat Tugas
</a>
        </div>

        <div class="filters">
            <select class="filter-select" id="classFilter">
                <option value="">Semua Kelas</option>
                <option value="XII - RPL 1">XII - RPL 1</option>
                <option value="XII - RPL 3">XII - RPL 3</option>
                <option value="XII - RPL 4">XII - RPL 4</option>
            </select>

            <select class="filter-select" id="subjectFilter">
                <option value="">Semua Mapel</option>
                <option value="Matematika">Matematika</option>
                <option value="Bahasa inggris">Bahasa inggris</option>
            </select>

            <div class="search-box">
                <x-lucide-search style="width: 18px; height: 18px; color: #555;" />
                <input type="text" id="searchInput" placeholder="Cari tugas....">
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th style="text-align: left; padding-left: 20px;">Judul Tugas</th>
                        <th style="text-align: left;">Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Deadline</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="taskTable">
                    <tr data-class="XII - RPL 3" data-subject="Matematika">
                        <td>1</td>
                        <td class="task-title">Persamaan Linear</td>
                        <td style="text-align: left;">Matematika</td>
                        <td>XII - RPL 3</td>
                        <td>20 November 2026</td>
                        <td>
                            <div class="action-buttons">
                                <button class="edit-btn" title="Edit">
                                    <x-lucide-pencil style="width: 16px; height: 16px;" />
                                </button>
                                <button class="delete-btn" title="Hapus">
                                    <x-lucide-trash-2 style="width: 16px; height: 16px;" />
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr data-class="XII - RPL 1" data-subject="Bahasa inggris">
                        <td>2</td>
                        <td class="task-title">Narative Text</td>
                        <td style="text-align: left;">Bahasa inggris</td>
                        <td>XII - RPL 1</td>
                        <td>21 November 2026</td>
                        <td>
                            <div class="action-buttons">
                                <button class="edit-btn" title="Edit">
                                    <x-lucide-pencil style="width: 16px; height: 16px;" />
                                </button>
                                <button class="delete-btn" title="Hapus">
                                    <x-lucide-trash-2 style="width: 16px; height: 16px;" />
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr data-class="XII - RPL 4" data-subject="Matematika">
                        <td>3</td>
                        <td class="task-title">Ringkasan Materi Matriks</td>
                        <td style="text-align: left;">Matematika</td>
                        <td>XII - RPL 4</td>
                        <td>17 November 2026</td>
                        <td>
                            <div class="action-buttons">
                                <button class="edit-btn" title="Edit">
                                    <x-lucide-pencil style="width: 16px; height: 16px;" />
                                </button>
                                <button class="delete-btn" title="Hapus">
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
    const searchInput = document.getElementById('searchInput');
    const classFilter = document.getElementById('classFilter');
    const subjectFilter = document.getElementById('subjectFilter');

    function filterTasks() {
        const search = searchInput.value.toLowerCase();
        const selectedClass = classFilter.value;
        const selectedSubject = subjectFilter.value;

        document.querySelectorAll('#taskTable tr').forEach(row => {
            const text = row.innerText.toLowerCase();
            const className = row.dataset.class;
            const subjectName = row.dataset.subject;

            const matchSearch = text.includes(search);
            const matchClass = !selectedClass || className === selectedClass;
            const matchSubject = !selectedSubject || subjectName === selectedSubject;

            row.style.display =
                matchSearch && matchClass && matchSubject ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTasks);
    classFilter.addEventListener('change', filterTasks);
    subjectFilter.addEventListener('change', filterTasks);
</script>

</body>
</html>