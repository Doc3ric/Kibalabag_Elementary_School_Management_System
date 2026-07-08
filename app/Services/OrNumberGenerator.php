<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\SchoolYear;

class OrNumberGenerator
{
    /**
     * Generate the next OR number in the format: PTA-YYYY-0001
     * Sequence resets per school year.
     */
    public function generate(): string
    {
        $activeYear = SchoolYear::getActive();
        $yearPart   = $activeYear ? $activeYear->start_year : date('Y');

        $prefix = "PTA-{$yearPart}-";

        $last = Payment::where('or_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('or_number');

        if ($last) {
            $lastNum = (int) substr($last, strlen($prefix));
            $next    = $lastNum + 1;
        } else {
            $next = 1;
        }

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
