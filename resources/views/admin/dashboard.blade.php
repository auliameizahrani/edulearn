<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - EduLearn</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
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

        .welcome {
            margin-bottom: 22px;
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

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon svg {
            width: 24px;
            height: 24px;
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
            color: #64748b;
        }

        .stat-info h2 {
            font-size: 18px;
            font-weight: 700;
            color: #111;
        }

        /* LOWER CONTENT */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .panel-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #111;
        }

        .see-all {
            color: #1264f5;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
        }

        /* ACTIVITY */
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .activity {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .activity:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .activity-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .activity-icon svg {
            width: 20px;
            height: 20px;
        }

        .activity-blue { color: #1264f5; background: #e0f2fe; }
        .activity-green { color: #16a34a; background: #dcfce7; }
        .activity-red { color: #ef4444; background: #fee2e2; }

        .activity-text h4 {
            font-size: 13px;
            font-weight: 600;
            color: #111;
            margin-bottom: 3px;
        }

        .activity-text p {
            font-size: 11px;
            color: #666;
        }

        /* QUICK ACTION */
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .quick-actions a {
            display: block;
            text-align: center;
            text-decoration: none;
            color: #1e3a8a;
            background: #dbeafe;
            border-radius: 8px;
            padding: 12px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .quick-actions a:hover {
            background: #bfdbfe;
        }

        @media (max-width: 1024px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 65px;
            }

            .logo span,
            .menu a span,
            .logout span,
            .profile strong,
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

            .main {
                margin-left: 65px;
            }

            .topbar {
                padding: 0 16px;
            }

            .content {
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
            <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('admin.classes.index') }}">Kelas</a>
            <a href="{{ route('admin.subjects.index') }}">Materi</a>
            <a href="{{ route('admin.assignments.index') }}">Tugas</a>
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

            <div class="topbar-right">
                <div class="notification">
                    <x-lucide-bell style="width: 20px; height: 20px;" />
                    <span class="notification-dot"></span>
                </div>
                <div class="profile">
                    <div class="avatar">👨🏻‍💻</div>
                    <strong>Admin</strong>
                    <span class="profile-arrow">⌄</span>
                </div>
            </div>
        </header>

        <section class="content">

            <div class="welcome">
                <h1>Halo, Admin!</h1>
                <p>Selamat datang di EduLearn. Berikut ringkasan aktivitas sistem.</p>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <x-lucide-users style="width: 24px; height: 24px;" />
                    </div>
                    <div class="stat-info">
                        <small>Total Pengguna</small>
                        <h2>20</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <x-lucide-file-text style="width: 24px; height: 24px;" />
                    </div>
                    <div class="stat-info">
                        <small>Total Kelas</small>
                        <h2>10</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">
                        <x-lucide-cloud-download style="width: 24px; height: 24px;" />
                    </div>
                    <div class="stat-info">
                        <small>Total Materi</small>
                        <h2>10</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">
                        <x-lucide-hourglass style="width: 24px; height: 24px;" />
                    </div>
                    <div class="stat-info">
                        <small>Total Tugas</small>
                        <h2>12</h2>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">

                <div class="panel">
                    <div class="panel-header">
                        <h3>Aktivitas Terbaru</h3>
                        <a href="#" class="see-all">Lihat semua →</a>
                    </div>

                    <div class="activity-list">
                        <div class="activity">
                            <div class="activity-icon activity-blue">
                                <x-lucide-file-text style="width: 20px; height: 20px;" />
                            </div>
                            <div class="activity-text">
                                <h4>Guru: Bu Sari menambahkan materi</h4>
                                <p>Matematika - 2 jam yang lalu</p>
                            </div>
                        </div>

                        <div class="activity">
                            <div class="activity-icon activity-green">
                                <x-lucide-file-check style="width: 20px; height: 20px;" />
                            </div>
                            <div class="activity-text">
                                <h4>Siswa: Andi Mengumpulkan tugas</h4>
                                <p>Bahasa Inggris - 1 jam yang lalu</p>
                            </div>
                        </div>

                        <div class="activity">
                            <div class="activity-icon activity-red">
                                <x-lucide-megaphone style="width: 20px; height: 20px;" />
                            </div>
                            <div class="activity-text">
                                <h4>Guru: Pak Putra memberikan nilai</h4>
                                <p>Bahasa Indonesia - 6 jam yang lalu</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <h3>Pengelolaan Cepat</h3>
                    </div>

                    <div class="quick-actions">
                        <a href="{{ route('admin.users.create') }}">Tambah Pengguna</a>
                        <a href="{{ route('admin.classes.create') }}">Tambah Kelas</a>
                        <a href="{{ route('admin.subjects.create') }}">Tambah Mapel</a>
                        <a href="{{ route('admin.settings.index') }}">Pengaturan Sistem</a>
                    </div>
                </div>

            </div>
        </section>
    </main>

</body>
</html>