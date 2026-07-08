<?php

namespace Database\Seeders;

use App\Models\PtaFee;
use App\Models\SchoolYear;
use Illuminate\Database\Seeder;

class PtaFeeSeeder extends Seeder
{
    public function run(): void
    {
        $activeYear = SchoolYear::where('is_active', true)->first();

        if ($activeYear) {
            PtaFee::create([
                'school_year_id' => $activeYear->id,
                'amount'         => 500.00,
                'description'    => 'PTA Membership Fee',
            ]);
        }
    }
}
