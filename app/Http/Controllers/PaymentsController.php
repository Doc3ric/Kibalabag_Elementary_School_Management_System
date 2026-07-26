<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Payment;
use App\Models\PtaFee;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Services\AuditLogger;
use App\Services\OrNumberGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentsController extends Controller
{
    public function __construct(
        private OrNumberGenerator $orGen,
        private AuditLogger       $audit,
    ) {}

    public function index(Request $request)
    {
        $schoolYears = SchoolYear::orderByDesc('name')->get();
        $activeYear  = SchoolYear::getActive();
        $sections    = Section::orderBy('grade_level')->orderBy('name')->get();

        $query = Payment::with(['guardian.schoolYear', 'ptaFee'])
            ->whereHas('guardian')
            ->when($request->school_year_id, fn ($q) =>
                $q->whereHas('guardian', fn ($g) => $g->where('school_year_id', $request->school_year_id))
            )
            ->when($request->status, fn ($q) => $q->where('payment_status', $request->status))
            ->when($request->or_number, fn ($q) => $q->where('or_number', 'like', '%' . $request->or_number . '%'))
            ->when($request->search, fn ($q) =>
                $q->whereHas('guardian', fn ($g) => 
                    $g->where('father_last_name',  'like', '%' . $request->search . '%')
                      ->orWhere('mother_last_name',  'like', '%' . $request->search . '%')
                      ->orWhere('father_first_name','like', '%' . $request->search . '%')
                      ->orWhere('mother_first_name','like', '%' . $request->search . '%')
                )
            );

        // Filter voided
        if ($request->show_voided) {
            $query->whereNotNull('voided_at');
        } elseif (! $request->has('include_voided')) {
            $query->whereNull('voided_at');
        }

        $payments = $query->orderByDesc('date_paid')->orderByDesc('id')->paginate(25)->withQueryString();

        return view('payments.index', compact('payments', 'schoolYears', 'sections', 'activeYear'));
    }

    public function create(Request $request)
    {
        $activeYear = SchoolYear::getActive();
        $fee        = $activeYear
            ? PtaFee::where('school_year_id', $activeYear->id)->first()
            : null;

        // Pre-select a parent if provided in query string
        $guardian = $request->parent_id
            ? Guardian::with('children.section')->find($request->parent_id)
            : null;

        $parents = Guardian::with(['children.section', 'payments' => fn($q) => $q->where('pta_fee_id', $fee?->id)->whereNull('voided_at')])
            ->where('school_year_id', $activeYear?->id)
            ->orderByRaw('COALESCE(father_last_name, mother_last_name) ASC')
            ->get();

        // Pre-compute balance data to avoid N+1 in view
        $parentData = [];
        if ($fee) {
            foreach ($parents as $p) {
                $paid    = $p->payments->sum('amount_paid');
                $balance = max(0, $fee->amount - $paid);
                $childrenCount = $p->children->count();
                $parentData[$p->id] = [
                    'total_paid'     => (float) $paid,
                    'balance'        => $balance,
                    'children_count' => $childrenCount,
                    'suggested_learner_fee' => $childrenCount * 100,
                ];
            }
        }

        $nextOrNumber = $this->orGen->generate();

        return view('payments.create', compact('activeYear', 'fee', 'guardian', 'parents', 'nextOrNumber', 'parentData'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'parent_id'   => 'required|exists:parents,id',
            'pta_fee_id'  => 'required|exists:pta_fees,id',
            'amount_paid' => 'required|numeric|min:0.01',
            'learner_fee' => 'nullable|numeric|min:0',
            'date_paid'   => 'required|date',
            'received_by' => 'required|string|max:100',
            'remarks'     => 'nullable|string|max:500',
        ]);

        $fee      = PtaFee::findOrFail($request->pta_fee_id);
        $guardian = Guardian::findOrFail($request->parent_id);

        // ── Overpayment Protection (SPTA fee only) ─────────────────────────────
        $prevPaid = (float) Payment::where('parent_id', $guardian->id)
            ->where('pta_fee_id', $fee->id)
            ->whereNull('voided_at')
            ->sum('amount_paid');

        $remaining = max(0, $fee->amount - $prevPaid);

        if ($remaining <= 0) {
            return back()
                ->withInput()
                ->withErrors(['amount_paid' => "This parent has already fully paid the SPTA membership fee (₱" . number_format($fee->amount, 2) . ")."]);
        }

        if ((float) $request->amount_paid > $remaining) {
            return back()
                ->withInput()
                ->withErrors(['amount_paid' => "Amount exceeds the remaining SPTA balance of ₱" . number_format($remaining, 2) . ". Please enter ₱" . number_format($remaining, 2) . " or less."]);
        }

        $learnerFee = (float) ($request->learner_fee ?? 0);

        // Compute running balance (SPTA only)
        $newTotal = $prevPaid + (float) $request->amount_paid;
        $balance  = max(0, $fee->amount - $newTotal);

        // Determine status (based on SPTA fee)
        if ($newTotal >= $fee->amount) {
            $status = 'Paid';
        } elseif ($newTotal > 0) {
            $status = 'Partial';
        } else {
            $status = 'Unpaid';
        }

        $payment = DB::transaction(function () use ($request, $guardian, $fee, $balance, $status, $learnerFee) {
            return Payment::create([
                'parent_id'      => $request->parent_id,
                'pta_fee_id'     => $request->pta_fee_id,
                'amount_paid'    => $request->amount_paid,
                'learner_fee'    => $learnerFee,
                'balance'        => $balance,
                'payment_status' => $status,
                'date_paid'      => $request->date_paid,
                'or_number'      => $this->orGen->generate(),
                'received_by'    => $request->received_by,
                'remarks'        => $request->remarks,
            ]);
        });

        $this->audit->paymentRecorded(
            $payment->id,
            $payment->or_number,
            $guardian->full_name,
            (float) $request->amount_paid,
            $learnerFee
        );

        return redirect()->route('payments.show', $payment)
            ->with('success', "Payment recorded successfully. OR# {$payment->or_number}")
            ->with('new_payment_id', $payment->id);
    }

    public function show(Payment $payment)
    {
        $payment->load(['guardian.children.section', 'guardian.schoolYear', 'ptaFee']);
        return view('payments.show', compact('payment'));
    }

    /**
     * Void a payment (soft-void: keeps record for audit trail).
     */
    public function void(Request $request, Payment $payment)
    {
        if ($payment->isVoided()) {
            return back()->with('error', 'This payment has already been voided.');
        }

        $request->validate([
            'void_reason' => 'required|string|max:255',
        ]);

        $payment->load(['guardian', 'ptaFee']);

        DB::transaction(function () use ($payment, $request) {
            $payment->update([
                'voided_at' => now(),
                'voided_by' => Auth::user()->name,
                'remarks'   => trim(($payment->remarks ? $payment->remarks . ' | ' : '') . 'VOIDED: ' . $request->void_reason),
            ]);
        });

        $this->audit->paymentVoided(
            $payment->id,
            $payment->or_number,
            $payment->guardian?->full_name ?? '—',
            Auth::user()->name
        );

        return redirect()->route('payments.show', $payment)
            ->with('success', "Payment OR# {$payment->or_number} has been voided.");
    }
}
