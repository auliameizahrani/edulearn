<?php

namespace Database\Seeders;

use App\Models\ClassRoom;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $classes = [
            ['name' => 'XII RPL 1', 'level' => 12],
            ['name' => 'XII KL 1',  'level' => 12],
            ['name' => 'XII PH 2',  'level' => 12],
        ];

        foreach ($classes as $c) {
            ClassRoom::updateOrCreate(['name' => $c['name']], $c);
        }
    }
}
