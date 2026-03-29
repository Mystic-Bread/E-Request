<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing documents with proper keys
        $documentKeys = [
            'Diploma Replacement' => 'diploma_replacement',
            'Evaluation' => 'evaluation',
            'Honorable Dismissal' => 'honorable_dismissal',
            'Correction of Name' => 'correction_of_name',
            'Transcript of Records' => 'transcript_of_records',
            'Rush Fee' => 'rush_fee',
            'Form 137' => 'form_137',
            'Authentication' => 'authentication',
            'CAV Certification Thru' => 'cav_certification_thru',
            'DFA' => 'dfa',
            'PNP' => 'pnp',
            'CHED' => 'ched',
            'POEA' => 'poae',
            'DEP-ED' => 'dep_ed',
            'BFP' => 'bfp',
            'Permit to Study' => 'permit_to_study',
            'GPA' => 'gpa',
            'Endorsement' => 'endorsement',
            'Officially Enrolled' => 'officially_enrolled',
            'Subjects Enrolled' => 'subjects_enrolled',
            'USTP Conversation' => 'ustp_conversation',
            'English Medium of Instruction' => 'english_medium_of_instruction',
            'Authorization Letter' => 'authorization_letter',
            'Graduated' => 'graduated',
            'Earned Units' => 'earned_units',
            'Grading System' => 'grading_system',
            'Subjects w/ grades' => 'subjects_with_grades'
        ];

        foreach ($documentKeys as $name => $key) {
            DB::table('documents')
                ->where('name', $name)
                ->where('key', '')
                ->update(['key' => $key]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Clear the keys
        DB::table('documents')->update(['key' => '']);
    }
};