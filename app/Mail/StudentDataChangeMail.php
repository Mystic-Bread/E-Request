<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StudentDataChangeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $changeType;
    public $title;
    public $notificationMessage;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, string $changeType, string $title, string $message, array $data = [])
    {
        $this->user = $user;
        $this->changeType = $changeType;
        $this->title = $title;
        $this->notificationMessage = $message;
        $this->data = $data;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject($this->title)
                    ->view('emails.student-data-change')
                    ->with([
                        'user' => $this->user,
                        'changeType' => $this->changeType,
                        'title' => $this->title,
                        'notificationMessage' => $this->notificationMessage,
                        'data' => $this->data,
                    ]);
    }
}





