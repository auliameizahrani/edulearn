<?php

namespace App\Http\Controllers;

use App\Models\ClassStudent;
use App\Models\ClassSubject;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\Submission;
use App\Models\Schedule;

class StudentController extends Controller
{
    public function index()
    {
        $student = auth()->user();

        // Mengambil ID kelas yang diikuti siswa
        $classIds = ClassStudent::where('student_id', $student->id)
            ->pluck('class_id');

        // Menghitung jumlah kelas
        $totalClasses = $classIds->count();

        // Mengambil mata pelajaran siswa
        $classSubjects = ClassSubject::with([
            'classroom',
            'subject',
            'teacher'
        ])
            ->whereIn('class_id', $classIds)
            ->get();

        $classSubjectIds = $classSubjects->pluck('id');

        // Menghitung jumlah mata pelajaran
        $totalSubjects = $classSubjects->count();

        // Mengambil materi terbaru
        $materials = Material::with([
            'classSubject.classroom',
            'classSubject.subject'
        ])
            ->whereIn('class_subject_id', $classSubjectIds)
            ->latest()
            ->take(5)
            ->get();

        // Menghitung jumlah materi
        $totalMaterials = Material::whereIn(
            'class_subject_id',
            $classSubjectIds
        )->count();

        // Mengambil tugas yang sudah dipublikasikan
        $assignments = Assignment::with([
            'classSubject.classroom',
            'classSubject.subject'
        ])
            ->whereIn('class_subject_id', $classSubjectIds)
            ->where('status', 'published')
            ->latest()
            ->get();

        // Menghitung jumlah tugas
        $totalAssignments = $assignments->count();

        // Mengambil nilai siswa
        $grades = Submission::with([
            'assignment.classSubject.subject',
            'grade'
        ])
            ->where('student_id', $student->id)
            ->whereHas('grade')
            ->latest()
            ->get();

        // Mengambil jadwal pelajaran sesuai kelas siswa
        $schedules = Schedule::with([
            'classSubject.classroom',
            'classSubject.subject',
            'classSubject.teacher'
        ])
            ->whereHas('classSubject', function ($query) use ($classIds) {
                $query->whereIn('class_id', $classIds);
            })
            ->orderByRaw("FIELD(day, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu')")
            ->orderBy('start_time')
            ->get();

        return view('siswa.dashboard', compact(
            'totalClasses',
            'totalSubjects',
            'totalMaterials',
            'totalAssignments',
            'classSubjects',
            'assignments',
            'materials',
            'grades',
            'schedules'
        ));
    }
}