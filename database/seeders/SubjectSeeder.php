<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['name' => 'Pemrograman Web', 'code' => 'PW'],
            ['name' => 'Basis Data',      'code' => 'BD'],
            ['name' => 'Matematika',      'code' => 'MTK'],
            ['name' => 'B. Indonesia',    'code' => 'BIND'],
            ['name' => 'B. Inggris',      'code' => 'BING'],
        ];

        foreach ($subjects as $s) {
            Subject::updateOrCreate(['name' => $s['name']], $s);
        }
    }
}
