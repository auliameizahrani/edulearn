<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - EduLearn</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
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
            z-index: 10;
        }

        .brand {
            height: 65px;
            display: flex;
            align-items: center;
            padding-left: 20px;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .brand svg {
            width: 36px;
            height: 30px;
        }

        .brand span {
            font-size: 19px;
            font-weight: bold;
        }

        .menu {
            padding: 30px 10px;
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

        .main {
            margin-left: 195px;
            min-height: 100vh;
        }

        .topbar {
            height: 65px;
            background: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .hamburger {
            border: 0;
            background: none;
            font-size: 24px;
            cursor: pointer;
            color: #333;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .notification {
            position: relative;
            display: flex;
            align-items: center;
            color: #333;
            cursor: pointer;
        }

        .notification-dot {
            position: absolute;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: red;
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
            justify-content: center;
            align-items: center;
            font-size: 18px;
            overflow: hidden;
        }

        .profile-info strong {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #111;
        }

        .profile-info small {
            display: block;
            color: #777;
            font-size: 10px;
        }

        .profile-arrow {
            font-size: 11px;
            color: #666;
            margin-left: 4px;
        }

        .dashboard {
            min-height: calc(100vh - 65px);
            padding: 24px 30px;
            background: linear-gradient(
                180deg,
                #6ca0ff 0%,
                #b0cbff 35%,
                #f5f7fc 100%
            );
        }

        .welcome {
            margin-bottom: 20px;
        }

        .welcome h1 {
            font-size: 24px;
            font-weight: 700;
            color: #111;
            margin-bottom: 4px;
        }

        .welcome p {
            font-size: 13px;
            color: #222;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .blue { background: #e0f2fe; color: #0284c7; }
        .green { background: #dcfce7; color: #16a34a; }
        .purple { background: #f3e8ff; color: #9333ea; }
        .orange { background: #ffedd5; color: #ea580c; }

        .stat-info small {
            display: block;
            font-size: 11px;
            margin-bottom: 3px;
            font-weight: 500;
        }

        .stat-info strong {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #111;
        }

        .blue-text { color: #0284c7; }
        .green-text { color: #16a34a; }
        .purple-text { color: #9333ea; }
        .orange-text { color: #ea580c; }

        .content-grid {
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .panel-header h2 {
            font-size: 16px;
            font-weight: 600;
            color: #111;
        }

        .see-all {
            color: #1264f5;
            font-size: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .activity-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .activity-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .activity-blue { color: #1264f5; background: #e0f2fe; }
        .activity-green { color: #16a34a; background: #dcfce7; }
        .activity-red { color: #ef4444; background: #fee2e2; }
        .activity-purple { color: #9333ea; background: #f3e8ff; }

        .activity-detail {
            flex: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-width: 0;
        }

        .activity-text strong {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #111;
            margin-bottom: 3px;
        }

        .activity-text small {
            display: block;
            font-size: 11px;
            color: #666;
        }

        .activity-time {
            color: #888;
            font-size: 11px;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            color: #999;
            font-size: 13px;
            padding: 30px 0;
        }

        .schedule-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .schedule-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .schedule-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .schedule-day {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #e0f2fe;
            color: #1264f5;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .schedule-day strong {
            font-size: 13px;
            font-weight: 700;
        }

        .schedule-day small {
            font-size: 11px;
            font-weight: 600;
            margin-top: 1px;
        }

        .schedule-info strong {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #111;
            margin-bottom: 3px;
        }

        .schedule-info small {
            display: block;
            font-size: 11px;
            color: #666;
            margin-bottom: 1px;
        }

        @media (max-width: 1024px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
            .content-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <svg viewBox="0 0 100 75" fill="none">
            <path d="M2 22L50 4L98 22L50 40L2 22Z" fill="white"/>
            <path d="M20 30V47Q50 68 80 47V30L50 42L20 30Z" fill="white"/>
            <path d="M91 24V52" stroke="white" stroke-width="3"/>
            <circle cx="91" cy="56" r="3" fill="white"/>
        </svg>
        <span>EduLearn</span>
    </div>

    <nav class="menu">
        <a href="{{ url('/guru/dashboard') }}" class="active">Dashboard</a>
        <a href="{{ url('/guru/classes') }}">Kelas</a>
        <a href="{{ url('/guru/materials') }}">Materi</a>
        <a href="{{ url('/guru/assignments') }}">Tugas</a>
        <a href="{{ url('/guru/grades') }}">Penilaian</a>
        <a href="{{ url('/guru/users') }}">Pengguna</a>
        <a href="{{ url('/guru/settings') }}">Pengaturan</a>
    </nav>

    <x-logout-button />
</aside>

<main class="main">

    <header class="topbar">
        <div class="topbar-left">
            <button class="hamburger" type="button" aria-label="Menu">
                &#9776;
            </button>
        </div>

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
                <div class="profile-info">
                    <strong>{{ $teacher->name }}</strong>
                    <small>Guru</small>
                </div>
                <span class="profile-arrow">⌄</span>
            </div>
        </div>
    </header>

    <section class="dashboard">

        <div class="welcome">
            <h1>Halo, {{ $teacher->name }}</h1>
            <p>Selamat datang di EduLearn. Berikut ringkasan aktivitas Anda hari ini.</p>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <x-lucide-users style="width: 24px; height: 24px;" />
                </div>
                <div class="stat-info">
                    <small class="blue-text">Kelas Anda</small>
                    <strong>{{ $totalClasses }} Kelas</strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <x-lucide-file-text style="width: 24px; height: 24px;" />
                </div>
                <div class="stat-info">
                    <small class="green-text">Tugas Aktif</small>
                    <strong>{{ $activeAssignments }} Tugas</strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">
                    <x-lucide-cloud-download style="width: 24px; height: 24px;" />
                </div>
                <div class="stat-info">
                    <small class="purple-text">Pengumpulan</small>
                    <strong>{{ $totalSubmissions }} Siswa</strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <x-lucide-hourglass style="width: 24px; height: 24px;" />
                </div>
                <div class="stat-info">
                    <small class="orange-text">Belum Dinilai</small>
                    <strong>{{ $ungradedSubmissions }} Tugas</strong>
                </div>
            </div>
        </div>

        <div class="content-grid">

            <div class="panel">
                <div class="panel-header">
                    <h2>Aktivitas Terbaru</h2>
                    <a href="{{ url('/guru/assignments') }}" class="see-all">
                        Lihat semua <span>→</span>
                    </a>
                </div>

                <div class="activity-list">
                    @forelse ($recentActivities as $activity)
                        @php
                            $activityColor = match($activity['type']) {
                                'material' => 'activity-green',
                                'assignment' => 'activity-blue',
                                'submission' => 'activity-purple',
                                default => 'activity-red',
                            };
                        @endphp

                        <div class="activity-item">
                            <div class="activity-icon {{ $activityColor }}">
                                @if ($activity['type'] === 'material')
                                    <x-lucide-book-open style="width: 20px; height: 20px;" />
                                @elseif ($activity['type'] === 'submission')
                                    <x-lucide-award style="width: 20px; height: 20px;" />
                                @else
                                    <x-lucide-clipboard-list style="width: 20px; height: 20px;" />
                                @endif
                            </div>

                            <div class="activity-detail">
                                <div class="activity-text">
                                    <strong>{{ $activity['title'] }}</strong>
                                    <small>{{ $activity['description'] }}</small>
                                </div>
                                <span class="activity-time">
                                    {{ $activity['created_at']->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="empty">Belum ada aktivitas terbaru.</div>
                    @endforelse
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2>Jadwal Mengajar</h2>
                    <a href="{{ url('/guru/schedules') }}" class="see-all">
                        Lihat semua <span>→</span>
                    </a>
                </div>

                <div class="schedule-list">
                    @forelse ($schedules->take(3) as $schedule)
                        <div class="schedule-item">
                            <div class="schedule-day">
                                <strong>{{ ucfirst(substr($schedule->day, 0, 3)) }}</strong>
                                <small>{{ \Carbon\Carbon::parse($schedule->start_time)->format('d') }}</small>
                            </div>

                            <div class="schedule-info">
                                <strong>{{ $schedule->classSubject?->subject?->name ?? 'Mata Pelajaran' }}</strong>
                                <small>{{ $schedule->classSubject?->classroom?->name ?? 'Kelas' }}</small>
                                <small>
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H.00') }}
                                    -
                                    {{ \Carbon\Carbon::parse($schedule->end_time)->format('H.15') }}
                                </small>
                            </div>
                        </div>
                    @empty
                        <div class="empty">Belum ada jadwal mengajar.</div>
                    @endforelse
                </div>
            </div>

        </div>

    </section>

</main>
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
