<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\DepartmentAccount;
use Illuminate\Support\Facades\Hash;

class CashierDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if Cashier department already exists
        $cashier = Department::where('code', 'CASHIER')->first();
        
        if (!$cashier) {
            // Create the Cashier department
            $cashier = Department::create([
                'name' => 'Cashier',
                'code' => 'CASHIER',
                'description' => 'Department responsible for managing and approving payments for document requests.',
                'head_name' => 'Cashier Head',
                'head_email' => 'cashier@ustp.edu.ph',
                'head_phone' => null,
                'department_type' => 'neutral',
                'is_active' => true,
            ]);

            // Create the Cashier department account
            DepartmentAccount::create([
                'department_id' => $cashier->id,
                'username' => 'cashier_head',
                'email' => 'cashier@ustp.edu.ph',
                'password' => Hash::make('cashier123'), // Default password - should be changed on first login
                'name' => 'Cashier Head',
                'position' => 'Cashier',
                'phone' => null,
                'is_active' => true,
            ]);

            $this->command->info('Cashier department created successfully!');
            $this->command->info('Login credentials:');
            $this->command->info('  Username: cashier_head');
            $this->command->info('  Email: cashier@ustp.edu.ph');
            $this->command->info('  Password: cashier123');
            $this->command->warn('Please change the password after first login!');
        } else {
            $this->command->info('Cashier department already exists.');
        }
    }
}
