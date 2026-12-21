<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MentorshipMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function build()
    {
        $title = 'Registration confirmation - HS Consultants Mentorship program';
        $this->markdown('emails.mentorship_email');

        $this->from(config('mail.from.address'), config('app.name'))
        ->subject($title);
    }
}
