<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'first_name' => 'Admin',
                'last_name'  => 'User',
                'password'   => Hash::make('Admin@123'), // secure default password
                'dob'        => '1990-01-01',
                'contact_number' => '1234567890',
                'registration_complete'   => true,
            ]
        );

        // Invited test user
        User::updateOrCreate(
            ['email' => 'john.doe@example.com'],
            [
                'first_name' => 'John',
                'last_name'  => 'Doe',
                'password'   => Hash::make('Password@123'),
                'dob'        => '1995-05-15',
                'contact_number' => '9876543210',
                'registration_complete'   => false,
            ]
        );
   
        $this->call([
            WellnessInterestSeeder::class,
            WellbeingPillarSeeder::class,
        ]);
    }
}
