<?php

namespace Database\Seeders;

use App\Models\BudgetCycle;
use App\Models\User;
use Illuminate\Database\Seeder;

class BudgetCycleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@budget.go.ke')->first()
            ?? User::first();

        BudgetCycle::firstOrCreate(
            ['name' => 'FY 2024/2025'],
            [
                'total_budget' => 500000000.00,
                'start_date' => '2024-07-01',
                'end_date' => '2025-06-30',
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );
    }
}
