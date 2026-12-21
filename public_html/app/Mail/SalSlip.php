<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SalSlip extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $name;
    public $pdfs;
    public $month;


    public function __construct($name,$pdfs,$month)
    {
        $this->name=$name;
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
        $title = $this->name.' - Salary Slip of '.$this->month;
        $this->markdown('emails.salary_slip_email');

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
        ->subject($title);
    }
}
