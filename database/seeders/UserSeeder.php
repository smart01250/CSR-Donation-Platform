<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        User::create([
            'employee_id' => 'EMP001',
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'email' => 'superadmin@acme.corp',
            'password' => Hash::make('password'),
            'department' => 'IT',
            'job_title' => 'System Administrator',
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        // Create Admin
        User::create([
            'employee_id' => 'EMP002',
            'first_name' => 'CSR',
            'last_name' => 'Manager',
            'email' => 'admin@acme.corp',
            'password' => Hash::make('password'),
            'department' => 'Human Resources',
            'job_title' => 'CSR Manager',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Sample Employees
        $employees = [
            [
                'employee_id' => 'EMP003',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@acme.corp',
                'password' => Hash::make('password'),
                'department' => 'Engineering',
                'job_title' => 'Software Engineer',
                'role' => 'employee',
                'email_verified_at' => now(),
            ],
            [
                'employee_id' => 'EMP004',
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane.smith@acme.corp',
                'password' => Hash::make('password'),
                'department' => 'Marketing',
                'job_title' => 'Marketing Specialist',
                'role' => 'employee',
                'email_verified_at' => now(),
            ],
            [
                'employee_id' => 'EMP005',
                'first_name' => 'Mike',
                'last_name' => 'Johnson',
                'email' => 'mike.johnson@acme.corp',
                'password' => Hash::make('password'),
                'department' => 'Sales',
                'job_title' => 'Sales Representative',
                'role' => 'employee',
                'email_verified_at' => now(),
            ],
            [
                'employee_id' => 'EMP006',
                'first_name' => 'Sarah',
                'last_name' => 'Wilson',
                'email' => 'sarah.wilson@acme.corp',
                'password' => Hash::make('password'),
                'department' => 'Finance',
                'job_title' => 'Financial Analyst',
                'role' => 'employee',
                'email_verified_at' => now(),
            ],
            [
                'employee_id' => 'EMP007',
                'first_name' => 'David',
                'last_name' => 'Brown',
                'email' => 'david.brown@acme.corp',
                'password' => Hash::make('password'),
                'department' => 'Operations',
                'job_title' => 'Operations Manager',
                'role' => 'employee',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($employees as $employee) {
            User::create($employee);
        }
    }
}
