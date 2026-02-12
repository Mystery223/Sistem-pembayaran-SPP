<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = SchoolClass::all();

        // Create sample students for each class
        foreach ($classes as $class) {
            for ($i = 1; $i <= 5; $i++) {
                Student::create([
                    'nis' => 'NIS' . str_pad($class->id * 100 + $i, 6, '0', STR_PAD_LEFT),
                    'name' => 'Siswa ' . $class->name . ' ' . $i,
                    'class_id' => $class->id,
                    'guardian_name' => 'Wali ' . $class->name . ' ' . $i,
                    'guardian_contact' => '0812345678' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'address' => 'Alamat ' . $class->name . ' ' . $i,
                ]);
            }
        }
    }
}
