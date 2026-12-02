<?php

namespace Database\Seeders;

use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\User;
use App\Models\ClassSubject;
use Illuminate\Database\Seeder;

class ClassSubjectSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil guru pertama (atau filter role 'guru' kalau ada)
        $teacher = User::where('role', 'guru')->first()
            ?? User::first();

        if (!$teacher) {
            $this->command->warn('❌ Tidak ada user guru. Buat user dulu.');
            return;
        }

        // Ambil semua kelas & mapel
        $classes  = ClassRoom::all();
        $subjects = Subject::all();

        // Contoh: semua mapel diajarkan di semua kelas oleh guru ini
        foreach ($classes as $class) {
            foreach ($subjects as $subject) {
                ClassSubject::updateOrCreate(
                    [
                        'class_id'   => $class->id,
                        'subject_id' => $subject->id,
                        'teacher_id' => $teacher->id,
                    ]
                );
            }
        }

        $this->command->info('✅ ClassSubject berhasil dibuat untuk guru: ' . $teacher->name);
    }
}
