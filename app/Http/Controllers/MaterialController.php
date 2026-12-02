<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\ClassSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::with([
            'classSubject.classroom',
            'classSubject.subject'
        ])
            ->where('teacher_id', auth()->id())
            ->latest()
            ->get();

        return view('guru.materials.index', compact('materials'));
    }

    public function create()
    {
        $classSubjects = ClassSubject::with([
            'classroom',
            'subject'
        ])
            ->where('teacher_id', auth()->id())
            ->get();

        return view('guru.materials.create', compact('classSubjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => 'required|exists:class_subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:pdf,video,text',
        ]);

        if ($validated['type'] === 'pdf') {
            $request->validate([
                'file' => 'required|file|mimes:pdf|max:10240',
            ]);
        }

        if ($validated['type'] === 'video') {
            $request->validate([
                'file' => 'nullable|file|mimes:mp4,mov,webm|max:102400',
                'video_url' => 'nullable|url|max:2048',
            ]);

            if (!$request->hasFile('file') && !$request->filled('video_url')) {
                throw ValidationException::withMessages([
                    'file' => 'Pilih file video atau masukkan tautan video.',
                ]);
            }
        }

        if ($validated['type'] === 'text') {
            $request->validate([
                'text_file' => 'nullable|file|mimes:txt|max:10240',
                'content' => 'nullable|string',
            ]);

            if (!$request->hasFile('text_file') && !$request->filled('content')) {
                throw ValidationException::withMessages([
                    'text_file' => 'Pilih file TXT atau tuliskan isi materi.',
                ]);
            }
        }

        $classSubject = ClassSubject::where('id', $validated['class_subject_id'])
            ->where('teacher_id', auth()->id())
            ->firstOrFail();

        $filePath = null;
        $content = $request->input('content');
        $description = $validated['description'] ?? null;

        if ($validated['type'] === 'pdf' && $request->hasFile('file')) {
            $filePath = $request->file('file')->store('materials', 'public');
        }

        if ($validated['type'] === 'video') {
            if ($request->hasFile('file')) {
                $filePath = $request->file('file')->store('materials', 'public');
            } else {
                $description = $request->input('video_url');
            }
        }

        if ($validated['type'] === 'text' && $request->hasFile('text_file')) {
            $textFile = $request->file('text_file');

            $filePath = $textFile->store('materials', 'public');
            $content = file_get_contents($textFile->getRealPath());
        }

        Material::create([
            'class_subject_id' => $classSubject->id,
            'teacher_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $description,
            'type' => $validated['type'],
            'file_path' => $filePath,
            'content' => $content,
        ]);

        return redirect()
            ->route('guru.materials.index')
            ->with('success', 'Materi berhasil diunggah.');
    }

    public function edit(Material $material)
    {
        abort_unless($material->teacher_id === auth()->id(), 403);

        $classSubjects = ClassSubject::with([
            'classroom',
            'subject'
        ])
            ->where('teacher_id', auth()->id())
            ->get();

        return view('guru.materials.edit', compact(
            'material',
            'classSubjects'
        ));
    }

    public function update(Request $request, Material $material)
    {
        abort_unless($material->teacher_id === auth()->id(), 403);

        $validated = $request->validate([
            'class_subject_id' => 'required|exists:class_subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:pdf,video,text',
        ]);

        if ($validated['type'] === 'pdf') {
            $request->validate([
                'file' => 'nullable|file|mimes:pdf|max:10240',
            ]);

            if (!$request->hasFile('file') &&
                !($material->type === 'pdf' && $material->file_path)) {
                throw ValidationException::withMessages([
                    'file' => 'Silakan pilih file PDF.',
                ]);
            }
        }

        if ($validated['type'] === 'video') {
            $request->validate([
                'file' => 'nullable|file|mimes:mp4,mov,webm|max:102400',
                'video_url' => 'nullable|url|max:2048',
            ]);

            $hasOldVideo = $material->type === 'video' &&
                ($material->file_path || filter_var(
                    $material->description,
                    FILTER_VALIDATE_URL
                ));

            if (!$request->hasFile('file') &&
                !$request->filled('video_url') &&
                !$hasOldVideo) {
                throw ValidationException::withMessages([
                    'file' => 'Pilih file video atau masukkan tautan video.',
                ]);
            }
        }

        if ($validated['type'] === 'text') {
            $request->validate([
                'text_file' => 'nullable|file|mimes:txt|max:10240',
                'content' => 'nullable|string',
            ]);

            $hasOldText = $material->type === 'text' &&
                !empty($material->content);

            if (!$request->hasFile('text_file') &&
                !$request->filled('content') &&
                !$hasOldText) {
                throw ValidationException::withMessages([
                    'text_file' => 'Pilih file TXT atau tuliskan isi materi.',
                ]);
            }
        }

        $classSubject = ClassSubject::where('id', $validated['class_subject_id'])
            ->where('teacher_id', auth()->id())
            ->firstOrFail();

        $filePath = $material->file_path;
        $content = $material->content;
        $description = $validated['description'] ?? null;

        $newFile = null;

        if ($validated['type'] === 'pdf' && $request->hasFile('file')) {
            $newFile = $request->file('file');
        }

        if ($validated['type'] === 'video') {
            if ($request->hasFile('file')) {
                $newFile = $request->file('file');
            } elseif ($request->filled('video_url')) {
                $description = $request->input('video_url');
                $filePath = null;
            }
        }

        if ($validated['type'] === 'text') {
            if ($request->hasFile('text_file')) {
                $newFile = $request->file('text_file');
                $content = file_get_contents($newFile->getRealPath());
            } elseif ($request->filled('content')) {
                $content = $request->input('content');
                $filePath = null;
            }
        } else {
            $content = null;
        }

        if ($newFile) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }

            $filePath = $newFile->store('materials', 'public');
        } elseif ($validated['type'] !== $material->type) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }

            $filePath = null;
        }

        if ($validated['type'] === 'video' && !$request->filled('video_url') && !$newFile) {
            $description = $material->description;
        }

        $material->update([
            'class_subject_id' => $classSubject->id,
            'title' => $validated['title'],
            'description' => $description,
            'type' => $validated['type'],
            'file_path' => $filePath,
            'content' => $content,
        ]);

        return redirect()
            ->route('guru.materials.index')
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        abort_unless($material->teacher_id === auth()->id(), 403);

        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return redirect()
            ->route('guru.materials.index')
            ->with('success', 'Materi berhasil dihapus.');
    }

    public function download(Material $material)
    {
        // Cek pemilik materi
        if ($material->teacher_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke materi ini.');
        }

        // Cek file_path ada di database
        if (!$material->file_path) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        // Bangun path fisik LANGSUNG pakai helper global
        // (storage_path() return string → VS Code tidak protes)
        $path = storage_path('app/public/' . $material->file_path);

        // Cek file fisik benar-benar ada
        if (!file_exists($path)) {
            return back()->with('error', 'File fisik tidak ditemukan di server. Jalankan: php artisan storage:link');
        }

        // Nama file saat didownload
        $filename = $material->title . '.' . pathinfo($material->file_path, PATHINFO_EXTENSION);

        // Download pakai response()->download() (return type jelas)
        return response()->download($path, $filename);
}
}
