<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StdCon extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $name;
    public $pdfs;

    public function __construct($name,$pdfs)
    {
        $this->name = $name;
        $this->pdfs = $pdfs;
    }
   

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $title = 'Your Registration Has Been Confirmed - HS Consultants (Pvt) Ltd.';
        $this->markdown('emails.student_consent_email');

        foreach($this->pdfs as $pdf){
            $this->attachData($pdf['pdf'], $pdf['name'].'.pdf', [
                'mime' => 'application/pdf',
            ]);
        }
        $this->from(config('mail.from.address'), config('app.name'))
        ->subject($title);
    }
}
