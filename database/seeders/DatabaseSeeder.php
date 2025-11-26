<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\GovernmentAgency;
use App\Models\ComplaintType;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles seeder - تأكد أنه موجود
        $this->call(RolesSeeder::class);

        // Create a test agency
        $agency = GovernmentAgency::create([
            'agency_name' => 'Municipality',
            'code'        => 'MUNI-001',
            'email'       => 'municipality@example.com',
            'phone'       => '0999999999',
            'description' => 'Default test government agency',
            'is_active'   => true,
            'address_id'  => null,
        ]);


        ComplaintType::create([
    'government_agency_id' => 1,
    'name' => 'Other',
    'is_other_option' => true,
        ]);


        // create some complaint types for that agency
        ComplaintType::create(['government_agency_id' => $agency->id, 'name' => 'Road Damage']);
        ComplaintType::create(['government_agency_id' => $agency->id, 'name' => 'Electricity Outage']);
        ComplaintType::create(['government_agency_id' => $agency->id, 'name' => 'Water Leakage']);
        ComplaintType::create(['government_agency_id' => $agency->id, 'name' => 'Other', 'is_other_option' => true]);

        // Test user (citizen)
        $user = User::create([
            'first_name' => 'Test',
            'last_name'  => 'User',
            'email'      => 'test@example.com',
            'password'   => bcrypt('password'),
            'is_active'  => true,
        ]);
        $user->assignRole('citizen');

        // Admin user
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name'  => 'User',
            'email'      => 'admin@example.com',
            'password'   => bcrypt('password'),
            'is_active'  => true,
        ]);
        $admin->assignRole('admin');

        // Employee
        $employee = User::create([
            'first_name' => 'Employee',
            'last_name'  => 'One',
            'email'      => 'employee@example.com',
            'password'   => bcrypt('password'),
            'is_active'  => true,
            'government_agency_id' => $agency->id,
        ]);
        $employee->assignRole('employee');
    }
}
