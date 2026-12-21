<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CounselorProfile extends Mailable
{
    use Queueable, SerializesModels;

    public $counselor;
    public $enquiry;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($counselor,$enquiry)
    {
        $this->counselor = $counselor;
        $this->enquiry = $enquiry;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.counselor_profile')->from('contact@hsconsultants.net', config('app.name'));
    }
} 
