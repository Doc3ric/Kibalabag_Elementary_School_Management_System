<?php

namespace Database\Seeders;

use App\Models\SchoolYear;
use Illuminate\Database\Seeder;

class SchoolYearSeeder extends Seeder
{
    public function run(): void
    {
        SchoolYear::insert([
            [
                'name'        => '2023-2024',
                'is_active'   => false,
                'is_archived' => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => '2024-2025',
                'is_active'   => true,
                'is_archived' => false,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
