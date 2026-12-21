<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AgentCommissionSlip extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    // public $data;
    public $pdfs;
    public $ref_no;

    public function __construct($pdfs,$ref_no)
    {
        $this->pdfs = $pdfs;
        $this->ref_no = $ref_no;
    }
   

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $title = $this->ref_no;
        $this->markdown('emails.agent_commission_slip_email');

         foreach($this->pdfs as $pdf){
            $this->attachData($pdf['pdf'], $title.'.pdf', [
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
