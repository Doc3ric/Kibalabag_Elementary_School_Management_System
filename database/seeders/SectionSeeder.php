<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        $advisers = [
            'kinder' => ['Mrs. Santos',    'Mrs. Reyes',   'Mrs. Cruz'],
            '1'      => ['Mrs. Garcia',    'Mrs. Torres',  'Mrs. Flores'],
            '2'      => ['Mrs. Mendoza',   'Mrs. Bautista','Mrs. Ramos'],
            '3'      => ['Mrs. Aquino',    'Mrs. Villanueva','Mrs. Castillo'],
            '4'      => ['Mrs. Dela Cruz', 'Mrs. Soriano', 'Mrs. Lim'],
            '5'      => ['Mrs. Fernandez', 'Mrs. Navarro', 'Mrs. Ramirez'],
            '6'      => ['Mrs. Castro',    'Mrs. Gonzales','Mrs. Morales'],
        ];

        $sections = ['A', 'B', 'C'];

        foreach ($advisers as $grade => $names) {
            foreach ($sections as $i => $section) {
                Section::create([
                    'name'         => $section,
                    'grade_level'  => $grade,
                    'adviser_name' => $names[$i],
                ]);
            }
        }
    }
}
