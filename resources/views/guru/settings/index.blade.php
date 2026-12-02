<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - EduLearn</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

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

        /* Tambahan halaman Notifikasi */
        #notificationSettingsPanel {
            display: none;
        }

        #notificationSettingsPanel .notification-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        #notificationSettingsPanel .notification-row p {
            color: #64748b;
            font-size: 12px;
            margin-top: 6px;
        }

        #notificationSettingsPanel .notification-types {
            margin-top: 25px;
        }

        #notificationSettingsPanel .notification-types h3 {
            font-size: 15px;
            margin-bottom: 18px;
        }

        #notificationSettingsPanel .notification-option {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            cursor: pointer;
        }

        #notificationSettingsPanel input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: #1264f5;
        }

        #notificationSettingsPanel .notification-switch {
            width: 48px;
            height: 25px;
            accent-color: #1264f5;
            cursor: pointer;
        }


    #appearanceSettingsPanel {
        display: none;
        width: 100%;
    }

    #appearanceSettingsPanel .settings-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px;
        width: 100%;
        min-height: 370px;
    }

    #appearanceSettingsPanel h2 {
        font-size: 18px;
        font-weight: 600;
        color: #111827;
        margin-bottom: 25px;
    }

    #appearanceSettingsPanel .appearance-section {
        margin-top: 20px;
    }

    #appearanceSettingsPanel .appearance-section h3 {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 8px;
    }

    #appearanceSettingsPanel .appearance-description {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 25px;
    }

    #appearanceSettingsPanel .theme-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    #appearanceSettingsPanel .theme-option {
        display: block;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        padding: 15px;
        cursor: pointer;
        transition: 0.2s;
    }

    #appearanceSettingsPanel .theme-option:has(input:checked) {
        border: 2px solid #1765ed;
        background: #f0f6ff;
    }

    #appearanceSettingsPanel .theme-option input {
        width: 16px;
        height: 16px;
        accent-color: #1765ed;
        margin-right: 7px;
        cursor: pointer;
    }

    #appearanceSettingsPanel .theme-name {
        display: flex;
        align-items: center;
        font-size: 14px;
        font-weight: 600;
        color: #263449;
    }

    #appearanceSettingsPanel .theme-preview {
        height: 110px;
        width: 100%;
        border-radius: 7px;
        margin-top: 15px;
        padding: 10px;
        display: flex;
        gap: 7px;
        overflow: hidden;
    }

    #appearanceSettingsPanel .preview-sidebar {
        width: 25%;
        border-radius: 4px;
        flex-shrink: 0;
    }

    #appearanceSettingsPanel .preview-content {
        flex: 1;
        border-radius: 4px;
        padding: 9px;
    }

    #appearanceSettingsPanel .preview-line {
        height: 7px;
        border-radius: 5px;
        margin-bottom: 9px;
    }

    #appearanceSettingsPanel .light-preview {
        background: #f1f5f9;
    }

    #appearanceSettingsPanel .light-preview .preview-sidebar {
        background: #061735;
    }

    #appearanceSettingsPanel .light-preview .preview-content {
        background: #ffffff;
    }

    #appearanceSettingsPanel .light-preview .preview-line {
        background: #bfdbfe;
    }

    #appearanceSettingsPanel .dark-preview {
        background: #111827;
    }

    #appearanceSettingsPanel .dark-preview .preview-sidebar {
        background: #030712;
    }

    #appearanceSettingsPanel .dark-preview .preview-content {
        background: #1f2937;
    }

    #appearanceSettingsPanel .dark-preview .preview-line {
        background: #475569;
    }

    #appearanceSettingsPanel .auto-preview {
        background: linear-gradient(90deg, #f1f5f9 50%, #111827 50%);
    }

    #appearanceSettingsPanel .auto-preview .preview-sidebar {
        background: linear-gradient(90deg, #061735 50%, #030712 50%);
    }

    #appearanceSettingsPanel .auto-preview .preview-content {
        background: linear-gradient(90deg, #ffffff 50%, #1f2937 50%);
    }

    #appearanceSettingsPanel .auto-preview .preview-line {
        background: #94a3b8;
    }

    #appearanceSettingsPanel .save-area {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
    }

    #appearanceSettingsPanel .save-button {
        background: #1765ed;
        color: #ffffff;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    #appearanceSettingsPanel .save-button:hover {
        background: #0d50c5;
    }

    .settings-menu button {
        display: block;
        width: 100%;
        text-align: left;
        padding: 15px 18px;
        margin-bottom: 5px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: transparent;
        color: #263449;
        font-size: 14px;
        cursor: pointer;
        transition: 0.2s;
    }

    .settings-menu button.active {
        color: #1765ed;
        background: #ffffff;
        border: 1px solid #1765ed;
        border-bottom: 5px solid #1765ed;
        border-radius: 11px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        #appearanceSettingsPanel .theme-options {
            grid-template-columns: 1fr;
        }

        #appearanceSettingsPanel .settings-card {
            padding: 18px;
        }
    }

    /* TEMA GELAP EDULEARN */
    body.dark-mode {
        background: #111827;
        color: #f9fafb;
    }

    body.dark-mode .topbar {
        background: #1f2937;
        border-bottom-color: #374151;
    }

    body.dark-mode .hamburger,
    body.dark-mode .notification {
        color: #f9fafb;
    }

    body.dark-mode .profile-info strong {
        color: #f9fafb;
    }

    body.dark-mode .profile-info span,
    body.dark-mode .dropdown {
        color: #cbd5e1;
    }

    body.dark-mode .content {
        background: linear-gradient(
            180deg,
            #1e3a5f 0%,
            #17243a 35%,
            #111827 100%
        );
    }

    body.dark-mode .page-heading h1,
    body.dark-mode .page-heading p {
        color: #f9fafb;
    }

    body.dark-mode .settings-menu,
    body.dark-mode .settings-card,
    body.dark-mode #appearanceSettingsPanel .settings-card {
        background: #1f2937;
        border-color: #374151;
    }

    body.dark-mode .settings-menu button {
        color: #cbd5e1;
    }

    body.dark-mode .settings-menu button.active {
        background: #26364d;
        color: #60a5fa;
        border-color: #3b82f6;
    }

    body.dark-mode .settings-menu button:hover:not(.active) {
        background: #374151;
    }

    body.dark-mode .settings-card h2,
    body.dark-mode #appearanceSettingsPanel h2,
    body.dark-mode #appearanceSettingsPanel h3 {
        color: #f9fafb;
    }

    body.dark-mode .form-row label,
    body.dark-mode #appearanceSettingsPanel .appearance-description,
    body.dark-mode #notificationSettingsPanel .notification-row p {
        color: #cbd5e1;
    }

    body.dark-mode .form-row input[type="text"],
    body.dark-mode .form-row textarea {
        background: #111827;
        color: #f9fafb;
        border-color: #475569;
    }

    body.dark-mode #notificationSettingsPanel .notification-row {
        border-bottom-color: #374151;
    }

    body.dark-mode #notificationSettingsPanel .notification-types h3 {
        color: #f9fafb;
    }

    body.dark-mode #notificationSettingsPanel .notification-option {
        color: #e5e7eb;
    }

    body.dark-mode #appearanceSettingsPanel .theme-option {
        background: #111827;
        border-color: #475569;
    }

    body.dark-mode #appearanceSettingsPanel .theme-option:has(input:checked) {
        background: #26364d;
        border-color: #3b82f6;
    }

    body.dark-mode #appearanceSettingsPanel .theme-name {
        color: #f9fafb;
    }

    body.dark-mode .upload-button {
        background: #1f2937;
        border-color: #475569;
    }


    /* PENGATURAN BAHASA */

    #languageSettingsPanel {
        display: none;
        width: 100%;
    }

    #languageSettingsPanel .language-section {
        margin-top: 20px;
    }

    #languageSettingsPanel h3 {
        font-size: 16px;
        color: #1f2937;
        margin-bottom: 8px;
    }

    #languageSettingsPanel .language-description {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 25px;
    }

    #languageSettingsPanel .language-option {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px;
        margin-bottom: 14px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        cursor: pointer;
    }

    #languageSettingsPanel .language-option:has(input:checked) {
        border: 2px solid #1765ed;
        background: #f0f6ff;
    }

    #languageSettingsPanel input {
        width: 17px;
        height: 17px;
        accent-color: #1765ed;
    }

    #languageSettingsPanel .language-option span {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    #languageSettingsPanel .language-option strong {
        font-size: 14px;
        color: #263449;
    }

    #languageSettingsPanel .language-option small {
        font-size: 12px;
        color: #64748b;
    }

    body.dark-mode #languageSettingsPanel h3,
    body.dark-mode #languageSettingsPanel .language-option strong {
        color: #f9fafb;
    }

    body.dark-mode #languageSettingsPanel .language-description,
    body.dark-mode #languageSettingsPanel .language-option small {
        color: #cbd5e1;
    }

    body.dark-mode #languageSettingsPanel .language-option {
        background: #111827;
        border-color: #475569;
    }

    body.dark-mode #languageSettingsPanel .language-option:has(input:checked) {
        background: #26364d;
        border-color: #3b82f6;
    }

    /* PENGATURAN KEAMANAN */

    #securitySettingsPanel {
        display: none;
        width: 100%;
    }

    #securitySettingsPanel h3 {
        font-size: 16px;
        color: #1f2937;
        margin-bottom: 8px;
    }

    #securitySettingsPanel .language-description {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 25px;
    }

    #securitySettingsPanel input[type="password"] {
        width: 100%;
        height: 40px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        padding: 10px 14px;
        font-size: 13px;
    }

    #securitySettingsPanel input[type="password"]:focus {
        border-color: #1264f5;
        box-shadow: 0 0 0 2px rgba(18, 100, 245, 0.1);
    }

    body.dark-mode #securitySettingsPanel h3 {
        color: #f9fafb;
    }

    body.dark-mode #securitySettingsPanel .language-description {
        color: #cbd5e1;
    }

    body.dark-mode #securitySettingsPanel input[type="password"] {
        background: #111827;
        color: #f9fafb;
        border-color: #475569;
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
                <div class="notification" id="notificationBell" style="position: relative;">
                    <button type="button" id="bellBtn" style="background:none; border:none; cursor:pointer; position:relative; padding:5px;">
                        <x-lucide-bell style="width: 20px; height: 20px;" />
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

                    <!-- TAMBAHAN KONTEN NOTIFIKASI -->
                    <div id="notificationSettingsPanel">

                        <form id="notificationForm">

                            <div class="settings-card">

                                <h2>Pengaturan Notifikasi</h2>

                                <div class="notification-row">
                                    <div>
                                        <strong>Aktifkan Notifikasi</strong>
                                        <p>Terima pemberitahuan terbaru dari EduLearn.</p>
                                    </div>

                                    <input
                                        type="checkbox"
                                        class="notification-switch"
                                        id="notificationEnabled"
                                        checked
                                    >
                                </div>

                                <div class="notification-types">

                                    <h3>Jenis Notifikasi</h3>

                                    <label class="notification-option">
                                        <input type="checkbox" name="notif[]" value="tugas" checked>
                                        Notifikasi tugas baru
                                    </label>

                                    <label class="notification-option">
                                        <input type="checkbox" name="notif[]" value="materi" checked>
                                        Pengumuman materi
                                    </label>

                                    <label class="notification-option">
                                        <input type="checkbox" name="notif[]" value="deadline" checked>
                                        Pengingat tenggat waktu
                                    </label>

                                    <label class="notification-option">
                                        <input type="checkbox" name="notif[]" value="sistem" checked>
                                        Informasi sistem
                                    </label>

                                </div>

                            </div>

                            <div class="save-area">
                                <button type="submit" class="save-button">
                                    Simpan Perubahan
                                </button>
                            </div>

                        </form>

                    </div>
                    <!-- AKHIR TAMBAHAN NOTIFIKASI -->


                    <!-- TAMBAHAN PENGATURAN TAMPILAN -->

                    <div id="appearanceSettingsPanel">

                        <div class="settings-card">

                            <h2>Pengaturan Tampilan</h2>

                            <div class="appearance-section">

                                <h3>Tema Aplikasi</h3>

                                <p class="appearance-description">
                                    Pilih tema tampilan yang ingin digunakan pada aplikasi EduLearn.
                                </p>

                                <div class="theme-options">

                                    <!-- TEMA TERANG -->
                                    <label class="theme-option">

                                        <div class="theme-name">
                                            <input type="radio"
                                                name="appearance_theme"
                                                value="light"
                                                checked>
                                            Terang
                                        </div>

                                        <div class="theme-preview light-preview">
                                            <div class="preview-sidebar"></div>

                                            <div class="preview-content">
                                                <div class="preview-line"></div>
                                                <div class="preview-line"></div>
                                                <div class="preview-line"></div>
                                            </div>
                                        </div>

                                    </label>

                                    <!-- TEMA GELAP -->
                                    <label class="theme-option">

                                        <div class="theme-name">
                                            <input type="radio"
                                                name="appearance_theme"
                                                value="dark">
                                            Gelap
                                        </div>

                                        <div class="theme-preview dark-preview">
                                            <div class="preview-sidebar"></div>

                                            <div class="preview-content">
                                                <div class="preview-line"></div>
                                                <div class="preview-line"></div>
                                                <div class="preview-line"></div>
                                            </div>
                                        </div>

                                    </label>

                                    <!-- TEMA OTOMATIS -->
                                    <label class="theme-option">

                                        <div class="theme-name">
                                            <input type="radio"
                                                name="appearance_theme"
                                                value="auto">
                                            Otomatis
                                        </div>

                                        <div class="theme-preview auto-preview">
                                            <div class="preview-sidebar"></div>

                                            <div class="preview-content">
                                                <div class="preview-line"></div>
                                                <div class="preview-line"></div>
                                                <div class="preview-line"></div>
                                            </div>
                                        </div>

                                    </label>

                                </div>

                            </div>

                        </div>

                        <div class="save-area">
                            <button type="button"
                                    class="save-button"
                                    id="saveAppearance">
                                Simpan Perubahan
                            </button>
                        </div>

                    </div>

                    <!-- AKHIR TAMBAHAN PENGATURAN TAMPILAN -->

                    <!-- TAMBAHAN PENGATURAN BAHASA -->

                    <div id="languageSettingsPanel">

                        <div class="settings-card">

                            <h2>Pengaturan Bahasa</h2>

                            <div class="language-section">
                                <h3>Bahasa Aplikasi</h3>

                                <p class="language-description">
                                    Pilih bahasa yang ingin digunakan pada aplikasi EduLearn.
                                </p>

                                <label class="language-option">
                                    <input type="radio" name="app_language" value="id" checked>
                                    <span>
                                        <strong>Bahasa Indonesia</strong>
                                        <small>Gunakan bahasa Indonesia</small>
                                    </span>
                                </label>

                                <label class="language-option">
                                    <input type="radio" name="app_language" value="en">
                                    <span>
                                        <strong>English</strong>
                                        <small>Use English language</small>
                                    </span>
                                </label>

                            </div>

                        </div>

                        <div class="save-area">
                            <button type="button"
                                    class="save-button"
                                    id="saveLanguage">
                                Simpan Perubahan
                            </button>
                        </div>

                    </div>

                    <!-- AKHIR PENGATURAN BAHASA -->
                    <!-- PENGATURAN KEAMANAN -->

                    <div id="securitySettingsPanel" style="display: none;">

                        <div class="settings-card">

                            <h2>Pengaturan Keamanan</h2>

                            <div class="language-section">

                                <h3>Ubah Password</h3>

                                <p class="language-description">
                                    Perbarui password akun untuk menjaga keamanan akun EduLearn.
                                </p>

                                <div class="form-row">
                                    <label for="oldPassword">Password Lama</label>
                                    <input
                                        type="password"
                                        id="oldPassword"
                                        placeholder="Masukkan password lama"
                                    >
                                </div>

                                <div class="form-row">
                                    <label for="newPassword">Password Baru</label>
                                    <input
                                        type="password"
                                        id="newPassword"
                                        placeholder="Masukkan password baru"
                                    >
                                </div>

                                <div class="form-row">
                                    <label for="confirmPassword">Konfirmasi Password</label>
                                    <input
                                        type="password"
                                        id="confirmPassword"
                                        placeholder="Masukkan ulang password baru"
                                    >
                                </div>

                                <label class="notification-option">
                                    <input type="checkbox" id="showPassword">
                                    Tampilkan password
                                </label>

                            </div>

                        </div>

                        <div class="save-area">
                            <button
                                type="button"
                                class="save-button"
                                id="saveSecurity"
                            >
                                Simpan Perubahan
                            </button>
                        </div>

                    </div>

                    <!-- AKHIR PENGATURAN KEAMANAN -->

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

        // TAMBAHAN FUNGSI MENU NOTIFIKASI
        const settingsMenuButtons = document.querySelectorAll('.settings-menu button');

        const generalForm = document.querySelector('.settings-content > form');
        const notificationPanel = document.getElementById('notificationSettingsPanel');
        const appearancePanel = document.getElementById('appearanceSettingsPanel');

        const settingsPanels = {
            'Umum': generalForm,
            'Notifikasi': notificationPanel,
            'Tampilan': appearancePanel
        };

        settingsMenuButtons.forEach(button => {
            button.addEventListener('click', function () {

                const menuName = this.textContent.trim();

                settingsMenuButtons.forEach(item => {
                    item.classList.remove('active');
                });

                this.classList.add('active');

                Object.values(settingsPanels).forEach(panel => {
                    if (panel) panel.style.display = 'none';
                });

                if (settingsPanels[menuName]) {
                    settingsPanels[menuName].style.display =
                        menuName === 'Umum' ? 'block' : 'block';
                }
            });
        });


        // SIMPAN NOTIFIKASI

        document.getElementById('notificationForm').addEventListener('submit', function(event) {
            event.preventDefault();

            const notificationData = {
                enabled: document.getElementById('notificationEnabled').checked,
                types: Array.from(
                    document.querySelectorAll('input[name="notif[]"]:checked')
                ).map(item => item.value)
            };

            localStorage.setItem(
                'edulearn_notification_settings',
                JSON.stringify(notificationData)
            );

            alert('Pengaturan notifikasi berhasil disimpan!');
        });

        const savedNotification = localStorage.getItem('edulearn_notification_settings');

        if (savedNotification) {
            const data = JSON.parse(savedNotification);

            document.getElementById('notificationEnabled').checked = data.enabled;

            document.querySelectorAll('input[name="notif[]"]').forEach(item => {
                item.checked = data.types.includes(item.value);
            });
        }


        // SIMPAN TAMPILAN

        document.getElementById('saveAppearance').addEventListener('click', function () {

            const selectedTheme = document.querySelector(
                'input[name="appearance_theme"]:checked'
            ).value;

            localStorage.setItem('edulearn_appearance', selectedTheme);

            alert('Pengaturan tampilan berhasil disimpan!');
        });

        const savedAppearance = localStorage.getItem('edulearn_appearance');

        if (savedAppearance) {
            const selectedRadio = document.querySelector(
                'input[name="appearance_theme"][value="' + savedAppearance + '"]'
            );

            if (selectedRadio) {
                selectedRadio.checked = true;
            }
        }

        // MENGATUR TEMA APLIKASI EDULEARN

        const appearanceThemeRadios = document.querySelectorAll(
            'input[name="appearance_theme"]'
        );

        // Menerapkan tema
        function applyAppearanceTheme(theme) {
            if (theme === 'dark') {
                document.body.classList.add('dark-mode');
            } else if (theme === 'light') {
                document.body.classList.remove('dark-mode');
            } else if (theme === 'auto') {
                const systemDark = window.matchMedia(
                    '(prefers-color-scheme: dark)'
                ).matches;

                document.body.classList.toggle('dark-mode', systemDark);
            }
        }

        // Memilih tema
        appearanceThemeRadios.forEach(radio => {
            radio.addEventListener('change', function () {
                applyAppearanceTheme(this.value);
            });
        });

        // Tombol Simpan Perubahan
        document.getElementById('saveAppearance').addEventListener('click', function () {
            const selectedTheme = document.querySelector(
                'input[name="appearance_theme"]:checked'
            ).value;

            localStorage.setItem('edulearn_appearance', selectedTheme);

            applyAppearanceTheme(selectedTheme);

            alert('Pengaturan tampilan berhasil disimpan!');
        });

        // Memuat tema tersimpan saat halaman dibuka
        const currentSavedTheme = localStorage.getItem('edulearn_appearance') || 'light';

        const currentThemeRadio = document.querySelector(
            'input[name="appearance_theme"][value="' + currentSavedTheme + '"]'
        );

        if (currentThemeRadio) {
            currentThemeRadio.checked = true;
        }

        applyAppearanceTheme(currentSavedTheme);


        // PENGATURAN BAHASA

        const languagePanel = document.getElementById('languageSettingsPanel');
        const languageButtons = document.querySelectorAll('.settings-menu button');

        // Mengatur tampilan menu Bahasa
        languageButtons.forEach(button => {
            button.addEventListener('click', function () {

                languagePanel.style.display = 'none';

                if (this.textContent.trim() === 'Bahasa') {
                    languagePanel.style.display = 'block';
                }

            });
        });

        // Memuat bahasa tersimpan
        const savedLanguage = localStorage.getItem('edulearn_language') || 'id';

        const languageRadio = document.querySelector(
            'input[name="app_language"][value="' + savedLanguage + '"]'
        );

        if (languageRadio) {
            languageRadio.checked = true;
        }

        // Menyimpan bahasa
        document.getElementById('saveLanguage').addEventListener('click', function () {

            const selectedLanguage = document.querySelector(
                'input[name="app_language"]:checked'
            ).value;

            localStorage.setItem('edulearn_language', selectedLanguage);

            alert('Pengaturan bahasa berhasil disimpan!');
        });

        // MEMPERBAIKI NAVIGASI MENU PENGATURAN
        const allSettingsButtons = document.querySelectorAll('.settings-menu button');

        allSettingsButtons.forEach(button => {
            button.addEventListener('click', function () {

                const menuName = this.textContent.trim();

                allSettingsButtons.forEach(item => {
                    item.classList.remove('active');
                });

                this.classList.add('active');

                const panels = {
                    'Umum': document.querySelector('.settings-content > form'),
                    'Notifikasi': document.getElementById('notificationSettingsPanel'),
                    'Tampilan': document.getElementById('appearanceSettingsPanel'),
                    'Bahasa': document.getElementById('languageSettingsPanel'),
                    'Keamanan': document.getElementById('securitySettingsPanel')
                };


                Object.values(panels).forEach(panel => {
                    if (panel) {
                        panel.style.display = 'none';
                    }
                });

                if (panels[menuName]) {
                    panels[menuName].style.display = 'block';
                }

            });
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
        fetch('/notifications/data', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.unread_count > 0) {
                bellBadge.style.display = 'flex';
                bellBadge.textContent = data.unread_count > 9 ? '9+' : data.unread_count;
            } else {
                bellBadge.style.display = 'none';
            }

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
        if (!document.getElementById('notificationBell').contains(e.target)) {
            notifDropdown.style.display = 'none';
        }
    });

    notifList.addEventListener('click', (e) => {
        const item = e.target.closest('.notif-item');
        if (!item) return;

        const link = item.getAttribute('href');
        const id = item.dataset.id;

        if (item.style.background !== 'white') {
            item.style.background = 'white';
            fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            }).then(() => {
                loadNotifications();
                if (link && link !== '#') window.location.href = link;
            });
        } else {
            if (link && link !== '#') window.location.href = link;
        }
    });

    markAllBtn.addEventListener('click', () => {
        fetch('/notifications/read-all', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        }).then(() => loadNotifications());
    });

    loadNotifications();
</script>
</body>
</html>
