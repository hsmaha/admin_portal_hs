<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PotentialStudent extends Mailable
{
    use Queueable, SerializesModels;

    public $enquiry;
    public $counselorName;
    public $amount;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($enquiry, $counselorName, $amount)
    {
        //
        $this->enquiry = $enquiry;
        $this->counselorName = $counselorName;
        $this->amount = $amount;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.potential_student');
    }
}
