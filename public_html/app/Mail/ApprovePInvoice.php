<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApprovePInvoice extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    // public $data;
    public $month;
    public $pdfs;
    public $uname;

    public function __construct($username,$pdfs,$month)
    {
        $this->uname = $username;
        $this->pdfs = $pdfs;
        $this->month = $month;
    }
   

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $title = $this->uname.' - '. $this->month.' - Approved Public University Incentive Invoice';
        $this->markdown('emails.monthly_approveincentive');

         foreach($this->pdfs as $pdf){
            $this->attachData($pdf['pdf'], $pdf['name'].'-'.$title.'.pdf', [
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
