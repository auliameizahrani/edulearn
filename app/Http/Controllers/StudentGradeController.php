<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\ClassStudent;

class StudentGradeController extends Controller
{
    // Menampilkan daftar nilai siswa
    public function index()
    {
        $student = auth()->user();

        $classIds = ClassStudent::where('student_id', $student->id)
            ->pluck('class_id');

        $grades = Grade::with([
            'submission.assignment.classSubject.classroom',
            'submission.assignment.classSubject.subject',
        ])
        ->whereHas('submission', function ($query) use ($student, $classIds) {
            $query->where('student_id', $student->id)
                ->whereHas('assignment.classSubject', function ($subQuery) use ($classIds) {
                    $subQuery->whereIn('class_id', $classIds);
                });
        })
        ->latest()
        ->get();

        return view('siswa.grades.index', compact('grades'));
    }
}
