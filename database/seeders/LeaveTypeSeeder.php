<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LeaveType;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $leaveTypes = [
            ['name' => 'Casual Leave', 'days_per_year' => 12],
            ['name' => 'Sick Leave', 'days_per_year' => 10],
            ['name' => 'Earned Leave', 'days_per_year' => 15],
        ];

        foreach ($leaveTypes as $type) {
            LeaveType::firstOrCreate(['name' => $type['name']], $type);
        }
    }
}
