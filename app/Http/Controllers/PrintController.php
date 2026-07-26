<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PtaFee;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\Guardian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PrintController extends Controller
{
    /** Individual payment receipt PDF */
    public function receipt(Payment $payment)
    {
        $payment->load(['guardian.children.section', 'guardian.schoolYear', 'ptaFee']);
        $schoolName = config('app.school_name', 'PTA Elementary School');

        $pdf = Pdf::loadView('print.receipt', compact('payment', 'schoolName'))
            ->setPaper('a5', 'portrait');

        return $pdf->stream("receipt-{$payment->or_number}.pdf");
    }

    /** Bulk printable section payment status list */
    public function sectionList(Request $request)
    {
        $request->validate([
            'section_id'     => 'required|exists:sections,id',
            'school_year_id' => 'required|exists:school_years,id',
        ]);

        $section    = Section::findOrFail($request->section_id);
        $schoolYear = SchoolYear::findOrFail($request->school_year_id);
        $fee        = PtaFee::where('school_year_id', $schoolYear->id)->first();

        // Get parents who have children in this section
        $parents = Guardian::with(['children.section', 'payments' => fn($q) => $q->where('pta_fee_id', $fee?->id)->whereNull('voided_at')])
            ->where('school_year_id', $schoolYear->id)
            ->whereHas('children', fn ($q) => $q->where('section_id', $section->id))
            ->orderByRaw('COALESCE(father_last_name, mother_last_name) ASC')
            ->get();

        $schoolName = config('app.school_name', 'PTA Elementary School');

        $pdf = Pdf::loadView('print.section-list', compact('section', 'schoolYear', 'fee', 'parents', 'schoolName'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("section-{$section->grade_level}-{$section->name}-list.pdf");
    }

    /** Unpaid notice slip for a parent */
    public function unpaidNotice(Guardian $student) // keeping $student in method signature to match route binding {student} for now but it's a Guardian
    {
        $parent = $student; // rename for clarity internally
        $parent->load(['children.section', 'schoolYear']);
        $activeYear = SchoolYear::getActive() ?? $parent->schoolYear;
        $fee        = PtaFee::where('school_year_id', $activeYear->id)->first();
        $schoolName = config('app.school_name', 'PTA Elementary School');

        $pdf = Pdf::loadView('print.unpaid-notice', compact('parent', 'fee', 'schoolName', 'activeYear'))
            ->setPaper('a5', 'portrait');

        return $pdf->stream("notice-{$parent->id}.pdf");
    }

    /** Certification of payment letter */
    public function certification(Payment $payment)
    {
        $payment->load(['guardian.children.section', 'guardian.schoolYear', 'ptaFee']);
        $schoolName = config('app.school_name', 'PTA Elementary School');

        $pdf = Pdf::loadView('print.certification', compact('payment', 'schoolName'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("cert-{$payment->or_number}.pdf");
    }
}
