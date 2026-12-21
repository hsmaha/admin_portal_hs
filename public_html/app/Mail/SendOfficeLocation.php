<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendOfficeLocation extends Mailable
{
    use Queueable, SerializesModels;
    public $enquiry;
    public $location;
    /**
     * Create a new message instance.
     */
    public function __construct($enquiry, $location)
    {
        $this->enquiry = $enquiry;
        $this->location = $location;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.send_office_location')->subject('Office Location');
    }
}
