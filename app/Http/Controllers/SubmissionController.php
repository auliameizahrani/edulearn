<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\ClassStudent;
use App\Models\ClassSubject;
use App\Models\Submission;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    // Menampilkan daftar tugas siswa
    public function index()
    {
        $student = auth()->user();

        $classIds = ClassStudent::where('student_id', $student->id)
            ->pluck('class_id');

        $classSubjectIds = ClassSubject::whereIn('class_id', $classIds)
            ->pluck('id');

        $assignments = Assignment::with([
            'classSubject.classroom',
            'classSubject.subject',
            'submissions' => function ($query) use ($student) {
                $query->where('student_id', $student->id);
            }
        ])
            ->whereIn('class_subject_id', $classSubjectIds)
            ->where('status', 'published')
            ->latest()
            ->get();

        return view('siswa.assignments.index', compact('assignments'));
    }

    // Menampilkan detail tugas
    public function show(Assignment $assignment)
    {
        $this->authorizeAssignment($assignment);

        $submission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', auth()->id())
            ->first();

        return view('siswa.assignments.show', compact(
            'assignment',
            'submission'
        ));
    }

    // Mengumpulkan tugas
    public function store(Request $request, Assignment $assignment)
    {
        $this->authorizeAssignment($assignment);

        $validated = $request->validate([
            'answer_file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'answer_text' => 'nullable|string|max:50000',
        ]);

        $hasFile = $request->hasFile('answer_file');
        $hasText = !empty(trim($validated['answer_text'] ?? ''));

        if (!$hasFile && !$hasText) {
            return back()
                ->withErrors([
                    'answer_text' => 'Isi jawaban atau unggah file terlebih dahulu.'
                ])
                ->withInput();
        }

        $studentId = auth()->id();

        $submission = Submission::firstOrNew([
            'assignment_id' => $assignment->id,
            'student_id' => $studentId,
        ]);

        $oldFile = $submission->answer_file;
        $newFile = null;

        // Simpan file baru terlebih dahulu
        if ($hasFile) {
            $newFile = $request->file('answer_file')
                ->store('submissions', 'public');

            if (!$newFile) {
                return back()->withErrors([
                    'answer_file' => 'File gagal disimpan. Silakan coba lagi.'
                ]);
            }
        }

        // Tentukan status pengumpulan
        $status = ($assignment->deadline && now()->gt($assignment->deadline))
            ? 'terlambat'
            : 'terkumpul';

        try {
            DB::transaction(function () use (
                $submission,
                $assignment,
                $studentId,
                $newFile,
                $hasFile,
                $hasText,
                $validated,
                $status
            ) {
                $submission->fill([
                    'answer_file' => $hasFile
                        ? $newFile
                        : null,
                    'answer_text' => $hasText
                        ? $validated['answer_text']
                        : null,
                    'submitted_at' => now(),
                    'status' => $status,
                ]);

                $submission->save();

                // Nilai lama dihapus jika siswa mengumpulkan ulang
                Grade::where('submission_id', $submission->id)->delete();
            });
        } catch (\Throwable $e) {
            // Hapus file baru jika penyimpanan database gagal
            if ($newFile) {
                Storage::disk('public')->delete($newFile);
            }

            throw $e;
        }

        // Hapus file lama setelah data baru berhasil disimpan
        if ($oldFile && ($hasFile || $hasText)) {
            Storage::disk('public')->delete($oldFile);
        }

        return redirect()
            ->route('siswa.assignments.index')
            ->with('success', 'Tugas berhasil dikumpulkan.');
    }

    // Memeriksa apakah tugas termasuk kelas siswa
    private function authorizeAssignment(Assignment $assignment)
    {
        abort_unless(
            $assignment->status === 'published' &&
            ClassStudent::where('student_id', auth()->id())
                ->whereHas('classroom.classSubjects', function ($query) use ($assignment) {
                    $query->where('id', $assignment->class_subject_id);
                })
                ->exists(),
            403
        );
    }
}
