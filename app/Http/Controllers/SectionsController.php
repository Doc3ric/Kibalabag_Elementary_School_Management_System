<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;

class SectionsController extends Controller
{
    public function index()
    {
        $sections = Section::withCount('students')
            ->orderByRaw("FIELD(grade_level,'kinder','1','2','3','4','5','6')")
            ->orderBy('name')
            ->get()
            ->groupBy('grade_level');

        return view('sections.index', compact('sections'));
    }

    public function create()
    {
        return view('sections.create');
    }

    public function show(Section $section)
    {
        $section->load(['students.parent', 'students.schoolYear']);
        // Sort students alphabetically by last name, then first name
        $section->setRelation('students', $section->students->sortBy([['last_name', 'asc'], ['first_name', 'asc']])->values());
        
        return view('sections.show', compact('section'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:10',
            'grade_level'  => 'required|in:kinder,1,2,3,4,5,6',
            'adviser_name' => 'required|string|max:100',
        ]);

        Section::create($request->only(['name', 'grade_level', 'adviser_name']));

        return redirect()->route('sections.index')
            ->with('success', 'Section added successfully.');
    }

    public function edit(Section $section)
    {
        return view('sections.edit', compact('section'));
    }

    public function update(Request $request, Section $section)
    {
        $request->validate([
            'name'         => 'required|string|max:10',
            'grade_level'  => 'required|in:kinder,1,2,3,4,5,6',
            'adviser_name' => 'required|string|max:100',
        ]);

        $section->update($request->only(['name', 'grade_level', 'adviser_name']));

        return redirect()->route('sections.index')
            ->with('success', 'Section updated successfully.');
    }

    public function destroy(Section $section)
    {
        if ($section->students()->exists()) {
            return back()->with('error', 'Cannot delete a section that has enrolled students.');
        }

        $section->delete();
        return redirect()->route('sections.index')
            ->with('success', 'Section deleted.');
    }
}
