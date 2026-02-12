<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AcademicYear::create([
            'year' => '2024/2025',
            'is_active' => true,
            'start_date' => '2024-07-01',
            'end_date' => '2025-06-30',
        ]);

        AcademicYear::create([
            'year' => '2023/2024',
            'is_active' => false,
            'start_date' => '2023-07-01',
            'end_date' => '2024-06-30',
        ]);
    }
}
