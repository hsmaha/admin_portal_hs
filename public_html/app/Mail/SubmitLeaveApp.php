<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
class SubmitLeaveApp extends Mailable
{
    use Queueable;
    use SerializesModels;
    
    public $name;
    /**
     * Create a new message instance.
     */
    public function __construct($name)
    {
        $this->name=$name;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        
        $email = $this->markdown('emails.submit_leaveapp');

        $email->from(config('mail.from.address'), config('app.name'))
              ->subject("Leave Request Submitted!");

        return $email; 
    }
}
