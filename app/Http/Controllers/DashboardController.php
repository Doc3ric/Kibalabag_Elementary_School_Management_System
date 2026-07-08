<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Payment;
use App\Models\PtaFee;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $activeYear = SchoolYear::getActive();
        $fee        = $activeYear
            ? PtaFee::where('school_year_id', $activeYear->id)->first()
            : null;

        $totalParents   = 0;
        $totalLearners  = 0;
        $totalCollected = 0;
        $totalPending   = 0;
        $pctPaid        = 0;
        $total4Ps       = 0;
        $totalPaidHomeroom = 0;
        $brigadaRate    = 0;
        $gradeStats     = [];
        $recentPayments = collect();

        if ($activeYear) {
            $parents       = Guardian::where('school_year_id', $activeYear->id)->get();
            $totalParents  = $parents->count();
            $learners      = Student::where('school_year_id', $activeYear->id)->get();
            $totalLearners = $learners->count();

            $total4Ps = $parents->where('is_4ps', true)->count();
            $totalPaidHomeroom = $parents->where('paid_homeroom', true)->count();

            $completedNon4Ps = $parents->where('is_4ps', false)->where('brigada_completed', true)->count();
            $completed4Ps = $parents->where('is_4ps', true)->filter(function($p) {
                return is_array($p->brigada_months) && count($p->brigada_months) >= 12;
            })->count();
            $brigadaRate = $totalParents > 0 ? round((($completedNon4Ps + $completed4Ps) / $totalParents) * 100, 1) : 0;

            if ($fee) {
                // Total collected includes both SPTA amount and learner fee
                $payments = Payment::whereHas('guardian', fn ($q) =>
                    $q->where('school_year_id', $activeYear->id)
                )->whereNull('voided_at')->get();

                $totalCollected = $payments->sum('total_amount'); // using the accessor

                // Expected is based on mandatory SPTA fee per parent
                $expected       = $totalParents * $fee->amount;
                $sptaCollected  = $payments->sum('amount_paid');
                $totalPending   = max(0, $expected - $sptaCollected);
                $pctPaid        = $expected > 0
                    ? round(($sptaCollected / $expected) * 100, 1)
                    : 0;

                // Per-grade stats (based on learners, but we'll adapt to show learner counts)
                // This might be tricky because payments are per parent.
                // We will show how many learners are in each grade.
                $grades = ['kinder','1','2','3','4','5','6'];
                foreach ($grades as $g) {
                    $cnt = $learners->where('grade_level', $g)->count();
                    if ($cnt === 0) continue;

                    $gradeStats[] = [
                        'grade'     => $g === 'kinder' ? 'Kinder' : 'Grade ' . $g,
                        'students'  => $cnt,
                    ];
                }
            }

            $recentPayments = Payment::with(['guardian', 'ptaFee'])
                ->whereHas('guardian', fn ($q) =>
                    $q->where('school_year_id', $activeYear->id)
                )
                ->whereNull('voided_at')
                ->latest()
                ->take(8)
                ->get();
        }

        return view('dashboard', compact(
            'activeYear',
            'fee',
            'totalParents',
            'totalLearners',
            'totalCollected',
            'totalPending',
            'pctPaid',
            'total4Ps',
            'totalPaidHomeroom',
            'brigadaRate',
            'gradeStats',
            'recentPayments'
        ));
    }
}
