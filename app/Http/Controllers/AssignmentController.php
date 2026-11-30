<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\ClassSubject;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    // Menampilkan daftar tugas guru
    public function index()
    {
        $assignments = Assignment::with([
            'classSubject.classroom',
            'classSubject.subject'
        ])
        ->where('teacher_id', auth()->id())
        ->latest()
        ->get();

        return view('guru.assignments.index', compact('assignments'));
    }

    // Menampilkan form tambah tugas
    public function create()
    {
        $classSubjects = ClassSubject::with([
            'classroom',
            'subject'
        ])
        ->where('teacher_id', auth()->id())
        ->get();

        return view('guru.assignments.create', compact('classSubjects'));
    }

    // Menyimpan tugas baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_subject_id' => 'required|exists:class_subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date|after:now',
            'status' => 'required|in:draft,published',
        ]);

        $classSubject = ClassSubject::where('id', $validated['class_subject_id'])
            ->where('teacher_id', auth()->id())
            ->firstOrFail();

        $validated['teacher_id'] = auth()->id();

        Assignment::create($validated);

        return redirect()
            ->route('guru.assignments.index')
            ->with('success', 'Tugas berhasil dibuat.');
    }

    // Menampilkan form edit tugas
    public function edit(Assignment $assignment)
    {
        abort_unless($assignment->teacher_id === auth()->id(), 403);

        $classSubjects = ClassSubject::with([
            'classroom',
            'subject'
        ])
        ->where('teacher_id', auth()->id())
        ->get();

        return view('guru.assignments.edit', compact(
            'assignment',
            'classSubjects'
        ));
    }

    // Memperbarui tugas
    public function update(Request $request, Assignment $assignment)
    {
        abort_unless($assignment->teacher_id === auth()->id(), 403);

        $validated = $request->validate([
            'class_subject_id' => 'required|exists:class_subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date|after:now',
            'status' => 'required|in:draft,published',
        ]);

        ClassSubject::where('id', $validated['class_subject_id'])
            ->where('teacher_id', auth()->id())
            ->firstOrFail();

        $assignment->update($validated);

        return redirect()
            ->route('guru.assignments.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    // Menghapus tugas
    public function destroy(Assignment $assignment)
    {
        abort_unless($assignment->teacher_id === auth()->id(), 403);

        $assignment->delete();

        return redirect()
            ->route('guru.assignments.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
