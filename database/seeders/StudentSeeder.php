<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::factory()->count(10)->create();
        // OR manual:
        // Student::create(['student_number'=>'S001','name'=>'Alice','email'=>'alice@example.com']);
    }
}

