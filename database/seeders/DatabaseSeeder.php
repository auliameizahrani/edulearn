<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin EduLearn
        User::updateOrCreate(
            ['email' => 'admin@edulearn.test'],
            [
                'name' => 'Administrator EduLearn',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
            ]
        );

        $this->call([
            ClassSeeder::class,
            SubjectSeeder::class,
            ClassSubjectSeeder::class,
        ]);
    }
}
