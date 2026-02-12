<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SchoolClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            ['name' => 'X-A', 'level' => 'X'],
            ['name' => 'X-B', 'level' => 'X'],
            ['name' => 'X-C', 'level' => 'X'],
            ['name' => 'XI-A', 'level' => 'XI'],
            ['name' => 'XI-B', 'level' => 'XI'],
            ['name' => 'XI-C', 'level' => 'XI'],
            ['name' => 'XII-A', 'level' => 'XII'],
            ['name' => 'XII-B', 'level' => 'XII'],
            ['name' => 'XII-C', 'level' => 'XII'],
        ];

        foreach ($classes as $class) {
            SchoolClass::create($class);
        }
    }
}
