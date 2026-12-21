<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MentorshiplistMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function build()
    {
        $title = 'HS Mentorship ICE 2025: Elevate Your ECA Profile This Winter!';
        $this->markdown('emails.mentorshiplist_email');
        $this->attach(public_path('images/Why_Join-Mentroship_ICE_2025.jpeg'));
        $this->attach(public_path('images/Registration_Code-Mentroship_ICE_2025.jpeg'));
        $this->attach(public_path('images/Mentorship_ICE-2025.jpeg'));
        
        
        $this->from(config('mail.from.address'), config('app.name'))
        ->subject($title);
    }
}
