<?php

namespace Database\Seeders;

use App\Models\CompanySector;
use Illuminate\Database\Seeder;

class CompanySectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sectors = [
            'Information Technology',
            'Education',
            'Healthcare',
            'Finance & Banking',
            'Manufacturing',
            'Retail',
            'Hospitality',
            'Food & Beverage',
            'Construction',
            'Property & Real Estate',
            'Transportation & Logistics',
            'Telecommunications',
            'Agriculture',
            'Mining & Energy',
            'Consulting',
            'Government',
            'Media & Entertainment',
            'E-commerce',
            'Automotive',
            'Other',
        ];

        foreach ($sectors as $sector) {
            CompanySector::firstOrCreate(
                ['name' => $sector],
                ['status' => 'active']
            );
        }
    }
}
