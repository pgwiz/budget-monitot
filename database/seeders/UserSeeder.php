<?php

namespace Database\Seeders;

use App\Models\Sector;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@budget.go.ke'],
            ['name' => 'System Administrator', 'password' => Hash::make('password')]
        );
        $admin->assignRole('super_admin');

        $ceo = User::firstOrCreate(
            ['email' => 'ceo@budget.go.ke'],
            ['name' => 'Chief Executive Officer', 'password' => Hash::make('password')]
        );
        $ceo->assignRole('ceo');

        $ministryUsers = [
            ['email' => 'agri@budget.go.ke', 'name' => 'Agriculture Minister', 'sector_code' => 'MOA'],
            ['email' => 'health@budget.go.ke', 'name' => 'Health Minister', 'sector_code' => 'MOH'],
            ['email' => 'edu@budget.go.ke', 'name' => 'Education Minister', 'sector_code' => 'MOE'],
            ['email' => 'finance@budget.go.ke', 'name' => 'Finance Minister', 'sector_code' => 'MOF'],
            ['email' => 'infra@budget.go.ke', 'name' => 'Infrastructure Minister', 'sector_code' => 'MOI'],
        ];

        foreach ($ministryUsers as $mu) {
            $user = User::firstOrCreate(
                ['email' => $mu['email']],
                ['name' => $mu['name'], 'password' => Hash::make('password')]
            );
            $user->assignRole('ministry_head');

            $sector = Sector::where('code', $mu['sector_code'])->first();
            if ($sector) {
                $sector->update(['responsible_user_id' => $user->id]);
            }
        }

        $deptCodes = [
            'MOA' => ['MOA-CP', 'MOA-LD', 'MOA-AR'],
            'MOH' => ['MOH-PH', 'MOH-MS', 'MOH-PS'],
            'MOE' => ['MOE-BE', 'MOE-HE', 'MOE-TD'],
            'MOF' => ['MOF-RC', 'MOF-BP', 'MOF-PDM'],
            'MOI' => ['MOI-RH', 'MOI-UD', 'MOI-WS'],
        ];

        $counter = 1;
        foreach ($deptCodes as $ministryCode => $codes) {
            foreach ($codes as $code) {
                $sector = Sector::where('code', $code)->first();
                if (!$sector) continue;

                $slug = strtolower(str_replace([' ', '&'], ['', ''], $sector->name));
                $user = User::firstOrCreate(
                    ['email' => "dept{$counter}@budget.go.ke"],
                    ['name' => $sector->name . ' Head', 'password' => Hash::make('password')]
                );
                $user->assignRole('department_head');
                $sector->update(['responsible_user_id' => $user->id]);
                $counter++;
            }
        }
    }
}
