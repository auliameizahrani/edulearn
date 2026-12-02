<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Materi - EduLearn</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #6097f8, #a9c9ff 55%, #fff);
            min-height: 100vh;
            color: #07152d;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 190px;
            height: 100vh;
            background: #00102e;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .logo {
            height: 57px;
            display: flex;
            align-items: center;
            padding: 0 17px;
            gap: 7px;
            color: white;
            font-size: 20px;
            font-weight: 700;
            white-space: nowrap;
        }

        .logo svg {
            width: 46px;
            height: 43px;
            flex-shrink: 0;
        }

        .menu {
            padding-top: 14px;
            flex: 1;
        }

        .menu a {
            height: 43px;
            display: flex;
            align-items: center;
            padding: 0 38px;
            margin: 0 2px 7px;
            color: #e8edf7;
            text-decoration: none;
            font-size: 15px;
            white-space: nowrap;
        }

        .menu a:hover { background: #102b50; }
        .menu a.active { background: #1261f5; color: white; }

        .logout { padding: 0 28px 17px; }

        .logout button {
            background: none;
            border: none;
            color: white;
            font-family: inherit;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .main {
            margin-left: 190px;
            min-height: 100vh;
            padding: 23px 22px 40px;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .back-link {
            color: #075cf0;
            text-decoration: none;
            font-size: 14px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            margin: 0;
            color: #050d1c;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 28px;
            max-width: 850px;
            margin: 0 auto;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .form-group { margin-bottom: 21px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid #dce2eb;
            border-radius: 7px;
            padding: 11px 12px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #1261f5;
            box-shadow: 0 0 0 3px rgba(18,97,245,.1);
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .upload-area {
            border: 1.5px dashed #a9bfdc;
            border-radius: 9px;
            padding: 24px;
            text-align: center;
            background: #f8fbff;
        }

        .upload-area input {
            max-width: 100%;
            font-size: 13px;
        }

        .upload-hint {
            color: #7b8494;
            font-size: 12px;
            margin-top: 9px;
        }

        .type-section { display: none; }
        .type-section.show { display: block; }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
        }

        .btn-cancel {
            background: #edf1f7;
            color: #344054;
            border: none;
            border-radius: 7px;
            padding: 10px 18px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-submit {
            background: #1261f5;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 10px 20px;
            font-size: 13px;
        }

        .btn-submit:hover { background: #064dcc; }

        .error-text {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }

        @media(max-width:760px) {
            .sidebar { width: 65px; }
            .logo { justify-content: center; padding: 0; }
            .logo span { display: none; }
            .menu a { justify-content: center; padding: 0; font-size: 0; }
            .logout {
                padding: 0 0 17px;
                display: flex;
                justify-content: center;
            }
            .logout button span { display: none; }
            .main {
                margin-left: 65px;
                padding: 20px 14px;
            }
            .page-title { font-size: 21px; }
            .form-card { padding: 20px 16px; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">
        <svg viewBox="0 0 60 50" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2 15L30 4L58 15L30 27L2 15Z" fill="white"/>
            <path d="M12 20V31C22 41 38 41 48 31V20L30 28L12 20Z" fill="white"/>
            <path d="M56 17V34" stroke="white" stroke-width="2"/>
            <circle cx="56" cy="36" r="2.5" fill="white"/>
        </svg>
        <span>EduLearn</span>
    </div>

    <nav class="menu">
        <a href="{{ url('/guru/dashboard') }}">Dashboard</a>
        <a href="{{ route('guru.classes.index') }}">Kelas</a>
        <a href="{{ route('guru.materials.index') }}" class="active">Materi</a>
        <a href="{{ url('/guru/assignments') }}">Tugas</a>
        <a href="{{ url('/guru/grades') }}">Penilaian</a>
        <a href="{{ url('/guru/users') }}">Pengguna</a>
        <a href="{{ url('/guru/settings') }}">Pengaturan</a>
    </nav>

    <x-logout-button />
</aside>

<main class="main">

    <div class="page-header">
        <a href="{{ route('guru.materials.index') }}" class="back-link">
            ← Kembali
        </a>
        <h1 class="page-title">Upload Materi</h1>
    </div>

    <div class="form-card">

        <form action="{{ route('guru.materials.store') }}"
                method="POST"
                enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label class="form-label">Kelas</label>

                <select id="classSelect" class="form-select" required>
                    <option value="">Pilih kelas...</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Mata Pelajaran</label>

                <select name="class_subject_id" id="subjectSelect" class="form-select" required disabled>
                    <option value="">Pilih kelas terlebih dahulu...</option>
                </select>

                @error('class_subject_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Judul Materi</label>

                <input type="text"
                        name="title"
                        class="form-control"
                        placeholder="Masukkan judul materi"
                        value="{{ old('title') }}"
                        required>

                @error('title')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Jenis Materi</label>

                <select name="type" id="materialType" class="form-select" required>
                    <option value="">Pilih jenis materi</option>
                    <option value="pdf" {{ old('type') === 'pdf' ? 'selected' : '' }}>PDF</option>
                    <option value="video" {{ old('type') === 'video' ? 'selected' : '' }}>Video</option>
                    <option value="text" {{ old('type') === 'text' ? 'selected' : '' }}>Teks</option>
                </select>

                @error('type')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group type-section" id="fileSection">
                <label class="form-label" id="fileLabel">Pilih File</label>

                <div class="upload-area">
                    <input type="file"
                            name="file"
                            id="materialFile"
                            class="form-control"
                            accept=".pdf,application/pdf">

                    <div class="upload-hint" id="fileHint">
                        Pilih file dari komputer.
                    </div>
                </div>

                @error('file')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group type-section" id="textFileSection">
                <label class="form-label">Upload File Teks (.txt)</label>

                <div class="upload-area">
                    <input type="file"
                            name="text_file"
                            id="textFile"
                            class="form-control"
                            accept=".txt,text/plain">

                    <div class="upload-hint">
                        Pilih file TXT dari komputer.
                    </div>
                </div>

                @error('text_file')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group type-section" id="videoUrlSection">
                <label class="form-label">Atau Tautan Video</label>

                <input type="url"
                        name="video_url"
                        class="form-control"
                        placeholder="https://..."
                        value="{{ old('video_url') }}">

                @error('video_url')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group type-section" id="contentSection">
                <label class="form-label">Atau Tulis Isi Materi</label>

                <textarea name="content"
                            class="form-control"
                            placeholder="Tuliskan isi materi pembelajaran...">{{ old('content') }}</textarea>

                @error('content')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi (Opsional)</label>

                <textarea name="description"
                            class="form-control"
                            placeholder="Tambahkan deskripsi materi...">{{ old('description') }}</textarea>

                @error('description')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('guru.materials.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-submit">
                    Simpan Materi
                </button>
            </div>

        </form>
    </div>
</main>

<script>
    const typeSelect = document.getElementById('materialType');

    const fileSection = document.getElementById('fileSection');
    const textFileSection = document.getElementById('textFileSection');
    const videoUrlSection = document.getElementById('videoUrlSection');
    const contentSection = document.getElementById('contentSection');

    const materialFile = document.getElementById('materialFile');
    const textFile = document.getElementById('textFile');

    const fileLabel = document.getElementById('fileLabel');
    const fileHint = document.getElementById('fileHint');

    function updateForm() {
        fileSection.classList.remove('show');
        textFileSection.classList.remove('show');
        videoUrlSection.classList.remove('show');
        contentSection.classList.remove('show');

        materialFile.value = '';
        textFile.value = '';

        materialFile.required = false;
        textFile.required = false;

        if (typeSelect.value === 'pdf') {
            fileSection.classList.add('show');

            materialFile.accept = '.pdf,application/pdf';
            materialFile.required = true;

            fileLabel.textContent = 'Pilih File PDF';
            fileHint.textContent = 'Format PDF, maksimal 10 MB.';
        }

        else if (typeSelect.value === 'video') {
            fileSection.classList.add('show');
            videoUrlSection.classList.add('show');

            materialFile.accept =
                '.mp4,.mov,.webm,video/mp4,video/quicktime,video/webm';

            fileLabel.textContent = 'Pilih File Video';
            fileHint.textContent =
                'Format MP4, MOV, atau WEBM. Maksimal 100 MB. Bisa juga menggunakan tautan video.';
        }

        else if (typeSelect.value === 'text') {
            textFileSection.classList.add('show');
            contentSection.classList.add('show');
        }
    }

    typeSelect.addEventListener('change', updateForm);
    updateForm();
</script>
@php
    $classSubjectsJson = $classSubjects->map(function ($cs) {
        return [
            'id'          => $cs->id,
            'classId'     => $cs->class_id,
            'className'   => $cs->classroom->name ?? 'Kelas',
            'subjectName' => $cs->subject->name ?? 'Mata Pelajaran',
        ];
    })->values()->all();

    $oldSelectedJson = old('class_subject_id');
@endphp

<script>
    const classSubjectsData = @json($classSubjectsJson);

    const classSelect   = document.getElementById('classSelect');
    const subjectSelect = document.getElementById('subjectSelect');
    const oldSelected   = @json($oldSelectedJson);

    function buildClassOptions() {
        const unique = {};
        classSubjectsData.forEach(cs => {
            if (!unique[cs.classId]) unique[cs.classId] = cs.className;
        });
        Object.entries(unique).forEach(([classId, name]) => {
            const opt = document.createElement('option');
            opt.value = classId;
            opt.textContent = name;
            classSelect.appendChild(opt);
        });
    }

    function buildSubjectOptions(selectedClassId) {
        subjectSelect.innerHTML = '<option value="">Pilih mata pelajaran...</option>';

        if (!selectedClassId) {
            subjectSelect.disabled = true;
            return;
        }

        classSubjectsData
            .filter(cs => String(cs.classId) === String(selectedClassId))
            .forEach(cs => {
                const opt = document.createElement('option');
                opt.value = cs.id;
                opt.textContent = cs.subjectName;
                subjectSelect.appendChild(opt);
            });

        subjectSelect.disabled = false;
    }

    classSelect.addEventListener('change', () => {
        buildSubjectOptions(classSelect.value);
    });

    buildClassOptions();

    if (oldSelected) {
        const match = classSubjectsData.find(cs => String(cs.id) === String(oldSelected));
        if (match) {
            classSelect.value = match.classId;
            buildSubjectOptions(match.classId);
            subjectSelect.value = match.id;
        }
    }
</script>

</body>
</html>
