<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\SchoolYear;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $activeYear = SchoolYear::where('is_active', true)->first();
        $section    = Section::where('grade_level', '1')->where('name', 'A')->first();

        if (! $activeYear || ! $section) return;

        $students = [
            [
                'last_name'      => 'Dela Cruz',
                'first_name'     => 'Maria',
                'middle_name'    => 'Santos',
                'age'            => 7,
                'address'        => '123 Rizal St., Brgy. San Jose',
                'grade_level'    => '1',
                'section_id'     => $section->id,
                'school_year_id' => $activeYear->id,
            ],
            [
                'last_name'      => 'Reyes',
                'first_name'     => 'Jose',
                'middle_name'    => 'Garcia',
                'age'            => 7,
                'address'        => '45 Mabini Ave., Brgy. Poblacion',
                'grade_level'    => '1',
                'section_id'     => $section->id,
                'school_year_id' => $activeYear->id,
            ],
        ];

        foreach ($students as $data) {
            Student::create($data);
        }
    }
}
