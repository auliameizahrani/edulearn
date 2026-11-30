<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - EduLearn</title>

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
            z-index: 100;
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
            line-height: 1;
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

        .profile-info {
            display: flex;
            flex-direction: column;
        }

        .profile-info strong {
            font-size: 13px;
            font-weight: 600;
            color: #111;
        }

        .profile-info span {
            font-size: 10px;
            color: #777;
        }

        .dropdown {
            font-size: 11px;
            color: #666;
            margin-left: 4px;
        }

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

        .page-heading h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #111;
        }

        .page-heading p {
            font-size: 13px;
            color: #222;
        }

        .settings-layout {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 24px;
            align-items: start;
            margin-top: 24px;
        }

        .settings-menu {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .settings-menu button {
            width: 100%;
            height: 44px;
            border: none;
            background: transparent;
            text-align: left;
            padding-left: 16px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border-radius: 8px;
            color: #334155;
            transition: .2s;
        }

        .settings-menu button.active {
            background: white;
            color: #1264f5;
            border: 1px solid #1264f5;
            box-shadow: 3px 4px 0px #1264f5;
            font-weight: 600;
        }

        .settings-menu button:hover:not(.active) {
            background: #f8fafc;
        }

        .settings-content {
            min-width: 0;
        }

        .settings-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .settings-card h2 {
            font-size: 16px;
            font-weight: 600;
            color: #111;
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 160px minmax(0, 1fr);
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .form-row label {
            font-size: 13px;
            color: #475569;
            font-weight: 500;
        }

        .form-row input[type="text"],
        .form-row textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            padding: 10px 14px;
            font-size: 13px;
            color: #333;
            background: white;
            transition: .2s;
        }

        .form-row input[type="text"] {
            height: 40px;
        }

        .form-row textarea {
            height: 75px;
            resize: none;
        }

        .form-row input:focus,
        .form-row textarea:focus {
            border-color: #1264f5;
            box-shadow: 0 0 0 2px rgba(18, 100, 245, 0.1);
        }

        .logo-upload-area {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .logo-preview {
            width: 72px;
            height: 72px;
            border-radius: 10px;
            background: #e0f2fe;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid #bae6fd;
        }

        .logo-preview svg {
            width: 50px;
            height: 40px;
        }

        .logo-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .upload-button {
            height: 36px;
            padding: 0 16px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: white;
            color: #1264f5;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: .2s;
        }

        .upload-button:hover {
            background: #f8fafc;
        }

        .file-input {
            display: none;
        }

        .save-area {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .save-button {
            height: 36px;
            padding: 0 16px;
            border: none;
            border-radius: 6px;
            background: #1264f5;
            color: white;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: .2s;
        }

        .save-button:hover {
            background: #0753d8;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 65px;
            }

            .logo span,
            .menu a span,
            .logout span,
            .profile-info,
            .dropdown {
                display: none;
            }

            .logo {
                padding: 0;
                justify-content: center;
            }

            .menu a {
                justify-content: center;
                padding: 0;
            }

            .logout {
                justify-content: center;
                padding: 0 0 20px;
            }

            .main {
                margin-left: 65px;
            }

            .content {
                padding: 16px;
            }

            .settings-layout {
                grid-template-columns: 1fr;
            }

            .settings-menu {
                flex-direction: row;
                overflow-x: auto;
            }

            .settings-menu button {
                min-width: 100px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 6px;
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
            <a href="{{ route('guru.dashboard') }}"><span>Dashboard</span></a>
            <a href="{{ route('guru.classes.index') }}"><span>Kelas</span></a>
            <a href="{{ route('guru.materials.index') }}"><span>Materi</span></a>
            <a href="{{ route('guru.assignments.index') }}"><span>Tugas</span></a>
            <a href="{{ route('guru.grades.index') }}"><span>Penilaian</span></a>
            <a href="{{ route('guru.users.index') }}"><span>Pengguna</span></a>
            <a href="#" class="active"><span>Pengaturan</span></a>
        </nav>

        <x-logout-button />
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
                    <div class="avatar">👨🏻‍🏫</div>
                    <div class="profile-info">
                        <strong>{{ Auth::user()->name }}</strong>
                        <span>Guru</span>
                    </div>
                    <span class="dropdown">⌄</span>
                </div>
            </div>
        </header>

        <section class="content">

            <div class="page-heading">
                <h1>Pengaturan</h1>
                <p>Atur konfigurasi aplikasi EduLearn sesuai kebutuhan.</p>
            </div>

            <div class="settings-layout">

                <div class="settings-menu">
                    <button type="button" class="active">Umum</button>
                    <button type="button">Notifikasi</button>
                    <button type="button">Tampilan</button>
                    <button type="button">Bahasa</button>
                    <button type="button">Keamanan</button>
                </div>

                <div class="settings-content">

                    <form onsubmit="event.preventDefault(); alert('Pengaturan belum dihubungkan ke backend.');">

                        <div class="settings-card">
                            <h2>Informasi Aplikasi</h2>

                            <div class="form-row">
                                <label for="app_name">Nama Aplikasi</label>
                                <input
                                    type="text"
                                    id="app_name"
                                    name="app_name"
                                    value="EduLearn"
                                >
                            </div>

                            <div class="form-row">
                                <label for="description">Deskripsi Singkat</label>
                                <textarea
                                    id="description"
                                    name="description"
                                >Learning Management System untuk mendukung proses pembelajaran.</textarea>
                            </div>

                            <div class="form-row logo-row">
                                <label>Logo Aplikasi</label>

                                <div class="logo-upload-area">
                                    <div class="logo-preview" id="logoPreview">
                                        <svg viewBox="0 0 100 75" fill="none">
                                            <path d="M2 22L50 4L98 22L50 40L2 22Z" fill="#0284c7"/>
                                            <path d="M20 30V47Q50 68 80 47V30L50 42L20 30Z" fill="#0284c7"/>
                                            <path d="M91 24V52" stroke="#0284c7" stroke-width="3"/>
                                            <circle cx="91" cy="56" r="3" fill="#0284c7"/>
                                        </svg>
                                    </div>

                                    <input
                                        type="file"
                                        id="logoInput"
                                        class="file-input"
                                        accept="image/*"
                                    >

                                    <button
                                        type="button"
                                        class="upload-button"
                                        onclick="document.getElementById('logoInput').click()"
                                    >
                                        Ubah Logo
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="save-area">
                            <button type="submit" class="save-button">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </section>
    </main>

    <script>
        document.getElementById('logoInput').addEventListener('change', function(event) {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    document.getElementById('logoPreview').innerHTML =
                        '<img src="' + e.target.result + '" alt="Logo Aplikasi">';
                };

                reader.readAsDataURL(file);
            }
        });
    </script>

</body>
</html>