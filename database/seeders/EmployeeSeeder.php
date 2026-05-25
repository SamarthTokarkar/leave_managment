<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'employee@company.com'],
            [
                'name' => 'John Doe',
                'email' => 'employee@company.com',
                'password' => Hash::make('password'),
                'role' => 'employee',
                'department' => 'IT',
            ]
        );
    }
}
