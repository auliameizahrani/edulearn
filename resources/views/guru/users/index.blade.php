<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengguna - EduLearn</title>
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
            justify-content: space-between;
            align-items: center;
            gap: 15px;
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

        .btn-add {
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
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: .2s;
        }

        .btn-add:hover {
            background: #0753d8;
            color: white;
        }

        .role-tabs {
            display: flex;
            gap: 14px;
            margin-bottom: 24px;
        }

        .role-tab {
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

        .role-tab:hover {
            background: #bfdbfe;
        }

        .role-tab.active {
            background: white;
            color: #1264f5;
            border: 1px solid #1264f5;
            box-shadow: 3px 4px 0px #1264f5;
        }

        .search-box {
            width: 100%;
            height: 48px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            padding: 0 16px;
            gap: 12px;
            margin-bottom: 24px;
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

        /* TABLE */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .user-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            color: #333;
            background: white;
        }

        .user-table th {
            height: 40px;
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 12px;
            white-space: nowrap;
        }

        .user-table td {
            height: 46px;
            border-bottom: 1px solid #f1f5f9;
            padding: 8px 12px;
            white-space: nowrap;
        }

        .user-table tr:last-child td {
            border-bottom: none;
        }

        .user-table td.center {
            text-align: center;
        }

        .user-name {
            font-weight: 500;
            color: #111;
        }

        .user-email {
            color: #666;
        }

        .role-badge {
            display: inline-block;
            min-width: 60px;
            padding: 3px 10px;
            border-radius: 12px;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
        }

        .role-admin {
            background: #fee2e2;
            color: #ef4444;
        }

        .role-guru {
            background: #e0f2fe;
            color: #0284c7;
        }

        .role-siswa {
            background: #fef3c7;
            color: #d97706;
        }

        .status-badge {
            display: inline-block;
            min-width: 60px;
            padding: 3px 10px;
            border-radius: 12px;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            background: #dcfce7;
            color: #16a34a;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }

        .action-buttons a,
        .action-buttons button {
            border: none;
            background: transparent;
            padding: 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .edit-icon {
            color: #2563eb;
        }

        .delete-icon {
            color: #dc2626;
        }

        .pagination-row {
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
            cursor: pointer;
        }

        .page-number.active {
            background: #1264f5;
            color: white;
            border-color: #1264f5;
        }

        .pagination-info {
            margin-left: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #666;
            font-size: 13px;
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
        <a href="{{ route('guru.grades.index') }}">Penilaian</a>
        <a href="{{ url('/guru/users') }}" class="active">Pengguna</a>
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
            <h1 class="page-title">Pengguna</h1>
            <p class="page-description">Kelola data pengguna di EduLearn.</p>
        </div>

        <a href="{{ url('/guru/users/create') }}" class="btn-add">
            <span style="font-size:16px; font-weight:bold;">＋</span>
            Tambah Pengguna
        </a>
    </div>

    <div class="role-tabs">
        <button type="button" class="role-tab active" data-role="admin">
            Admin
        </button>
        <button type="button" class="role-tab" data-role="guru">
            Guru
        </button>
        <button type="button" class="role-tab" data-role="siswa">
            Siswa
        </button>
    </div>

    <div class="search-box">
        <x-lucide-search style="width: 18px; height: 18px; color: #555;" />
        <input type="text" id="searchUser" placeholder="Cari Pengguna...">
    </div>

    <div class="table-container">
        <table class="user-table">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th style="text-align: left; padding-left: 20px;">Nama</th>
                    <th style="text-align: left;">Email</th>
                    <th style="width:120px;">Role</th>
                    <th style="width:120px;">Status</th>
                    <th style="width:140px;">Aksi</th>
                </tr>
            </thead>

            <tbody id="userTableBody">

                @forelse($users as $index => $user)

                    <tr class="user-row" data-role="{{ $user->role }}">
                        <td class="center">{{ $index + 1 }}</td>

                        <td class="user-name" style="text-align: left; padding-left: 20px;">
                            {{ $user->name }}
                        </td>

                        <td class="user-email" style="text-align: left;">
                            {{ $user->email }}
                        </td>

                        <td class="center">
                            <span class="role-badge role-{{ $user->role }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="center">
                            <span class="status-badge">Aktif</span>
                        </td>

                        <td>
                            <div class="action-buttons">
                                <a href="{{ url('/guru/users/'.$user->id.'/edit') }}"
                                    class="edit-icon"
                                    title="Edit">
                                    <x-lucide-pencil style="width: 18px; height: 18px;" />
                                </a>

                                <form action="{{ url('/guru/users/'.$user->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-icon" title="Hapus">
                                        <x-lucide-trash-2 style="width: 18px; height: 18px;" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="empty-state">
                            Belum ada data pengguna.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    <div class="pagination-row">
        <button type="button" class="page-number">‹</button>
        <button type="button" class="page-number active">1</button>
        <button type="button" class="page-number">2</button>
        <button type="button" class="page-number">›</button>

        <span class="pagination-info" id="paginationInfo">
            *Menampilkan data pengguna
        </span>
    </div>

</main>

<script>
    const roleTabs = document.querySelectorAll('.role-tab');
    const userRows = document.querySelectorAll('.user-row');
    const searchInput = document.getElementById('searchUser');
    const paginationInfo = document.getElementById('paginationInfo');

    let selectedRole = 'admin';

    function filterUsers() {
        const keyword = searchInput.value.toLowerCase();
        let visibleCount = 0;

        userRows.forEach(row => {
            const role = row.dataset.role;
            const name = row.querySelector('.user-name').textContent.toLowerCase();
            const email = row.querySelector('.user-email').textContent.toLowerCase();

            const matchesRole = role === selectedRole;
            const matchesSearch = name.includes(keyword) || email.includes(keyword);

            const show = matchesRole && matchesSearch;

            row.style.display = show ? '' : 'none';

            if (show) {
                visibleCount++;
            }
        });

        paginationInfo.textContent =
            '*Menampilkan ' + visibleCount + ' data pengguna';
    }

    roleTabs.forEach(tab => {
        tab.addEventListener('click', function () {
            roleTabs.forEach(item => item.classList.remove('active'));

            this.classList.add('active');
            selectedRole = this.dataset.role;

            filterUsers();
        });
    });

    searchInput.addEventListener('input', filterUsers);

    filterUsers();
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
