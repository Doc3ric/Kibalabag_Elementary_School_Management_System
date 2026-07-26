<?php

namespace App\Http\Controllers;

use App\Exports\MonthlyReportExport;
use App\Exports\PaymentsExport;
use App\Exports\UnpaidParentsExport;
use App\Models\Payment;
use App\Models\PtaFee;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\Guardian;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $schoolYears = SchoolYear::orderByDesc('name')->get();
        $activeYear  = SchoolYear::getActive();
        $sections    = Section::orderBy('grade_level')->orderBy('name')->get();

        $selectedYearId = $request->school_year_id ?? $activeYear?->id;
        $selectedYear   = $selectedYearId ? SchoolYear::find($selectedYearId) : $activeYear;

        $fee = $selectedYear
            ? PtaFee::where('school_year_id', $selectedYear->id)->first()
            : null;

        // Unpaid parents count
        $unpaidCount = 0;
        if ($selectedYear && $fee) {
            $allParentIds = Guardian::where('school_year_id', $selectedYear->id)->pluck('id');
            $paidFull = Payment::whereIn('parent_id', $allParentIds)
                ->where('pta_fee_id', $fee->id)
                ->whereNull('voided_at')
                ->selectRaw('parent_id, SUM(amount_paid) as total')
                ->groupBy('parent_id')
                ->havingRaw('SUM(amount_paid) >= ?', [$fee->amount])
                ->pluck('parent_id');
            $unpaidCount = $allParentIds->count() - $paidFull->count();
        }

        // Monthly totals
        $monthlyData = [];
        if ($selectedYear) {
            $monthlyData = Payment::selectRaw('YEAR(date_paid) as yr, MONTH(date_paid) as mo, SUM(amount_paid + learner_fee) as total, COUNT(*) as txn')
                ->whereHas('guardian', fn ($q) => $q->where('school_year_id', $selectedYear->id))
                ->whereNull('voided_at')
                ->groupBy('yr', 'mo')
                ->orderBy('yr')->orderBy('mo')
                ->get();
        }

        // Grade Summary
        $gradeSummary = [];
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
        }

        return view('reports.index', compact(
            'schoolYears', 'activeYear', 'sections', 'selectedYear', 'fee',
            'unpaidCount', 'monthlyData', 'gradeSummary'
        ));
    }

    public function unpaid(Request $request)
    {
        $schoolYears = SchoolYear::orderByDesc('name')->get();
        $activeYear  = SchoolYear::getActive();

        $selectedYearId = $request->school_year_id ?? $activeYear?->id;
        $selectedYear   = $selectedYearId ? SchoolYear::find($selectedYearId) : null;
        $fee = $selectedYear
            ? PtaFee::where('school_year_id', $selectedYear->id)->first()
            : null;

        $parents = collect();
        if ($selectedYear && $fee) {
            // Find fully-paid parent IDs
            $paidParentIds = Payment::where('pta_fee_id', $fee->id)
                ->whereNull('voided_at')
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

        return view('reports.unpaid', compact(
            'schoolYears', 'activeYear', 'selectedYear', 'fee', 'parents'
        ));
    }

    public function monthly(Request $request)
    {
        $schoolYears = SchoolYear::orderByDesc('name')->get();
        $activeYear  = SchoolYear::getActive();

        $selectedYearId = $request->school_year_id ?? $activeYear?->id;
        $selectedYear   = $selectedYearId ? SchoolYear::find($selectedYearId) : null;
        $selectedMonth  = $request->month; // Y-m format

        $payments = collect();
        if ($selectedYear) {
            $query = Payment::with(['guardian.children.section'])
                ->whereHas('guardian', fn ($q) => $q->where('school_year_id', $selectedYear->id))
                ->whereNull('voided_at')
                ->when($selectedMonth, fn ($q) =>
                    $q->whereYear('date_paid',  substr($selectedMonth, 0, 4))
                      ->whereMonth('date_paid', substr($selectedMonth, 5, 2))
                )
                ->orderBy('date_paid');

            $payments = $query->get();
        }

        return view('reports.monthly', compact(
            'schoolYears', 'activeYear', 'selectedYear', 'selectedMonth', 'payments'
        ));
    }

    public function brigada(Request $request)
    {
        $schoolYears = SchoolYear::orderByDesc('name')->get();
        $activeYear  = SchoolYear::getActive();
        $selectedYearId = $request->school_year_id ?? $activeYear?->id;
        $selectedYear   = $selectedYearId ? SchoolYear::find($selectedYearId) : null;

        $parents = collect();
        if ($selectedYear) {
            $parents = Guardian::with('children.section')
                ->where('school_year_id', $selectedYear->id)
                ->orderByRaw('COALESCE(father_last_name, mother_last_name) ASC')
                ->get();
        }

        return view('reports.brigada', compact('schoolYears', 'activeYear', 'selectedYear', 'parents'));
    }

    public function fourPs(Request $request)
    {
        $schoolYears = SchoolYear::orderByDesc('name')->get();
        $activeYear  = SchoolYear::getActive();
        $selectedYearId = $request->school_year_id ?? $activeYear?->id;
        $selectedYear   = $selectedYearId ? SchoolYear::find($selectedYearId) : null;

        $parents = collect();
        if ($selectedYear) {
            $parents = Guardian::with('children.section')
                ->where('school_year_id', $selectedYear->id)
                ->where('is_4ps', true)
                ->orderByRaw('COALESCE(father_last_name, mother_last_name) ASC')
                ->get();
        }

        return view('reports.fourps', compact('schoolYears', 'activeYear', 'selectedYear', 'parents'));
    }

    public function homeroom(Request $request)
    {
        $schoolYears = SchoolYear::orderByDesc('name')->get();
        $activeYear  = SchoolYear::getActive();
        $selectedYearId = $request->school_year_id ?? $activeYear?->id;
        $selectedYear   = $selectedYearId ? SchoolYear::find($selectedYearId) : null;

        $parents = collect();
        if ($selectedYear) {
            $parents = Guardian::with('children.section')
                ->where('school_year_id', $selectedYear->id)
                ->orderByRaw('COALESCE(father_last_name, mother_last_name) ASC')
                ->get();
        }

        return view('reports.homeroom', compact('schoolYears', 'activeYear', 'selectedYear', 'parents'));
    }

    // ── Excel exports ──────────────────────────────────────────────────────────

    public function exportPayments(Request $request)
    {
        $filename = 'payments_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(
            new PaymentsExport(
                $request->school_year_id
            ),
            $filename
        );
    }

    public function exportUnpaid(Request $request)
    {
        $selectedYearId = $request->school_year_id ?? SchoolYear::getActive()?->id;
        $filename = 'unpaid_parents_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(
            new UnpaidParentsExport($selectedYearId),
            $filename
        );
    }

    public function exportMonthly(Request $request)
    {
        $selectedYearId = $request->school_year_id ?? SchoolYear::getActive()?->id;
        $filename = 'monthly_report_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(
            new MonthlyReportExport($selectedYearId, $request->month),
            $filename
        );
    }
}
