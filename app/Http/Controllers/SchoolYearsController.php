<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\Student;
use App\Models\Guardian;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolYearsController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index()
    {
        // For school year summary, we want number of parents and number of learners.
        // We can just use withCount on students and parents if we want.
        $schoolYears = SchoolYear::withCount(['students as learners_count', 'guardians as parents_count'])
            ->orderByDesc('name')
            ->get();

        return view('school-years.index', compact('schoolYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:school_years,name|regex:/^\d{4}-\d{4}$/',
        ], [
            'name.regex' => 'School year must be in YYYY-YYYY format (e.g. 2025-2026).',
        ]);

        SchoolYear::create(['name' => $request->name, 'is_active' => false, 'is_archived' => false]);

        return redirect()->route('school-years.index')
            ->with('success', "School year {$request->name} created.");
    }

    public function activate(SchoolYear $schoolYear)
    {
        if ($schoolYear->is_archived) {
            return back()->with('error', 'Cannot activate an archived school year.');
        }

        DB::transaction(function () use ($schoolYear) {
            SchoolYear::query()->update(['is_active' => false]);
            $schoolYear->update(['is_active' => true]);
        });

        $this->audit->schoolYearSwitched($schoolYear->name);

        return redirect()->route('school-years.index')
            ->with('success', "School year {$schoolYear->name} is now active.");
    }

    public function archive(SchoolYear $schoolYear)
    {
        if ($schoolYear->is_active) {
            return back()->with('error', 'Cannot archive the currently active school year. Switch to another year first.');
        }

        $schoolYear->update(['is_archived' => true]);

        return redirect()->route('school-years.index')
            ->with('success', "School year {$schoolYear->name} has been archived.");
    }

    public function unarchive(SchoolYear $schoolYear)
    {
        $schoolYear->update(['is_archived' => false]);

        return redirect()->route('school-years.index')
            ->with('success', "School year {$schoolYear->name} has been unarchived and can now be activated.");
    }

    /**
     * Promote every parent and their non-graduating students in $schoolYear to the next grade in $targetYear.
     * Grade 6 students graduate and are not carried over.
     * Parents with no carrying-over children will not be copied.
     */
    public function promote(Request $request, SchoolYear $schoolYear)
    {
        $request->validate([
            'target_school_year_id' => 'required|exists:school_years,id|different:' . $schoolYear->id,
        ]);

        $targetYear = SchoolYear::findOrFail($request->target_school_year_id);

        if ($targetYear->is_archived) {
            return back()->with('error', 'Cannot promote into an archived school year.');
        }

        $parents = Guardian::where('school_year_id', $schoolYear->id)->with('children.section')->get();
        $studentCount = 0;
        $parentCount = 0;

        DB::transaction(function () use ($parents, $targetYear, &$studentCount, &$parentCount) {
            foreach ($parents as $p) {
                $childrenToPromote = [];
                foreach ($p->children as $c) {
                    $nextGrade = Student::nextGrade($c->grade_level);
                    if ($nextGrade === null) continue; // Grade 6 → graduates

                    $nextSection = Section::where('grade_level', $nextGrade)
                        ->where('name', $c->section?->name)
                        ->first()
                        ?? Section::where('grade_level', $nextGrade)->first();

                    if (! $nextSection) continue;

                    $childrenToPromote[] = [
                        'child' => $c,
                        'nextGrade' => $nextGrade,
                        'nextSection' => $nextSection
                    ];
                }

                if (count($childrenToPromote) === 0) continue; // Parent only had graduates, do not copy parent.

                $newParent = Guardian::create([
                    'father_last_name'   => $p->father_last_name,
                    'father_first_name'  => $p->father_first_name,
                    'father_middle_name' => $p->father_middle_name,
                    'mother_last_name'   => $p->mother_last_name,
                    'mother_first_name'  => $p->mother_first_name,
                    'mother_middle_name' => $p->mother_middle_name,
                    'contact_number'     => $p->contact_number,
                    'address'            => $p->address,
                    'school_year_id'     => $targetYear->id,
                ]);
                $parentCount++;

                foreach ($childrenToPromote as $promoteData) {
                    $c = $promoteData['child'];
                    Student::create([
                        'last_name'       => $c->last_name,
                        'first_name'      => $c->first_name,
                        'middle_name'     => $c->middle_name,
                        'age'             => $c->age ? $c->age + 1 : null,
                        'address'         => $c->address,
                        'grade_level'     => $promoteData['nextGrade'],
                        'section_id'      => $promoteData['nextSection']->id,
                        'school_year_id'  => $targetYear->id,
                        'parent_id'       => $newParent->id,
                    ]);
                    $studentCount++;
                }
            }
        });

        $this->audit->studentsPromoted($schoolYear->name, $targetYear->name, $studentCount);

        return redirect()->route('school-years.index')
            ->with('success', "{$studentCount} learners and {$parentCount} parents promoted from {$schoolYear->name} to {$targetYear->name}.");
    }
}
