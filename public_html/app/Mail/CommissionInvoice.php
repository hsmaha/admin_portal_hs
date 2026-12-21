<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CommissionInvoice extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $pdfs;
    public $month;
    public $name;

    public function __construct($pdfs,$month,$name)
    {
        $this->pdfs = $pdfs;
        $this->month = $month;
        $this->name=$name;
    }
   

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $title = 'Conditional Commission Incvoice';
        $this->markdown('emails.commission_invoice');

        // foreach($this->pdfs as $pdf){
            $this->attachData($this->pdfs, $this->name.'-'.$title.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        // }
        $this->from(config('mail.from.address'), config('app.name'))
        ->subject($title);
    }
}
