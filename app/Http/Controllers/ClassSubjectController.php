<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\ClassSubject;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassSubjectController extends Controller
{
    public function index()
    {
        $classSubjects = ClassSubject::with([
            'classroom',
            'subject',
            'teacher'
        ])->latest()->get();

        return view('admin.class-subjects.index', compact('classSubjects'));
    }

    public function create()
    {
        $classes = ClassRoom::all();
        $subjects = Subject::all();

        $teachers = User::where('role', 'guru')->get();

        return view('admin.class-subjects.create', compact(
            'classes',
            'subjects',
            'teachers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => [
                'required',
                'exists:classes,id',
            ],
            'subject_id' => [
                'required',
                'exists:subjects,id',
                Rule::unique('class_subjects')
                    ->where('class_id', $request->class_id),
            ],
            'teacher_id' => [
                'required',
                'exists:users,id',
            ],
        ]);

        if (User::where('id', $validated['teacher_id'])
            ->where('role', 'guru')
            ->doesntExist()) {
            return back()
                ->withErrors(['teacher_id' => 'Pengguna yang dipilih bukan guru.'])
                ->withInput();
        }

        ClassSubject::create($validated);

        return redirect()
            ->route('admin.class-subjects.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan ke kelas.');
    }

    public function edit(ClassSubject $classSubject)
    {
        $classes = ClassRoom::all();
        $subjects = Subject::all();

        $teachers = User::where('role', 'guru')->get();

        return view('admin.class-subjects.edit', compact(
            'classSubject',
            'classes',
            'subjects',
            'teachers'
        ));
    }

    // Memperbarui data
    public function update(Request $request, ClassSubject $classSubject)
    {
        $validated = $request->validate([
            'class_id' => [
                'required',
                'exists:classes,id',
            ],
            'subject_id' => [
                'required',
                'exists:subjects,id',
                Rule::unique('class_subjects')
                    ->where('class_id', $request->class_id)
                    ->ignore($classSubject->id),
            ],
            'teacher_id' => [
                'required',
                'exists:users,id',
            ],
        ]);

        if (User::where('id', $validated['teacher_id'])
            ->where('role', 'guru')
            ->doesntExist()) {
            return back()
                ->withErrors(['teacher_id' => 'Pengguna yang dipilih bukan guru.'])
                ->withInput();
        }

        $classSubject->update($validated);

        return redirect()
            ->route('admin.class-subjects.index')
            ->with('success', 'Data mata pelajaran kelas berhasil diperbarui.');
    }

    // Menghapus mata pelajaran dari kelas
    public function destroy(ClassSubject $classSubject)
    {
        $classSubject->delete();

        return redirect()
            ->route('admin.class-subjects.index')
            ->with('success', 'Mata pelajaran berhasil dihapus dari kelas.');
    }
}
