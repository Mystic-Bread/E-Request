<?php

namespace App\Mail;

use App\Models\User;
use App\Models\DocumentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DocumentRequestStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $documentRequest;
    public $status;
    public $title;
    public $notificationMessage;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, DocumentRequest $documentRequest, string $status, string $title, string $message, array $data = [])
    {
        $this->user = $user;
        $this->documentRequest = $documentRequest;
        $this->status = $status;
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
                    ->view('emails.document-request-status')
                    ->with([
                        'user' => $this->user,
                        'documentRequest' => $this->documentRequest,
                        'status' => $this->status,
                        'title' => $this->title,
                        'notificationMessage' => $this->notificationMessage,
                        'data' => $this->data,
                    ]);
    }
}

