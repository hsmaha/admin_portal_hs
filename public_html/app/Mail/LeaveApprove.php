<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
class LeaveApprove extends Mailable
{
    use Queueable;
    use SerializesModels;
    public $name;
    public $day;
    public $date;
    /**
     * Create a new message instance.
     */
    public function __construct($name,$day,$date)
    {
        $this->name= $name;
        $this->day= $day;
        $this->date= $date;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        
        $email = $this->view('emails.approve_leaveapp');

        $email->from(config('mail.from.address'), config('app.name'))
              ->subject("Leave Request Approved");

        return $email; 
    }
}
