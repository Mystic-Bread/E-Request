<?php

namespace App\Mail;

use App\Models\DepartmentAccount;
use App\Models\DocumentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DepartmentClearanceActionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $departmentAccount;
    public $documentRequest;
    public $action;
    public $title;
    public $notificationMessage;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(DepartmentAccount $departmentAccount, DocumentRequest $documentRequest, string $action, string $title, string $message, array $data = [])
    {
        $this->departmentAccount = $departmentAccount;
        $this->documentRequest = $documentRequest;
        $this->action = $action;
        $this->title = $title;
        $this->notificationMessage = $message;
        $this->data = $data;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = $this->title . ' - Request #' . $this->documentRequest->request_number;
        
        return $this->subject($subject)
                    ->view('emails.department-clearance-action')
                    ->with([
                        'departmentAccount' => $this->departmentAccount,
                        'documentRequest' => $this->documentRequest,
                        'action' => $this->action,
                        'title' => $this->title,
                        'notificationMessage' => $this->notificationMessage,
                        'data' => $this->data,
                    ]);
    }
}





