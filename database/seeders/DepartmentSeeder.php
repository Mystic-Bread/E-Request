<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Computer Science',
                'code' => 'CS',
                'description' => 'Department of Computer Science and Information Technology',
                'head_name' => 'Dr. John Smith',
                'head_email' => 'john.smith@ustp.edu.ph',
                'head_phone' => '+63 912 345 6789',
                'is_active' => true,
            ],
            [
                'name' => 'Information Technology',
                'code' => 'IT',
                'description' => 'Department of Information Technology',
                'head_name' => 'Dr. Jane Doe',
                'head_email' => 'jane.doe@ustp.edu.ph',
                'head_phone' => '+63 912 345 6790',
                'is_active' => true,
            ],
            [
                'name' => 'Engineering',
                'code' => 'ENG',
                'description' => 'Department of Engineering',
                'head_name' => 'Dr. Michael Johnson',
                'head_email' => 'michael.johnson@ustp.edu.ph',
                'head_phone' => '+63 912 345 6791',
                'is_active' => true,
            ],
            [
                'name' => 'Business Administration',
                'code' => 'BA',
                'description' => 'Department of Business Administration',
                'head_name' => 'Dr. Sarah Wilson',
                'head_email' => 'sarah.wilson@ustp.edu.ph',
                'head_phone' => '+63 912 345 6792',
                'is_active' => true,
            ],
            [
                'name' => 'Education',
                'code' => 'EDU',
                'description' => 'Department of Education',
                'head_name' => 'Dr. Robert Brown',
                'head_email' => 'robert.brown@ustp.edu.ph',
                'head_phone' => '+63 912 345 6793',
                'is_active' => true,
            ],
            [
                'name' => 'Nursing',
                'code' => 'NUR',
                'description' => 'Department of Nursing',
                'head_name' => 'Dr. Maria Garcia',
                'head_email' => 'maria.garcia@ustp.edu.ph',
                'head_phone' => '+63 912 345 6794',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
