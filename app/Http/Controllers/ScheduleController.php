<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\ClassSubject;
use App\Models\ClassStudent;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    // =====================================
    // ADMIN: MENAMPILKAN SEMUA JADWAL
    // =====================================
    public function index()
    {
        $schedules = Schedule::with([
            'classSubject.classroom',
            'classSubject.subject',
            'classSubject.teacher',
        ])
            ->orderByRaw("FIELD(day, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu')")
            ->orderBy('start_time')
            ->get();

        return view('admin.schedules.index', compact('schedules'));
    }

    // =====================================
    // ADMIN: MENAMBAHKAN JADWAL
    // =====================================
    public function store(Request $request)
    {
        $validated = $this->validateSchedule($request);

        $classSubject = ClassSubject::findOrFail(
            $validated['class_subject_id']
        );

        $this->checkScheduleConflict($validated, $classSubject);

        Schedule::create($validated);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    // =====================================
    // ADMIN: MEMPERBARUI JADWAL
    // =====================================
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $this->validateSchedule($request);

        $classSubject = ClassSubject::findOrFail(
            $validated['class_subject_id']
        );

        $this->checkScheduleConflict(
            $validated,
            $classSubject,
            $schedule->id
        );

        $schedule->update($validated);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    // =====================================
    // ADMIN: MENGHAPUS JADWAL
    // =====================================
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    // =====================================
    // GURU: MELIHAT JADWAL MENGAJAR
    // =====================================
    public function teacherIndex()
    {
        $teacher = auth()->user();

        $schedules = Schedule::with([
            'classSubject.classroom',
            'classSubject.subject',
            'classSubject.teacher',
        ])
            ->whereHas('classSubject', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->orderByRaw("FIELD(day, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu')")
            ->orderBy('start_time')
            ->get();

        return view('guru.schedules.index', compact('schedules'));
    }

    // =====================================
    // SISWA: MELIHAT JADWAL PELAJARAN
    // =====================================
    public function studentIndex()
    {
        $classIds = ClassStudent::where('student_id', auth()->id())
            ->pluck('class_id');

        $schedules = Schedule::with([
            'classSubject.classroom',
            'classSubject.subject',
            'classSubject.teacher',
        ])
            ->whereHas('classSubject', function ($query) use ($classIds) {
                $query->whereIn('class_id', $classIds);
            })
            ->orderByRaw("FIELD(day, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu')")
            ->orderBy('start_time')
            ->get();

        return view('siswa.schedules.index', compact('schedules'));
    }

    // =====================================
    // VALIDASI JADWAL
    // =====================================
    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'class_subject_id' => [
                'required',
                'exists:class_subjects,id',
            ],
            'day' => [
                'required',
                Rule::in([
                    'senin',
                    'selasa',
                    'rabu',
                    'kamis',
                    'jumat',
                    'sabtu',
                    'minggu',
                ]),
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
            'room' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);
    }

    // =====================================
    // MEMERIKSA BENTROK JADWAL
    // =====================================
    private function checkScheduleConflict(
        array $data,
        ClassSubject $classSubject,
        ?int $ignoreId = null
    ): void {
        $conflicts = Schedule::where('day', $data['day'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->when($ignoreId, function ($query) use ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->whereHas('classSubject', function ($query) use ($classSubject) {
                $query->where(function ($subQuery) use ($classSubject) {
                    $subQuery->where('teacher_id', $classSubject->teacher_id)
                        ->orWhere('class_id', $classSubject->class_id);
                });
            })
            ->exists();

        if ($conflicts) {
            abort(
                422,
                'Jadwal bentrok dengan jadwal guru atau kelas yang sudah ada.'
            );
        }
    }
}
