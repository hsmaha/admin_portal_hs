<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationAssigned extends Mailable
{
    use Queueable, SerializesModels;

    public $enquiry;
    public $operationManagerName;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($enquiry,$operationManagerName)
    {
        //
        $this->enquiry = $enquiry;
        $this->operationManagerName = $operationManagerName;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build() 
    {
        return $this->markdown('emails.application_assigned')
        ->from('contact@hsconsultants.net', config('app.name'))
        ->subject('New Application Task Assigned');
    }
}
