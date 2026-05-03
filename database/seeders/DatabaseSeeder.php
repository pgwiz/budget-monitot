<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            UserSeeder::class,
            BudgetCycleSeeder::class,
            SectorSeeder::class,
            // Re-run UserSeeder to assign users to sectors that now exist
        ]);

        // Reassign sector users now that sectors exist
        $this->call(UserSeeder::class);

        $this->call(DemoAllocationSeeder::class);
    }
}
