<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Payment;
use App\Models\PtaFee;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use App\Exports\ParentsExport;
use Maatwebsite\Excel\Facades\Excel;

class GuardiansController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index(Request $request)
    {
        $schoolYears = SchoolYear::orderByDesc('name')->get();
        $activeYear  = SchoolYear::getActive();
        $sections    = Section::orderBy('grade_level')->orderBy('name')->get();

        $query = Guardian::with(['schoolYear', 'children.section'])
            ->when($request->school_year_id, fn ($q) =>
                $q->where('school_year_id', $request->school_year_id)
            )
            ->when($request->search, fn ($q) =>
                $q->where(fn ($s) =>
                    $s->where('father_last_name',  'like', '%' . $request->search . '%')
                      ->orWhere('mother_last_name',  'like', '%' . $request->search . '%')
                      ->orWhere('father_first_name','like', '%' . $request->search . '%')
                      ->orWhere('mother_first_name','like', '%' . $request->search . '%')
                )
            );

        if ($request->show_deleted) {
            $query->onlyTrashed();
        }

        $parents = $query->orderByRaw('COALESCE(father_last_name, mother_last_name) ASC')
                         ->orderByRaw('COALESCE(father_first_name, mother_first_name) ASC')
                         ->paginate(25)->withQueryString();

        // Attach current fee for badge display
        $fee = $activeYear
            ? PtaFee::where('school_year_id', $activeYear->id)->first()
            : null;

        // Precompute payment status map (avoid N+1)
        $paymentMap = [];
        if ($fee) {
            $ids = $parents->pluck('id');
            $paymentTotals = Payment::whereIn('parent_id', $ids)
                ->where('pta_fee_id', $fee->id)
                ->whereNull('voided_at')
                ->selectRaw('parent_id, SUM(amount_paid) as total')
                ->groupBy('parent_id')
                ->pluck('total', 'parent_id');

            foreach ($parents as $p) {
                $paid    = (float) ($paymentTotals[$p->id] ?? 0);
                $balance = max(0, $fee->amount - $paid);
                $paymentMap[$p->id] = [
                    'paid'    => $paid,
                    'balance' => $balance,
                    'status'  => $paid <= 0 ? 'Unpaid' : ($paid >= $fee->amount ? 'Paid' : 'Partial'),
                ];
            }
        }

        return view('parents.index', compact('parents', 'schoolYears', 'sections', 'activeYear', 'fee', 'paymentMap'));
    }

    public function create()
    {
        $schoolYears = SchoolYear::orderByDesc('name')->get();
        $sections    = Section::orderBy('grade_level')->orderBy('name')->get();
        $activeYear  = SchoolYear::getActive();
        return view('parents.create', compact('schoolYears', 'sections', 'activeYear'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'father_last_name'   => 'nullable|required_without:mother_last_name|string|max:100',
            'father_first_name'  => 'nullable|required_without:mother_first_name|string|max:100',
            'father_middle_name' => 'nullable|string|max:100',
            'mother_last_name'   => 'nullable|required_without:father_last_name|string|max:100',
            'mother_first_name'  => 'nullable|required_without:father_first_name|string|max:100',
            'mother_middle_name' => 'nullable|string|max:100',
            'contact_number'     => 'nullable|string|max:20',
            'address'            => 'nullable|string|max:255',
            'school_year_id'     => 'required|exists:school_years,id',
            'is_4ps'             => 'nullable|boolean',
            'paid_homeroom'      => 'nullable|boolean',
            'brigada_completed'  => 'nullable|boolean',
            'brigada_months'     => 'nullable|array',
            'brigada_months.*'   => 'string',
            // Children rows
            'children'                     => 'nullable|array',
            'children.*.last_name'         => 'required_with:children|string|max:100',
            'children.*.first_name'        => 'required_with:children|string|max:100',
            'children.*.middle_name'       => 'nullable|string|max:100',
            'children.*.grade_level'       => 'required_with:children|in:kinder,1,2,3,4,5,6',
            'children.*.section_id'        => 'required_with:children|exists:sections,id',
        ], [
            'father_last_name.required_without' => 'Please provide at least the Father\'s or Mother\'s name.',
            'father_first_name.required_without' => 'Please provide at least the Father\'s or Mother\'s name.',
            'mother_last_name.required_without' => 'Please provide at least the Father\'s or Mother\'s name.',
            'mother_first_name.required_without' => 'Please provide at least the Father\'s or Mother\'s name.',
        ]);

        $guardian = Guardian::create([
            'father_last_name'   => $data['father_last_name'] ?? null,
            'father_first_name'  => $data['father_first_name'] ?? null,
            'father_middle_name' => $data['father_middle_name'] ?? null,
            'mother_last_name'   => $data['mother_last_name'] ?? null,
            'mother_first_name'  => $data['mother_first_name'] ?? null,
            'mother_middle_name' => $data['mother_middle_name'] ?? null,
            'contact_number'     => $data['contact_number'] ?? null,
            'address'            => $data['address'] ?? null,
            'school_year_id'     => $data['school_year_id'],
            'is_4ps'             => $data['is_4ps'] ?? false,
            'paid_homeroom'      => $data['paid_homeroom'] ?? false,
            'brigada_completed'  => $data['brigada_completed'] ?? false,
            'brigada_months'     => $data['brigada_months'] ?? [],
        ]);

        // Create linked children
        foreach ($data['children'] ?? [] as $child) {
            if (empty($child['last_name'])) continue;
            $guardian->children()->create([
                'last_name'      => $child['last_name'],
                'first_name'     => $child['first_name'],
                'middle_name'    => $child['middle_name'] ?? null,
                'grade_level'    => $child['grade_level'],
                'section_id'     => $child['section_id'],
                'school_year_id' => $data['school_year_id'],
            ]);
        }

        $this->audit->guardianCreated($guardian->id, $guardian->full_name);

        return redirect()->route('parents.index')
            ->with('success', "Parent/Guardian \"{$guardian->full_name}\" added successfully.");
    }

    public function show(Guardian $parent)
    {
        $parent->load(['schoolYear', 'children.section', 'payments.ptaFee']);

        $activeYear = SchoolYear::getActive();
        $fee = $activeYear
            ? PtaFee::where('school_year_id', $activeYear->id)->first()
            : PtaFee::where('school_year_id', $parent->school_year_id)->first();

        return view('parents.show', compact('parent', 'fee', 'activeYear'));
    }

    public function edit(Guardian $parent)
    {
        $parent->load(['children.section']);
        $schoolYears = SchoolYear::orderByDesc('name')->get();
        $sections    = Section::orderBy('grade_level')->orderBy('name')->get();
        return view('parents.edit', compact('parent', 'schoolYears', 'sections'));
    }

    public function update(Request $request, Guardian $parent)
    {
        $data = $request->validate([
            'father_last_name'   => 'nullable|required_without:mother_last_name|string|max:100',
            'father_first_name'  => 'nullable|required_without:mother_first_name|string|max:100',
            'father_middle_name' => 'nullable|string|max:100',
            'mother_last_name'   => 'nullable|required_without:father_last_name|string|max:100',
            'mother_first_name'  => 'nullable|required_without:father_first_name|string|max:100',
            'mother_middle_name' => 'nullable|string|max:100',
            'contact_number'     => 'nullable|string|max:20',
            'address'            => 'nullable|string|max:255',
            'school_year_id'     => 'required|exists:school_years,id',
            'is_4ps'             => 'nullable|boolean',
            'paid_homeroom'      => 'nullable|boolean',
            'brigada_completed'  => 'nullable|boolean',
            'brigada_months'     => 'nullable|array',
            'brigada_months.*'   => 'string',
        ], [
            'father_last_name.required_without' => 'Please provide at least the Father\'s or Mother\'s name.',
            'father_first_name.required_without' => 'Please provide at least the Father\'s or Mother\'s name.',
            'mother_last_name.required_without' => 'Please provide at least the Father\'s or Mother\'s name.',
            'mother_first_name.required_without' => 'Please provide at least the Father\'s or Mother\'s name.',
        ]);

        $parent->update(array_merge($data, [
            'is_4ps' => $data['is_4ps'] ?? false,
            'paid_homeroom' => $data['paid_homeroom'] ?? false,
            'brigada_completed' => $data['brigada_completed'] ?? false,
            'brigada_months' => $data['brigada_months'] ?? [],
        ]));
        $this->audit->guardianUpdated($parent->id, $parent->full_name);

        return redirect()->route('parents.show', $parent)
            ->with('success', "Guardian updated successfully.");
    }

    public function destroy(Guardian $parent)
    {
        $name = $parent->full_name;
        $parent->delete();
        $this->audit->guardianDeleted($parent->id, $name);

        return redirect()->route('parents.index')
            ->with('success', "Guardian \"{$name}\" has been removed.");
    }

    public function restore(int $id)
    {
        $parent = Guardian::onlyTrashed()->findOrFail($id);
        $parent->restore();
        $this->audit->guardianRestored($parent->id, $parent->full_name);

        return redirect()->route('parents.index')
            ->with('success', "Guardian \"{$parent->full_name}\" restored.");
    }

    public function export(Request $request)
    {
        $filename = 'parents_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(
            new ParentsExport($request->school_year_id),
            $filename
        );
    }
}
