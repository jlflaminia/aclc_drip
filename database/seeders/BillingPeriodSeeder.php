<?php

namespace Database\Seeders;

use App\Models\BillingPeriod;
use Illuminate\Database\Seeder;

class BillingPeriodSeeder extends Seeder
{
    public function run(): void
    {
        $semester = '2nd Sem AY 2025-2026';
        $periods = [
            ['name' => 'Prelim', 'amount' => 5000, 'order' => 1],
            ['name' => 'Midterm', 'amount' => 5000, 'order' => 2],
            ['name' => 'PF', 'amount' => 6000, 'order' => 3],
            ['name' => 'Finals', 'amount' => 6000, 'order' => 4],
        ];

        foreach ($periods as $p) {
            BillingPeriod::updateOrCreate(
                ['name' => $p['name'], 'semester' => $semester],
                ['amount' => $p['amount'], 'order' => $p['order'], 'active' => true]
            );
        }
    }
}
