<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Equipment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $employees = [
            [
                'employee_code' => 'EMP-001',
                'name' => 'Maria Santos',
                'department' => 'Engineering',
                'position' => 'Civil Engineer',
                'email' => 'maria.santos@municipality.gov',
            ],
            [
                'employee_code' => 'EMP-002',
                'name' => 'Juan Dela Cruz',
                'department' => 'IT & Systems',
                'position' => 'Network Administrator',
                'email' => 'juan.delacruz@municipality.gov',
            ],
            [
                'employee_code' => 'EMP-003',
                'name' => 'Elena Reyes',
                'department' => 'Treasury',
                'position' => 'Revenue Officer',
                'email' => 'elena.reyes@municipality.gov',
            ],
            [
                'employee_code' => 'EMP-004',
                'name' => 'Carlos Mendoza',
                'department' => 'Public Safety',
                'position' => 'Field Coordinator',
                'email' => 'carlos.mendoza@municipality.gov',
            ],
            [
                'employee_code' => 'EMP-005',
                'name' => 'Ana Bautista',
                'department' => 'Mayor\'s Office',
                'position' => 'Executive Assistant',
                'email' => 'ana.bautista@municipality.gov',
            ],
        ];

        $employeeModels = [];
        foreach ($employees as $emp) {
            $employeeModels[] = Employee::create($emp);
        }

        $equipmentList = [
            [
                'barcode' => 'MUN-2026-0001',
                'name' => 'Dell Latitude 5430 Laptop',
                'category' => 'IT Equipment',
                'serial_number' => 'DL5430-8821A',
                'employee_id' => $employeeModels[1]->id,
                'is_broken' => false,
                'notes' => 'Issued for network field diagnostics.',
                'acquired_at' => '2025-03-15',
            ],
            [
                'barcode' => 'MUN-2026-0002',
                'name' => 'Epson EcoTank L3250 Printer',
                'category' => 'Office Equipment',
                'serial_number' => 'EP3250-9910C',
                'employee_id' => $employeeModels[2]->id,
                'is_broken' => true,
                'notes' => 'Paper jam sensor error; needs servicing.',
                'acquired_at' => '2024-08-10',
            ],
            [
                'barcode' => 'MUN-2026-0003',
                'name' => 'Motorola DP4400 Two-Way Radio',
                'category' => 'Communication',
                'serial_number' => 'MOT-4400-112',
                'employee_id' => $employeeModels[3]->id,
                'is_broken' => false,
                'notes' => 'Assigned for disaster response unit.',
                'acquired_at' => '2025-01-20',
            ],
            [
                'barcode' => 'MUN-2026-0004',
                'name' => 'Leica TS07 Total Station',
                'category' => 'Surveying',
                'serial_number' => 'LC-TS07-554',
                'employee_id' => $employeeModels[0]->id,
                'is_broken' => false,
                'notes' => 'Calibrated Q1 2026.',
                'acquired_at' => '2024-11-05',
            ],
            [
                'barcode' => 'MUN-2026-0005',
                'name' => 'HP ProDesk 400 G7 Desktop',
                'category' => 'IT Equipment',
                'serial_number' => 'HP400G7-331',
                'employee_id' => $employeeModels[4]->id,
                'is_broken' => false,
                'notes' => 'Front desk workstation.',
                'acquired_at' => '2025-06-01',
            ],
            [
                'barcode' => 'MUN-2026-0006',
                'name' => 'APC Back-UPS 1100VA',
                'category' => 'Power',
                'serial_number' => 'APC1100-774',
                'employee_id' => $employeeModels[2]->id,
                'is_broken' => true,
                'notes' => 'Battery no longer holds charge.',
                'acquired_at' => '2023-05-12',
            ],
        ];

        foreach ($equipmentList as $item) {
            Equipment::create($item);
        }
    }
}
