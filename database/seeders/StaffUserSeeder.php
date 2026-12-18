<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\StaffDetail;
class StaffUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      $staff=  User::updateOrCreate(
            ['email' => 'staff@gmail.com'],
            [
                'name' => 'Staff Member',
                'password' => 'Staff123',
                'role' => 'staff',
            ]
        );

        // Create or update the Staff personal details
        StaffDetail::firstOrCreate(
            
            ['user_id' => $staff->id],
            [
                'staff_number' => 'STF001',
                'phone' => '9876543210',
                'address' => 'Kerala, India',
                'gender' => 'Male',
                'date_of_birth' => '1995-05-15',
                'designation' => 'Teacher',
                'joining_date' => '2026-01-01',
            ]
        );

    }
}
