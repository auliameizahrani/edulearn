<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas - EduLearn</title>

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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 700;
            color: #111;
        }

        .add-button {
            height: 36px;
            padding: 0 16px;
            background: #1264f5;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .add-button:hover {
            background: #0753d8;
        }

        .search-box {
            height: 42px;
            width: 100%;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            padding: 0 16px;
            gap: 12px;
            margin-bottom: 24px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
            border: 1px solid #e2e8f0;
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

        .class-panel {
            width: 100%;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 8px 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .class-item {
            min-height: 76px;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .class-item:last-child {
            border-bottom: none;
        }

        .class-icon {
            width: 52px;
            height: 52px;
            border-radius: 8px;
            background: #1264f5;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            text-align: center;
            font-size: 11px;
            line-height: 13px;
            font-weight: bold;
        }

        .class-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .class-info h3 {
            font-size: 14px;
            font-weight: 600;
            color: #111;
            margin-bottom: 3px;
        }

        .class-info p {
            font-size: 12px;
            color: #666;
        }

        .manage-button {
            height: 32px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: white;
            color: #1264f5;
            font-size: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .manage-button:hover {
            background: #f8fafc;
        }

        .manage-button svg {
            width: 12px;
            height: 12px;
            color: #64748b;
        }

        .empty-message {
            text-align: center;
            padding: 45px 10px;
            color: #888;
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
            <a href="{{ route('guru.dashboard') }}">Dashboard</a>
            <a href="{{ route('guru.classes.index') }}" class="active">Kelas</a>
            <a href="{{ url('/guru/materials') }}">Materi</a>
            <a href="{{ url('/guru/assignments') }}">Tugas</a>
            <a href="{{ url('/guru/grades') }}">Penilaian</a>
            <a href="{{ url('/guru/users') }}">Pengguna</a>
            <a href="{{ url('/guru/settings') }}">Pengaturan</a>
        </nav>

        <x-logout-button />
    </aside>

    <main class="main">

        <div class="header">
            <h1>Kelas</h1>

            <button type="button" class="add-button"
                    onclick="alert('Penambahan kelas dikelola oleh Admin.')">
                <span style="font-size:15px; font-weight:bold;">＋</span>
                Tambah Kelas
            </button>
        </div>

        <div class="search-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                <circle cx="11" cy="11" r="8"/>
                <path d="m21 21-4.35-4.35"/>
            </svg>

            <input type="text" id="searchClass" placeholder="Cari kelas....">
        </div>

        <section class="class-panel" id="classList">

            @forelse ($classes as $class)
                <div class="class-item">

                    <div class="class-icon">
                        {{ $class->level ?? 'XII' }}<br>
                        {{ $class->short_name ?? $class->name }}
                    </div>

                    <div class="class-info">
                        <h3>{{ $class->name }}</h3>
                        <p>
                            {{ $class->student_count ?? '32' }} Siswa - Wali Kelas: {{ $class->homeroom_teacher ?? 'Pak Tris' }}
                        </p>
                    </div>

                    <button type="button" class="manage-button"
                            onclick="alert('Fitur pengelolaan kelas akan kita lanjutkan.')">
                        Kelola
                        <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>

                </div>
            @empty
                <div class="class-item">
                    <div class="class-icon">XII<br>RPL 1</div>
                    <div class="class-info">
                        <h3>XII RPL 1</h3>
                        <p>32 Siswa - Wali Kelas: Pak Tris</p>
                    </div>
                    <button type="button" class="manage-button" onclick="alert('Kelola')">
                        Kelola <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                </div>
                <div class="class-item">
                    <div class="class-icon">XII<br>KL 1</div>
                    <div class="class-info">
                        <h3>XII KL 1</h3>
                        <p>34 Siswa - Wali Kelas: Pak Tris</p>
                    </div>
                    <button type="button" class="manage-button" onclick="alert('Kelola')">
                        Kelola <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                </div>
                <div class="class-item">
                    <div class="class-icon">XII<br>PH 2</div>
                    <div class="class-info">
                        <h3>XII PH 2</h3>
                        <p>33 Siswa - Wali Kelas: Pak Tris</p>
                    </div>
                    <button type="button" class="manage-button" onclick="alert('Kelola')">
                        Kelola <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                </div>
            @endforelse

        </section>

    </main>

    <script>
        const searchInput = document.getElementById('searchClass');

        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('.class-item').forEach(function (item) {
                item.style.display = item.textContent.toLowerCase().includes(keyword)
                    ? 'flex'
                    : 'none';
            });
        });
    </script>

</body>
</html>