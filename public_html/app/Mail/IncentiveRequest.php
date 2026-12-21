<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class IncentiveRequest extends Mailable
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
    public function __construct($enquiry, $amount, $counselorName)
    {
        //
        $this->enquiry = $enquiry;
        $this->amount = $amount;
        $this->counselorName = $counselorName;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.incentive_request')->subject('Incentive Request');
    }
}
