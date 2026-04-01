<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Optional: Add fixed students
        Student::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan'.time().'@example.com', // ensure unique email
            'age' => 20
        ]);

        Student::create([
            'name' => 'Maria Santos',
            'email' => 'maria'.time().'@example.com', // ensure unique email
            'age' => 22
        ]);

        // Generate 10 random students using factory
        Student::factory(10)->create();
    }
}