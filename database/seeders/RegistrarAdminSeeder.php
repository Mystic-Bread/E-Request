<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RegistrarAdmin;
use Illuminate\Support\Facades\Hash;

class RegistrarAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RegistrarAdmin::create([
            'name' => 'Ivana Alawi',
            'email' => 'admin@ustp.edu.ph',
            'employee_id' => 'REG001',
            'password' => Hash::make('admin123'),
            'role' => 'registrar_admin',
            'is_active' => true,
        ]);
    }
}