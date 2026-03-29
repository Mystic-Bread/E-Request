<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\DepartmentAccount;
use Illuminate\Support\Facades\Hash;

class DepartmentAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all();

        foreach ($departments as $department) {
            // Create department head account
            DepartmentAccount::create([
                'department_id' => $department->id,
                'username' => strtolower($department->code) . '_head',
                'email' => strtolower($department->code) . '.head@ustp.edu.ph',
                'password' => Hash::make('password123'),
                'name' => $department->head_name ?? 'Department Head',
                'position' => 'Department Head',
                'phone' => $department->head_phone ?? '+63 912 345 6789',
                'is_active' => true,
            ]);

            // Create secretary account
            DepartmentAccount::create([
                'department_id' => $department->id,
                'username' => strtolower($department->code) . '_secretary',
                'email' => strtolower($department->code) . '.secretary@ustp.edu.ph',
                'password' => Hash::make('password123'),
                'name' => $department->name . ' Secretary',
                'position' => 'Secretary',
                'phone' => '+63 912 345 6790',
                'is_active' => true,
            ]);
        }
    }
}
