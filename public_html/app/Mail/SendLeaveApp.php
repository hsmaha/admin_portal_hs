<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
class SendLeaveApp extends Mailable
{
    use Queueable;
    use SerializesModels;
    public $emailBody; 
    public $udata;
    public $day;
    public $startDate;
    public $endDate;
    public $singleDate;
    public $token;
    /**
     * Create a new message instance.
     */
    public function __construct($emailBody,$udata,$day,$startDate,$endDate,$singleDate,$token)
    {
        $this->emailBody = $emailBody;
        $this->udata = $udata;
        $this->day= $day;
        $this->startDate = $startDate;
        $this->endDate= $endDate;
        $this->singleDate = $singleDate;
        $this->token=$token;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // return 
        // $this->view('emails.send_leaveapp');

        //  $this->from('hs.mahakhan@gmail.com', config('app.name'))
        // ->subject('Sick Leave Request for 18-02-2026');
        if($this->day == 1){
            $subject="Leave Application for ".$this->singleDate;
        }else if($this->day == 2){
            
            $subject="Leave Application from ".$this->startDate." to ".$this->endDate;
        }
        $email = $this->view('emails.send_leaveapp');

        $email->from(config('mail.from.address'), config('app.name'))
              ->subject($subject);

        return $email; 
    }
}
