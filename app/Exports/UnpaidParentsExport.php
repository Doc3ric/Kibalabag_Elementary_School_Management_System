<?php

namespace App\Exports;

use App\Models\Payment;
use App\Models\PtaFee;
use App\Models\Guardian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UnpaidParentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    private $fee;

    public function __construct(private ?int $schoolYearId)
    {
        $this->fee = PtaFee::where('school_year_id', $this->schoolYearId)->first();
    }

    public function collection()
    {
        if (! $this->fee) {
            return collect();
        }

        $paidParentIds = Payment::active()
            ->where('pta_fee_id', $this->fee->id)
            ->selectRaw('parent_id, SUM(amount_paid) as total')
            ->groupBy('parent_id')
            ->havingRaw('SUM(amount_paid) >= ?', [$this->fee->amount])
            ->pluck('parent_id');

        return Guardian::with(['children.section', 'payments' => fn($q) => $q->where('pta_fee_id', $this->fee->id)->active()])
            ->where('school_year_id', $this->schoolYearId)
            ->whereNotIn('id', $paidParentIds)
            ->orderBy('last_name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Parent Name', 'Children Enrolled', 'SPTA Paid (₱)', 'Balance (₱)', 'Status', 'Contact Number',
        ];
    }

    public function map($parent): array
    {
        $paid    = $parent->payments->sum('amount_paid');
        $balance = max(0, $this->fee->amount - $paid);
        $status  = $paid <= 0 ? 'Unpaid' : 'Partial';
        $children = $parent->children->count();

        return [
            $parent->full_name,
            $children,
            number_format($paid, 2),
            number_format($balance, 2),
            $status,
            $parent->contact_number ?? '—',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
