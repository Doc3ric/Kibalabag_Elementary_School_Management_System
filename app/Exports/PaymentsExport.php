<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PaymentsExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        private ?int $schoolYearId = null,
    ) {}

    public function query()
    {
        return Payment::with(['guardian.schoolYear', 'ptaFee'])
            ->when($this->schoolYearId, fn ($q) =>
                $q->whereHas('guardian', fn ($g) => $g->where('school_year_id', $this->schoolYearId))
            )
            ->orderByDesc('date_paid');
    }

    public function headings(): array
    {
        return [
            'OR Number', 'Date Paid', 'Parent Name', 'School Year', 
            'SPTA Paid (₱)', 'Learner Fee (₱)', 'Total Paid (₱)', 'Status', 'Received By', 'Remarks',
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->or_number,
            $payment->date_paid->format('M d, Y'),
            $payment->guardian?->full_name ?? '—',
            $payment->guardian?->schoolYear?->name ?? '—',
            number_format($payment->amount_paid, 2),
            number_format($payment->learner_fee, 2),
            number_format($payment->total_amount, 2),
            $payment->isVoided() ? 'VOIDED' : $payment->payment_status,
            $payment->received_by,
            $payment->remarks ?? '',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
