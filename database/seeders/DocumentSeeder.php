<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Document;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documents = [
            [
                'key' => 'diploma_replacement',
                'name' => 'Diploma Replacement',
                'description' => 'Official replacement of lost or damaged diploma',
                'price' => 100.00,
                'requirements' => ['Valid ID', 'Affidavit of Loss', 'Clearance from all departments'],
                'processing_time' => '5-7 working days',
                'icon' => 'fas fa-graduation-cap',
                'color' => 'bg-yellow-400',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'key' => 'evaluation',
                'name' => 'Evaluation',
                'description' => 'Academic evaluation of credentials',
                'price' => 80.00,
                'requirements' => ['Original Transcript', 'Valid ID', 'Application Form'],
                'processing_time' => '3-5 working days',
                'icon' => 'fas fa-clipboard-check',
                'color' => 'bg-blue-400',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'key' => 'honorable_dismissal',
                'name' => 'Honorable Dismissal',
                'description' => 'Official dismissal from the university',
                'price' => 50.00,
                'requirements' => ['Clearance from all departments', 'Valid ID', 'Application Form'],
                'processing_time' => '3-5 working days',
                'icon' => 'fas fa-file-signature',
                'color' => 'bg-green-400',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'key' => 'correction_of_name',
                'name' => 'Correction of Name',
                'description' => 'Official correction of name in academic records',
                'price' => 150.00,
                'requirements' => ['Valid ID', 'Birth Certificate', 'Affidavit of Correction'],
                'processing_time' => '7-10 working days',
                'icon' => 'fas fa-edit',
                'color' => 'bg-red-400',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'key' => 'transcript_of_records',
                'name' => 'Transcript of Records',
                'description' => 'Official academic transcript',
                'price' => 80.00,
                'requirements' => ['Valid ID', 'Clearance from all departments'],
                'processing_time' => '3-5 working days',
                'icon' => 'fas fa-file-alt',
                'color' => 'bg-purple-400',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'key' => 'rush_fee',
                'name' => 'Rush Fee',
                'description' => 'Expedited processing fee',
                'price' => 200.00,
                'requirements' => ['Valid ID', 'Justification for rush processing'],
                'processing_time' => '1-2 working days',
                'icon' => 'fas fa-clock',
                'color' => 'bg-orange-400',
                'is_active' => true,
                'sort_order' => 6
            ],
            [
                'key' => 'form_137',
                'name' => 'Form 137',
                'description' => 'Official student permanent record',
                'price' => 80.00,
                'requirements' => ['Valid ID', 'Clearance from all departments'],
                'processing_time' => '3-5 working days',
                'icon' => 'fas fa-file-invoice',
                'color' => 'bg-indigo-400',
                'is_active' => true,
                'sort_order' => 7
            ],
            [
                'key' => 'authentication',
                'name' => 'Authentication',
                'description' => 'Official authentication of documents',
                'price' => 100.00,
                'requirements' => ['Original Document', 'Valid ID', 'Application Form'],
                'processing_time' => '5-7 working days',
                'icon' => 'fas fa-certificate',
                'color' => 'bg-pink-400',
                'is_active' => true,
                'sort_order' => 8
            ],
            [
                'key' => 'cav_certification_thru',
                'name' => 'CAV Certification Thru',
                'description' => 'Certification through Commission on Higher Education',
                'price' => 200.00,
                'requirements' => ['Original Transcript', 'Valid ID', 'CHED Application Form'],
                'processing_time' => '10-15 working days',
                'icon' => 'fas fa-stamp',
                'color' => 'bg-teal-400',
                'is_active' => true,
                'sort_order' => 9
            ],
            [
                'key' => 'dfa',
                'name' => 'DFA',
                'description' => 'Department of Foreign Affairs authentication',
                'price' => 300.00,
                'requirements' => ['Original Document', 'Valid ID', 'DFA Application Form'],
                'processing_time' => '7-10 working days',
                'icon' => 'fas fa-passport',
                'color' => 'bg-cyan-400',
                'is_active' => true,
                'sort_order' => 10
            ],
            [
                'key' => 'pnp',
                'name' => 'PNP',
                'description' => 'Philippine National Police clearance',
                'price' => 150.00,
                'requirements' => ['Valid ID', 'PNP Application Form', 'Fingerprint'],
                'processing_time' => '3-5 working days',
                'icon' => 'fas fa-shield-alt',
                'color' => 'bg-gray-400',
                'is_active' => true,
                'sort_order' => 11
            ],
            [
                'key' => 'ched',
                'name' => 'CHED',
                'description' => 'Commission on Higher Education certification',
                'price' => 250.00,
                'requirements' => ['Original Transcript', 'Valid ID', 'CHED Application Form'],
                'processing_time' => '7-10 working days',
                'icon' => 'fas fa-university',
                'color' => 'bg-emerald-400',
                'is_active' => true,
                'sort_order' => 12
            ],
            [
                'key' => 'poae',
                'name' => 'POEA',
                'description' => 'Philippine Overseas Employment Administration clearance',
                'price' => 200.00,
                'requirements' => ['Valid ID', 'POEA Application Form', 'Medical Certificate'],
                'processing_time' => '5-7 working days',
                'icon' => 'fas fa-briefcase',
                'color' => 'bg-lime-400',
                'is_active' => true,
                'sort_order' => 13
            ],
            [
                'key' => 'dep_ed',
                'name' => 'DEP-ED',
                'description' => 'Department of Education certification',
                'price' => 150.00,
                'requirements' => ['Original Transcript', 'Valid ID', 'DepEd Application Form'],
                'processing_time' => '5-7 working days',
                'icon' => 'fas fa-school',
                'color' => 'bg-amber-400',
                'is_active' => true,
                'sort_order' => 14
            ],
            [
                'key' => 'bfp',
                'name' => 'BFP',
                'description' => 'Bureau of Fire Protection clearance',
                'price' => 100.00,
                'requirements' => ['Valid ID', 'BFP Application Form', 'Fire Safety Certificate'],
                'processing_time' => '3-5 working days',
                'icon' => 'fas fa-fire',
                'color' => 'bg-red-500',
                'is_active' => true,
                'sort_order' => 15
            ],
            [
                'key' => 'permit_to_study',
                'name' => 'Permit to Study',
                'description' => 'Official permit for academic studies',
                'price' => 50.00,
                'requirements' => ['Valid ID', 'Application Form', 'Academic Records'],
                'processing_time' => '2-3 working days',
                'icon' => 'fas fa-book',
                'color' => 'bg-violet-400',
                'is_active' => true,
                'sort_order' => 16
            ],
            [
                'key' => 'gpa',
                'name' => 'GPA',
                'description' => 'Grade Point Average certification',
                'price' => 30.00,
                'requirements' => ['Valid ID', 'Academic Records'],
                'processing_time' => '1-2 working days',
                'icon' => 'fas fa-chart-line',
                'color' => 'bg-sky-400',
                'is_active' => true,
                'sort_order' => 17
            ],
            [
                'key' => 'endorsement',
                'name' => 'Endorsement',
                'description' => 'Official endorsement letter',
                'price' => 50.00,
                'requirements' => ['Valid ID', 'Application Form', 'Supporting Documents'],
                'processing_time' => '2-3 working days',
                'icon' => 'fas fa-handshake',
                'color' => 'bg-rose-400',
                'is_active' => true,
                'sort_order' => 18
            ],
            [
                'key' => 'officially_enrolled',
                'name' => 'Officially Enrolled',
                'description' => 'Certificate of official enrollment',
                'price' => 30.00,
                'requirements' => ['Valid ID', 'Enrollment Records'],
                'processing_time' => '1-2 working days',
                'icon' => 'fas fa-user-check',
                'color' => 'bg-green-500',
                'is_active' => true,
                'sort_order' => 19
            ],
            [
                'key' => 'subjects_enrolled',
                'name' => 'Subjects Enrolled',
                'description' => 'List of currently enrolled subjects',
                'price' => 30.00,
                'requirements' => ['Valid ID', 'Current Enrollment Records'],
                'processing_time' => '1-2 working days',
                'icon' => 'fas fa-list',
                'color' => 'bg-blue-500',
                'is_active' => true,
                'sort_order' => 20
            ],
            [
                'key' => 'ustp_conversation',
                'name' => 'USTP Conversation',
                'description' => 'Official conversation record',
                'price' => 50.00,
                'requirements' => ['Valid ID', 'Application Form'],
                'processing_time' => '2-3 working days',
                'icon' => 'fas fa-comments',
                'color' => 'bg-yellow-500',
                'is_active' => true,
                'sort_order' => 21
            ],
            [
                'key' => 'english_medium_of_instruction',
                'name' => 'English Medium of Instruction',
                'description' => 'Certificate of English as medium of instruction',
                'price' => 50.00,
                'requirements' => ['Valid ID', 'Academic Records', 'Language Proficiency'],
                'processing_time' => '2-3 working days',
                'icon' => 'fas fa-language',
                'color' => 'bg-indigo-500',
                'is_active' => true,
                'sort_order' => 22
            ],
            [
                'key' => 'authorization_letter',
                'name' => 'Authorization Letter',
                'description' => 'Official authorization letter',
                'price' => 30.00,
                'requirements' => ['Valid ID', 'Application Form'],
                'processing_time' => '1-2 working days',
                'icon' => 'fas fa-envelope',
                'color' => 'bg-purple-500',
                'is_active' => true,
                'sort_order' => 23
            ],
            [
                'key' => 'graduated',
                'name' => 'Graduated',
                'description' => 'Certificate of graduation',
                'price' => 50.00,
                'requirements' => ['Valid ID', 'Academic Records', 'Clearance'],
                'processing_time' => '2-3 working days',
                'icon' => 'fas fa-medal',
                'color' => 'bg-yellow-600',
                'is_active' => true,
                'sort_order' => 24
            ],
            [
                'key' => 'earned_units',
                'name' => 'Earned Units',
                'description' => 'Certificate of earned academic units',
                'price' => 30.00,
                'requirements' => ['Valid ID', 'Academic Records'],
                'processing_time' => '1-2 working days',
                'icon' => 'fas fa-trophy',
                'color' => 'bg-orange-500',
                'is_active' => true,
                'sort_order' => 25
            ],
            [
                'key' => 'grading_system',
                'name' => 'Grading System',
                'description' => 'Official grading system documentation',
                'price' => 30.00,
                'requirements' => ['Valid ID', 'Academic Records'],
                'processing_time' => '1-2 working days',
                'icon' => 'fas fa-calculator',
                'color' => 'bg-slate-400',
                'is_active' => true,
                'sort_order' => 26
            ],
            [
                'key' => 'subjects_with_grades',
                'name' => 'Subjects w/ grades',
                'description' => 'Official record of subjects with grades',
                'price' => 30.00,
                'requirements' => ['Valid ID', 'Academic Records'],
                'processing_time' => '1-2 working days',
                'icon' => 'fas fa-graduation-cap',
                'color' => 'bg-zinc-400',
                'is_active' => true,
                'sort_order' => 27
            ]
        ];

        foreach ($documents as $document) {
            Document::updateOrCreate(
                ['key' => $document['key']],
                $document
            );
        }
    }
}