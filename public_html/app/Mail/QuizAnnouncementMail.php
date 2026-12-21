<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QuizAnnouncementMail extends Mailable
{
    use Queueable, SerializesModels;

    public $quizTitle;
    public $quizLink;

    public function __construct($quizTitle, $quizLink)
    {
        $this->quizTitle = $quizTitle;
        $this->quizLink = $quizLink;
    }

    public function build()
    {
        $title="📣 ".$this->quizTitle;
             $email = $this->view('emails.quiz_announcement');
            $email->from(config('mail.from.address'), config('app.name'))
              ->subject($title);

        return $email; 
    }
}
