<?php

namespace App\Http\Controllers;

use App\Models\PtaFee;
use App\Models\SchoolYear;
use Illuminate\Http\Request;

class PtaFeesController extends Controller
{
    public function index()
    {
        $schoolYears = SchoolYear::with('ptaFees')->orderByDesc('name')->get();
        $activeYear  = SchoolYear::getActive();
        return view('pta-fees.index', compact('schoolYears', 'activeYear'));
    }

    public function create()
    {
        $schoolYears = SchoolYear::where('is_archived', false)->orderByDesc('name')->get();
        return view('pta-fees.create', compact('schoolYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'school_year_id' => 'required|exists:school_years,id',
            'amount'         => 'required|numeric|min:1',
            'description'    => 'required|string|max:255',
        ]);

        $year = SchoolYear::findOrFail($request->school_year_id);
        if ($year->is_archived) {
            return back()->with('error', 'Cannot add fees to an archived school year.');
        }

        PtaFee::create($request->only(['school_year_id', 'amount', 'description']));

        return redirect()->route('pta-fees.index')
            ->with('success', 'PTA fee created successfully.');
    }

    public function edit(PtaFee $ptaFee)
    {
        if ($ptaFee->schoolYear->is_archived) {
            return back()->with('error', 'Cannot edit fees from an archived school year.');
        }

        $schoolYears = SchoolYear::where('is_archived', false)->orderByDesc('name')->get();
        return view('pta-fees.edit', compact('ptaFee', 'schoolYears'));
    }

    public function update(Request $request, PtaFee $ptaFee)
    {
        if ($ptaFee->schoolYear->is_archived) {
            return back()->with('error', 'Cannot edit fees from an archived school year.');
        }

        $request->validate([
            'amount'      => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
        ]);

        $ptaFee->update($request->only(['amount', 'description']));

        return redirect()->route('pta-fees.index')
            ->with('success', 'PTA fee updated.');
    }

    public function destroy(PtaFee $ptaFee)
    {
        if ($ptaFee->schoolYear->is_archived) {
            return back()->with('error', 'Cannot delete fees from an archived school year.');
        }

        $ptaFee->delete();
        return redirect()->route('pta-fees.index')->with('success', 'PTA fee deleted.');
    }
}
