<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Submission;
use App\Models\ClassSubject;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    // Menampilkan daftar pengumpulan tugas dan nilai siswa
    public function index(Request $request)
    {
        $teacherId = auth()->id();

        // Mengambil kelas dan mata pelajaran yang diajar guru
        $classSubjects = ClassSubject::with([
            'classroom',
            'subject'
        ])
            ->where('teacher_id', $teacherId)
            ->get();

        // Mengambil pengumpulan tugas milik guru yang sedang login
        $query = Submission::with([
            'student',
            'assignment.classSubject.classroom',
            'assignment.classSubject.subject',
            'grade'
        ])
            ->whereHas('assignment', function ($query) use ($teacherId) {
                $query->where('teacher_id', $teacherId);
            })
            ->whereIn('status', ['terkumpul', 'terlambat']);

        // Filter berdasarkan kelas
        if ($request->filled('class_id')) {
            $query->whereHas('assignment.classSubject', function ($query) use ($request) {
                $query->where('class_id', $request->class_id);
            });
        }

        // Filter berdasarkan mata pelajaran
        if ($request->filled('subject_id')) {
            $query->whereHas('assignment.classSubject', function ($query) use ($request) {
                $query->where('subject_id', $request->subject_id);
            });
        }

        $submissions = $query
            ->latest()
            ->get();

        return view('guru.grades.index', compact(
            'submissions',
            'classSubjects'
        ));
    }

    // Menampilkan form penilaian
    public function create(Submission $submission)
    {
        $this->authorizeSubmission($submission);

        return view('guru.grades.create', compact('submission'));
    }

    // Menyimpan nilai siswa
    public function store(Request $request, Submission $submission)
    {
        $this->authorizeSubmission($submission);

        $validated = $request->validate([
            'score' => 'required|numeric|min:0|max:100',
            'predicate' => 'nullable|string|max:10',
            'feedback' => 'nullable|string',
        ]);

        Grade::updateOrCreate(
            [
                'submission_id' => $submission->id,
            ],
            [
                'teacher_id' => auth()->id(),
                'score' => $validated['score'],
                'predicate' => $validated['predicate'] ?? null,
                'feedback' => $validated['feedback'] ?? null,
                'graded_at' => now(),
            ]
        );

        return redirect()
            ->route('guru.grades.index')
            ->with('success', 'Nilai berhasil disimpan.');
    }

    // Menampilkan form edit nilai
    public function edit(Submission $submission)
    {
        $this->authorizeSubmission($submission);

        $grade = $submission->grade;

        return view('guru.grades.edit', compact(
            'submission',
            'grade'
        ));
    }

    // Memperbarui nilai siswa
    public function update(Request $request, Submission $submission)
    {
        return $this->store($request, $submission);
    }

    // Memeriksa kepemilikan tugas dan status pengumpulan
    private function authorizeSubmission(Submission $submission)
    {
        abort_unless(
            $submission->assignment &&
            $submission->assignment->teacher_id === auth()->id(),
            403,
            'Kamu tidak memiliki akses untuk menilai tugas ini.'
        );

        abort_unless(
            in_array($submission->status, ['terkumpul', 'terlambat']),
            403,
            'Tugas belum dikumpulkan oleh siswa.'
        );
    }
}
