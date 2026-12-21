<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FeesRecieved extends Mailable
{
    use Queueable, SerializesModels;

    public $enquiry;
    public $counselorName;
    public $receivedByName;
    public $amount;
    public $bankName;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($enquiry, $amount, $counselorName, $receivedByName, $bankName = null)
    {
        //
        $this->enquiry = $enquiry;
        $this->amount = $amount;
        $this->counselorName = $counselorName;
        $this->receivedByName = $receivedByName;
        $this->bankName = $bankName;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.fees_received')->subject('Student Fees Recieved');
    }
}
