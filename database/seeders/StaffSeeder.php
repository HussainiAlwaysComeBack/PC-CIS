<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // Inside StaffSeeder.php
    public function run(): void
    {
        $staff = [
            ['name' => 'System Admin', 'email' => 'admin@pccis.com', 'role' => 3],
            ['name' => 'Dr. House', 'email' => 'doctor@test.com', 'role' => 2],
            ['name' => 'Receptionist Jenny', 'email' => 'staff@test.com', 'role' => 1],
        ];

        foreach ($staff as $user) {
            User::updateOrCreate(
                ['email' => $user['email']], // Check if this exists
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                    'employee_id' => 'EMP-' . rand(100, 999)
                ]
            );
        }
    }
}
