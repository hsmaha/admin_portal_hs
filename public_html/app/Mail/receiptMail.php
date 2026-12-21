<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class receiptMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    // public $data;
    public $date;
    public $pdfs;
    public $name;
    public $details;

    public function __construct($date,$pdfs,$name,$details)
    {
        $this->date = $date;
        $this->pdfs = $pdfs;
        $this->name = $name;
        $this->details=$details;
    }
   

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $title = '🎉 Registration Confirmation – Mentorship ICE 2025';
        $this->markdown('emails.mentorship_receipt');

         foreach($this->pdfs as $pdf){
            $this->attachData($pdf['pdf'], $pdf['name'].'-'.'payment_invoice.pdf', [
                'mime' => 'application/pdf',
            ]);
        }
            // $this->attachData($this->pdf,$this->name.'-'.$title.'.pdf', [
            //     'mime' => 'application/pdf',
            // ]);
        $this->from(config('mail.from.address'), config('app.name'))
        ->subject($title);
    }
}
