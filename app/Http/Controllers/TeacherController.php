<?php

namespace App\Http\Controllers;

use App\Models\ClassSubject;
use App\Models\ClassStudent;
use App\Models\Material;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    // ==========================================
    // DASHBOARD GURU
    // ==========================================

    public function index()
    {
        $teacher = auth()->user();

        // Statistik kelas
        $totalClasses = ClassSubject::where('teacher_id', $teacher->id)
            ->distinct('class_id')
            ->count('class_id');

        // Statistik tugas aktif
        $activeAssignments = Assignment::where('teacher_id', $teacher->id)
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('deadline')
                    ->orWhere('deadline', '>=', now());
            })
            ->count();

        // Statistik pengumpulan siswa
        $totalSubmissions = Submission::whereHas('assignment', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->count();

        // Statistik tugas yang belum dinilai
        $ungradedSubmissions = DB::table('submissions')
            ->join('assignments', 'submissions.assignment_id', '=', 'assignments.id')
            ->leftJoin('grades', 'submissions.id', '=', 'grades.submission_id')
            ->where('assignments.teacher_id', $teacher->id)
            ->whereNull('grades.id')
            ->whereIn('submissions.status', ['terkumpul', 'terlambat'])
            ->count();

        // Daftar kelas dan mata pelajaran guru
        $classSubjects = ClassSubject::with([
            'classroom',
            'subject'
        ])
            ->where('teacher_id', $teacher->id)
            ->get();

        // Jadwal mengajar
        $schedules = Schedule::with([
            'classSubject.classroom',
            'classSubject.subject'
        ])
            ->whereHas('classSubject', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->orderByRaw("FIELD(day, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu')")
            ->orderBy('start_time')
            ->get();

        // Aktivitas materi terbaru
        $recentMaterials = Material::with([
            'classSubject.classroom'
        ])
            ->where('teacher_id', $teacher->id)
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($material) {
                return [
                    'title' => 'Materi Baru: ' . $material->title,
                    'description' => 'Diunggah pada kelas ' .
                        ($material->classSubject?->classroom?->name ?? '-'),
                    'type' => 'material',
                    'created_at' => $material->created_at,
                ];
            });

        // Aktivitas tugas terbaru
        $recentAssignments = Assignment::with([
            'classSubject.classroom'
        ])
            ->where('teacher_id', $teacher->id)
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($assignment) {
                return [
                    'title' => 'Tugas Baru: ' . $assignment->title,
                    'description' => 'Dibuat untuk kelas ' .
                        ($assignment->classSubject?->classroom?->name ?? '-'),
                    'type' => 'assignment',
                    'created_at' => $assignment->created_at,
                ];
            });

        // Aktivitas pengumpulan terbaru
        $recentSubmissions = Submission::with([
            'assignment',
            'student'
        ])
            ->whereHas('assignment', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->latest('created_at')
            ->take(4)
            ->get()
            ->map(function ($submission) {
                return [
                    'title' => 'Pengumpulan: ' .
                        ($submission->assignment?->title ?? 'Tugas'),
                    'description' => 'Dikumpulkan oleh ' .
                        ($submission->student?->name ?? 'Siswa'),
                    'type' => 'submission',
                    'created_at' => $submission->created_at,
                ];
            });

        // Menggabungkan semua aktivitas
        $recentActivities = $recentMaterials
            ->concat($recentAssignments)
            ->concat($recentSubmissions)
            ->sortByDesc('created_at')
            ->take(4)
            ->values();

        return view('guru.dashboard', compact(
            'teacher',
            'totalClasses',
            'activeAssignments',
            'totalSubmissions',
            'ungradedSubmissions',
            'classSubjects',
            'schedules',
            'recentActivities'
        ));
    }


    // ==========================================
    // DAFTAR KELAS GURU
    // ==========================================

    public function classes()
    {
        $teacher = auth()->user();

        // Ambil kelas yang memiliki mata pelajaran
        // yang diajarkan oleh guru yang sedang login.
        $classSubjects = ClassSubject::with([
            'classroom',
            'teacher',
            'subject'
        ])
            ->where('teacher_id', $teacher->id)
            ->get()
            ->unique('class_id');

        // Siapkan data kelas
        $classes = $classSubjects
            ->filter(function ($item) {
                return $item->classroom !== null;
            })
            ->map(function ($item) {
                $class = $item->classroom;

                // Hitung jumlah siswa dalam kelas
                $class->student_count = ClassStudent::where(
                    'class_id',
                    $class->id
                )->count();

                // Nama guru pengajar
                $class->homeroom_teacher = $item->teacher?->name ?? '-';

                return $class;
            })
            ->values();

        return view('guru.classes.index', compact('classes'));
    }
}
