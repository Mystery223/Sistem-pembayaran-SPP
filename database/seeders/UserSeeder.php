<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@school.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Pimpinan
        User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'pimpinan@school.com',
            'password' => Hash::make('password'),
            'role' => 'pimpinan',
        ]);

        // Create specific Siswa user with siswa@student.com email
        $firstStudent = Student::first();
        if ($firstStudent) {
            User::firstOrCreate(
                ['email' => 'siswa@student.com'],
                [
                    'name' => 'Siswa',
                    'password' => Hash::make('password'),
                    'role' => 'siswa',
                    'student_id' => $firstStudent->id,
                ]
            );
        }

        // Create Siswa users (link to first 5 students)
        $students = Student::limit(5)->get();
        foreach ($students as $student) {
            $email = strtolower(str_replace(' ', '', $student->name)) . '@student.com';
            // Skip siswa@student.com as it's already created above
            if ($email !== 'siswa@student.com') {
                User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $student->name,
                        'password' => Hash::make('password'),
                        'role' => 'siswa',
                        'student_id' => $student->id,
                    ]
                );
            }
        }
    }
}
