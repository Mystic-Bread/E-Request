<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\DocumentRequest;

class DeleteTempAccount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'temp-account:delete {email?} {--student-number=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete a temporary department account by email or student number';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $studentNumber = $this->option('student-number');

        if (!$email && !$studentNumber) {
            $this->error('Please provide either an email or student number.');
            return 1;
        }

        $user = null;
        if ($email) {
            $user = User::where('email', $email)->first();
        } elseif ($studentNumber) {
            $user = User::where('student_number', $studentNumber)->first();
        }

        if (!$user) {
            $this->error('User not found.');
            return 1;
        }

        // Check if it's a temp account
        if (!str_starts_with($user->student_number, 'DEPT-')) {
            $this->warn('This does not appear to be a temporary account (student number does not start with DEPT-).');
            if (!$this->confirm('Do you want to delete it anyway?')) {
                return 0;
            }
        }

        // Delete associated document requests
        $documentRequests = DocumentRequest::where('user_id', $user->id)->get();
        foreach ($documentRequests as $request) {
            $request->delete();
            $this->info("Deleted document request: {$request->request_number}");
        }

        // Delete the user
        $userName = $user->name;
        $userEmail = $user->email;
        $user->delete();

        $this->info("Successfully deleted temp account: {$userName} ({$userEmail})");
        return 0;
    }
}

