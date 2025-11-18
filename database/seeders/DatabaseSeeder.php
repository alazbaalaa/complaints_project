<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\GovernmentAgency;
use App\Models\ComplaintType;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Roles  (citizen – employee – admin)
        $this->call(RolesSeeder::class);

        // Insert a test agency
        GovernmentAgency::create([
        'agency_name' => 'Municipality',
        'code'        => 'MUNI-001',
        'email'       => 'municipality@example.com',
        'phone'       => '0999999999',
        'description' => 'Default test government agency',
        'is_active'   => true,
        'address_id'  => null, // أو رقم عنوان إذا تريد
        ]);

        // Test User
        User::create([
        'first_name' => 'Test',
        'last_name'  => 'User',
        'email'      => 'test@example.com',
        'password'   => bcrypt('password'),
        'is_active'  => true,
        ]);

        // // 2) Create Government Agencies
        // $agency1 = GovernmentAgency::create(['name' => 'Municipality']);
        // $agency2 = GovernmentAgency::create(['name' => 'Electricity Company']);
        // $agency3 = GovernmentAgency::create(['name' => 'Water Department']);

        // // 3) Create Complaint Types
        // ComplaintType::create(['name' => 'Road Damage']);
        // ComplaintType::create(['name' => 'Electricity Outage']);
        // ComplaintType::create(['name' => 'Water Leakage']);

        // // 4) Create Admin User
        // $admin = User::create([
        //     'first_name' => 'Test',
        //     'last_name'  => 'Admin',
        //     'email'      => 'admin@example.com',
        //     'password'   => bcrypt('password'),
        //     'is_active'  => true,
        // ]);
        // $admin->assignRole('admin');

        // // 5) Create Employee User
        // $employee = User::create([
        //     'first_name' => 'Employee',
        //     'last_name'  => 'One',
        //     'email'      => 'employee@example.com',
        //     'password'   => bcrypt('password'),
        //     'is_active'  => true,
        //     'government_agency_id' => $agency1->id, // تابع للبلدية
        // ]);
        // $employee->assignRole('employee');

        // // 6) Optional: Default Citizen
        // $citizen = User::create([
        //     'first_name' => 'Citizen',
        //     'last_name'  => 'Test',
        //     'email'      => 'citizen@example.com',
        //     'password'   => bcrypt('password'),
        //     'is_active'  => true,
        // ]);
        // $citizen->assignRole('citizen');
    }
}
