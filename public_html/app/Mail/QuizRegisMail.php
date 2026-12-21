<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QuizRegisMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    // public $data;
    public $uname;
    

    public function __construct($uname)
    {
        // $this->data = $data;
        $this->uname = $uname;
    }
   

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $title = 'You’re Successfully Registered for the Fun Challenge! - HS Consultants (Pvt) Ltd.';
        $this->markdown('emails.quiz_registration_email');

        // foreach($this->pdfs as $pdf){
        //     $this->attachData($pdf['pdf'], $pdf['name'].'-'.$title.'.pdf', [
        //         'mime' => 'application/pdf',
        //     ]);
        // }
        $this->from(config('mail.from.address'), config('app.name'))
        ->subject($title);
    } 
}
