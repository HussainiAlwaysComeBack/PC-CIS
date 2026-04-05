<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\QueueTicket;

use App\Models\patients;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            StaffSeeder::class,      // Roles 1, 2, 3
            MedicationSeeder::class,
            PatientsSeeder::class,   // Role 0
            // DO NOT put QueueTicketSeeder here if you want to test the flow manually!
        ]);
    }
}