<?php

namespace App\Exports;

use App\Models\Guardian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ParentsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    private $schoolYearId;

    public function __construct($schoolYearId = null)
    {
        $this->schoolYearId = $schoolYearId;
    }

    public function collection()
    {
        return Guardian::with('schoolYear')
            ->when($this->schoolYearId, fn($q) => $q->where('school_year_id', $this->schoolYearId))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Parent/Guardian Name',
            'School Year',
            'Contact Number',
            '4Ps Beneficiary',
            'Paid Homeroom',
            'Brigada Status'
        ];
    }

    public function map($parent): array
    {
        $brigadaStatus = '';
        if ($parent->is_4ps) {
            $completedCount = is_array($parent->brigada_months) ? count($parent->brigada_months) : 0;
            $brigadaStatus = "Monthly ($completedCount/12)";
        } else {
            $brigadaStatus = $parent->brigada_completed ? 'Completed' : 'Pending';
        }

        return [
            $parent->full_name,
            'SY ' . ($parent->schoolYear->name ?? ''),
            $parent->contact_number,
            $parent->is_4ps ? 'Yes' : 'No',
            $parent->paid_homeroom ? 'Yes' : 'No',
            $brigadaStatus,
        ];
    }
}
