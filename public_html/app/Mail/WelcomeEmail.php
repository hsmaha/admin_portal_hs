<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $pdfs;
    public $name;
    public $number;

    public function __construct($pdfs,$name,$number)
    {
        $this->pdfs = $pdfs;
        $this->name = $name;
        $this->number = $number;

    }
   

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = "Thank You for Visiting HS Consultants Pvt. Ltd.";
        $title = 'Documents Checklist';
        $this->markdown('emails.welcome_email');
    // $this->from(config('mail.from.address'), config('app.name'))
    //      ->subject($subject)
    //      ->markdown('emails.welcome_email');

         foreach($this->pdfs as $pdf){
            $this->attachData($pdf['pdf'], $title.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        }

        // foreach($this->pdfs as $pdf){
            // $this->attachData($this->pdfs, $this->name.'-'.$title.'.pdf', [
            //     'mime' => 'application/pdf',
            // ]);
        // }
        $this->from(config('mail.from.address'), config('app.name'))
        ->subject($subject);
    }
}

