<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DirectMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $title;
    public $messageContent;
    public $senderName;
    public $senderType;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, string $title, string $messageContent, string $senderName, string $senderType = 'Admin')
    {
        $this->user = $user;
        $this->title = $title;
        $this->messageContent = $messageContent;
        $this->senderName = $senderName;
        $this->senderType = $senderType;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = $this->title . ' - Message from ' . $this->senderName;
        
        return $this->subject($subject)
                    ->view('emails.direct-message')
                    ->with([
                        'user' => $this->user,
                        'title' => $this->title,
                        'messageContent' => $this->messageContent,
                        'senderName' => $this->senderName,
                        'senderType' => $this->senderType,
                    ]);
    }
}
