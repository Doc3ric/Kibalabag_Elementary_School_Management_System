<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MonthlyReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        private ?int $schoolYearId = null,
        private ?string $month = null
    ) {}

    public function collection()
    {
        return Payment::active()
            ->with(['guardian.schoolYear'])
            ->when($this->schoolYearId, fn ($q) =>
                $q->whereHas('guardian', fn ($g) => $g->where('school_year_id', $this->schoolYearId))
            )
            ->when($this->month, fn ($q) =>
                $q->whereYear('date_paid', substr($this->month, 0, 4))
                  ->whereMonth('date_paid', substr($this->month, 5, 2))
            )
            ->orderBy('date_paid')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Date Paid', 'OR Number', 'Parent Name', 'School Year', 
            'Learners Enrolled', 'SPTA Paid (₱)', 'Learner Fee (₱)', 'Total Collected (₱)'
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->date_paid->format('M d, Y'),
            $payment->or_number,
            $payment->guardian?->full_name ?? '—',
            $payment->guardian?->schoolYear?->name ?? '—',
            $payment->guardian ? $payment->guardian->children->count() : '—',
            number_format($payment->amount_paid, 2),
            number_format($payment->learner_fee, 2),
            number_format($payment->total_amount, 2),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
