<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PtaFee;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\Student;
use App\Models\Guardian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportsPdfController extends Controller
{
    private string $schoolName;

    public function __construct()
    {
        $this->schoolName = config('app.school_name', 'Kibalamag Elementary School');
    }

    /** Grade summary PDF — collected vs expected per grade. */
    public function gradeSummary(Request $request)
    {
        $selectedYearId = $request->school_year_id ?? SchoolYear::getActive()?->id;
        $selectedYear   = $selectedYearId ? SchoolYear::find($selectedYearId) : null;

        $fee = $selectedYear
            ? PtaFee::where('school_year_id', $selectedYear->id)->first()
            : null;

        $gradeSummary    = [];
        $totalCollected  = 0;
        $totalExpected   = 0;

        if ($selectedYear && $fee) {
            $grades = ['kinder' => 'Kinder', '1' => 'Grade 1', '2' => 'Grade 2', '3' => 'Grade 3', '4' => 'Grade 4', '5' => 'Grade 5', '6' => 'Grade 6'];
            
            $parents = Guardian::with(['children', 'payments' => function($q) use ($fee) {
                $q->where('pta_fee_id', $fee->id)->whereNull('voided_at');
            }])->where('school_year_id', $selectedYear->id)->get();

            $gradeData = [];
            foreach ($grades as $level => $label) {
                $gradeData[$level] = [
                    'grade' => $label,
                    'students' => 0,
                    'expected' => 0,
                    'collected' => 0,
                    'pending' => 0,
                    'pct' => 0,
                ];
            }

            foreach ($parents as $parent) {
                $childrenCount = $parent->children->count();
                if ($childrenCount === 0) continue;

                $paid = $parent->payments->sum('amount_paid');
                $expected = $fee->amount;
                
                $paidPerChild = $paid / $childrenCount;
                $expectedPerChild = $expected / $childrenCount;

                foreach ($parent->children as $child) {
                    $lvl = $child->grade_level;
                    if (isset($gradeData[$lvl])) {
                        $gradeData[$lvl]['students'] += 1;
                        $gradeData[$lvl]['expected'] += $expectedPerChild;
                        $gradeData[$lvl]['collected'] += $paidPerChild;
                    }
                }
            }

            foreach ($gradeData as &$data) {
                $data['pending'] = max(0, $data['expected'] - $data['collected']);
                $data['pct'] = $data['expected'] > 0 ? round(($data['collected'] / $data['expected']) * 100) : 0;
            }
            $gradeSummary = array_values($gradeData);
            
            $totalCollected = array_sum(array_column($gradeSummary, 'collected'));
            $totalExpected = array_sum(array_column($gradeSummary, 'expected'));
        }

        $pdf = Pdf::loadView('pdf.grade-summary', [
            'schoolName'     => $this->schoolName,
            'selectedYear'   => $selectedYear,
            'fee'            => $fee,
            'gradeSummary'   => $gradeSummary,
            'totalCollected' => $totalCollected,
            'totalExpected'  => $totalExpected,
            'generatedAt'    => now()->format('F d, Y g:i A'),
        ])->setPaper('a4', 'portrait');

        $filename = 'grade-summary-' . ($selectedYear?->name ?? 'all') . '.pdf';
        return $pdf->stream($filename);
    }

    /** Unpaid/partial parents PDF report. */
    public function unpaidStudents(Request $request) // keeping method name for now
    {
        $selectedYearId = $request->school_year_id ?? SchoolYear::getActive()?->id;
        $selectedYear   = $selectedYearId ? SchoolYear::find($selectedYearId) : null;
        $fee = $selectedYear
            ? PtaFee::where('school_year_id', $selectedYear->id)->first()
            : null;

        $parents = collect();
        if ($selectedYear && $fee) {
            $paidParentIds = Payment::active()
                ->where('pta_fee_id', $fee->id)
                ->selectRaw('parent_id, SUM(amount_paid) as total')
                ->groupBy('parent_id')
                ->havingRaw('SUM(amount_paid) >= ?', [$fee->amount])
                ->pluck('parent_id');

            $parents = Guardian::with(['children.section', 'payments' => fn($q) => $q->where('pta_fee_id', $fee->id)->whereNull('voided_at')])
                ->where('school_year_id', $selectedYear->id)
                ->whereNotIn('id', $paidParentIds)
                ->orderByRaw('COALESCE(father_last_name, mother_last_name) ASC')
                ->get();
        }

        $pdf = Pdf::loadView('pdf.unpaid-students', [
            'schoolName'   => $this->schoolName,
            'selectedYear' => $selectedYear,
            'fee'          => $fee,
            'parents'      => $parents, // change passed var to parents
            'generatedAt'  => now()->format('F d, Y g:i A'),
        ])->setPaper('a4', 'portrait');

        $filename = 'unpaid-parents-' . ($selectedYear?->name ?? 'all') . '.pdf';
        return $pdf->stream($filename);
    }

    /** Monthly collection PDF report. */
    public function monthlyCollection(Request $request)
    {
        $selectedYearId = $request->school_year_id ?? SchoolYear::getActive()?->id;
        $selectedYear   = $selectedYearId ? SchoolYear::find($selectedYearId) : null;
        $selectedMonth  = $request->month; // Y-m format

        $payments = collect();
        $totalAmount = 0;

        if ($selectedYear) {
            $payments = Payment::active()
                ->with(['guardian.children.section'])
                ->whereHas('guardian', fn ($q) => $q->where('school_year_id', $selectedYear->id))
                ->when($selectedMonth, fn ($q) =>
                    $q->whereYear('date_paid',  substr($selectedMonth, 0, 4))
                      ->whereMonth('date_paid', substr($selectedMonth, 5, 2))
                )
                ->orderBy('date_paid')
                ->get();

            $totalAmount = $payments->sum('amount_paid') + $payments->sum('learner_fee');
        }

        $monthLabel = $selectedMonth
            ? \Carbon\Carbon::parse($selectedMonth . '-01')->format('F Y')
            : 'All Months';

        $pdf = Pdf::loadView('pdf.monthly-collection', [
            'schoolName'    => $this->schoolName,
            'selectedYear'  => $selectedYear,
            'selectedMonth' => $selectedMonth,
            'monthLabel'    => $monthLabel,
            'payments'      => $payments,
            'totalAmount'   => $totalAmount,
            'generatedAt'   => now()->format('F d, Y g:i A'),
        ])->setPaper('a4', 'portrait');

        $filename = 'monthly-collection-' . ($selectedYear?->name ?? 'all') . '-' . ($selectedMonth ?? 'all') . '.pdf';
        return $pdf->stream($filename);
    }
}
