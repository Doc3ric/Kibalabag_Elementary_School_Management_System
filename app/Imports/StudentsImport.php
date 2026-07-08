<?php

namespace App\Imports;

use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class StudentsImport implements ToCollection, WithHeadingRow
{
    public array  $imported = [];
    public array  $skipped  = [];
    public array  $errors   = [];
    private bool  $dryRun;

    // Cached lookups
    private Collection $sections;
    private Collection $schoolYears;

    public function __construct(bool $dryRun = true)
    {
        $this->dryRun     = $dryRun;
        $this->sections   = Section::all();
        $this->schoolYears = SchoolYear::all();
    }

    public function collection(Collection $rows)
    {
        $validGrades = ['kinder', '1', '2', '3', '4', '5', '6'];

        foreach ($rows as $index => $row) {
            $rowNum = $index + 2; // 1-based + header row

            // Normalise keys: lowercase, replace spaces with underscores
            $row = $row->mapWithKeys(fn ($v, $k) => [
                strtolower(str_replace([' ', '-'], '_', trim($k ?? ''))) => $v
            ]);

            $lastName   = trim($row['last_name']   ?? $row['lastname']   ?? '');
            $firstName  = trim($row['first_name']  ?? $row['firstname']  ?? '');
            $middleName = trim($row['middle_name'] ?? $row['middlename'] ?? '');
            $age        = $row['age'] ?? null;
            $address    = trim($row['address']     ?? '');
            $gradeRaw   = strtolower(trim($row['grade_level'] ?? $row['grade'] ?? ''));
            $sectionName = trim($row['section_name'] ?? $row['section'] ?? '');
            $schoolYearName = trim($row['school_year'] ?? '');

            // ── Validation ─────────────────────────────────────────────────────
            $rowErrors = [];

            if (empty($lastName))    $rowErrors[] = 'Last name is required.';
            if (empty($firstName))   $rowErrors[] = 'First name is required.';
            if (! in_array($gradeRaw, $validGrades)) {
                $rowErrors[] = 'Invalid grade level "' . $gradeRaw . '". Must be: kinder, 1-6.';
            }
            if (empty($sectionName)) $rowErrors[] = 'Section name is required.';
            if (empty($schoolYearName)) $rowErrors[] = 'School year is required.';

            $section    = $this->sections->firstWhere('name', $sectionName);
            $schoolYear = $this->schoolYears->first(fn ($y) => $y->name === $schoolYearName);

            if (! empty($sectionName) && ! $section) {
                $rowErrors[] = 'Section "' . $sectionName . '" not found.';
            }
            if (! empty($schoolYearName) && ! $schoolYear) {
                $rowErrors[] = 'School year "' . $schoolYearName . '" not found.';
            }

            if (! empty($rowErrors)) {
                $this->errors[] = [
                    'row'    => $rowNum,
                    'name'   => "{$lastName}, {$firstName}",
                    'errors' => $rowErrors,
                ];
                continue;
            }

            // ── Duplicate check ────────────────────────────────────────────────
            $exists = Student::where('last_name', $lastName)
                ->where('first_name', $firstName)
                ->where('section_id', $section->id)
                ->where('school_year_id', $schoolYear->id)
                ->exists();

            if ($exists) {
                $this->skipped[] = [
                    'row'  => $rowNum,
                    'name' => "{$lastName}, {$firstName}",
                    'reason' => 'Duplicate — already exists in this section/school year.',
                ];
                continue;
            }

            // ── Import ─────────────────────────────────────────────────────────
            $studentData = [
                'last_name'      => $lastName,
                'first_name'     => $firstName,
                'middle_name'    => $middleName ?: null,
                'age'            => is_numeric($age) ? (int) $age : null,
                'address'        => $address ?: null,
                'grade_level'    => $gradeRaw,
                'section_id'     => $section->id,
                'school_year_id' => $schoolYear->id,
            ];

            if (! $this->dryRun) {
                Student::create($studentData);
            }

            $this->imported[] = array_merge($studentData, [
                'section_name'    => $section->name,
                'school_year_name' => $schoolYear->name,
            ]);
        }
    }
}
