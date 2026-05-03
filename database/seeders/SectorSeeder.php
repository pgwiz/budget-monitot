<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    public function run(): void
    {
        $ministries = [
            ['name' => 'Ministry of Agriculture', 'code' => 'MOA', 'departments' => [
                ['name' => 'Crop Production', 'code' => 'MOA-CP', 'subs' => [
                    ['name' => 'Horticulture Division', 'code' => 'MOA-CP-HD'],
                    ['name' => 'Cereals Division', 'code' => 'MOA-CP-CD'],
                ]],
                ['name' => 'Livestock Development', 'code' => 'MOA-LD', 'subs' => []],
                ['name' => 'Agricultural Research', 'code' => 'MOA-AR', 'subs' => []],
            ]],
            ['name' => 'Ministry of Health', 'code' => 'MOH', 'departments' => [
                ['name' => 'Public Health', 'code' => 'MOH-PH', 'subs' => [
                    ['name' => 'Disease Control', 'code' => 'MOH-PH-DC'],
                    ['name' => 'Health Promotion', 'code' => 'MOH-PH-HP'],
                ]],
                ['name' => 'Medical Services', 'code' => 'MOH-MS', 'subs' => []],
                ['name' => 'Pharmaceutical Services', 'code' => 'MOH-PS', 'subs' => []],
            ]],
            ['name' => 'Ministry of Education', 'code' => 'MOE', 'departments' => [
                ['name' => 'Basic Education', 'code' => 'MOE-BE', 'subs' => []],
                ['name' => 'Higher Education', 'code' => 'MOE-HE', 'subs' => []],
                ['name' => 'Teacher Development', 'code' => 'MOE-TD', 'subs' => []],
            ]],
            ['name' => 'Ministry of Finance', 'code' => 'MOF', 'departments' => [
                ['name' => 'Revenue Collection', 'code' => 'MOF-RC', 'subs' => []],
                ['name' => 'Budget Planning', 'code' => 'MOF-BP', 'subs' => []],
                ['name' => 'Public Debt Management', 'code' => 'MOF-PDM', 'subs' => []],
            ]],
            ['name' => 'Ministry of Infrastructure', 'code' => 'MOI', 'departments' => [
                ['name' => 'Roads & Highways', 'code' => 'MOI-RH', 'subs' => []],
                ['name' => 'Urban Development', 'code' => 'MOI-UD', 'subs' => []],
                ['name' => 'Water & Sanitation', 'code' => 'MOI-WS', 'subs' => []],
            ]],
        ];

        $sortOrder = 1;
        foreach ($ministries as $ministry) {
            $ministrySector = Sector::create([
                'name' => $ministry['name'],
                'code' => $ministry['code'],
                'parent_id' => null,
                'is_active' => true,
                'sort_order' => $sortOrder++,
            ]);

            $deptOrder = 1;
            foreach ($ministry['departments'] as $dept) {
                $deptSector = Sector::create([
                    'name' => $dept['name'],
                    'code' => $dept['code'],
                    'parent_id' => $ministrySector->id,
                    'is_active' => true,
                    'sort_order' => $deptOrder++,
                ]);

                $subOrder = 1;
                foreach ($dept['subs'] as $sub) {
                    Sector::create([
                        'name' => $sub['name'],
                        'code' => $sub['code'],
                        'parent_id' => $deptSector->id,
                        'is_active' => true,
                        'sort_order' => $subOrder++,
                    ]);
                }
            }
        }
    }
}
