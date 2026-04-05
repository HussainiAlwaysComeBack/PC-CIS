<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;

class PatientsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::create([
        'name' => 'John Doe',
        'email' => 'John@test.com',
        'password' => bcrypt('password'),
        'role' => 0, // 0 = Patient
        
    ]);

    // 2. Create the Patient Record (Medical Profile)
 \App\Models\patients::create([
        'user_id'      => $user->id,
        'name'         => $user->name,
        'ic_number'    => '950101-14-5567', // Realistic Format
        'address'      => '123 Medical Lane, City Center',
        'phone_number' => '012-3456789',
        'allergies'    => 'Penicillin, Peanuts', // Critical for the Doctor to see!
    ]);
}
}
