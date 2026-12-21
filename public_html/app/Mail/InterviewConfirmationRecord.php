<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InterviewConfirmationRecord extends Mailable
{
    use Queueable, SerializesModels;

  public $interview_id;
  public $enquiry;
  public $counselor;

    public function __construct($interview_id, $enquiry, $counselor) {
        $this->interview_id = $interview_id;
        $this->enquiry = $enquiry;
        $this->counselor = $counselor;
    }

    public function build() {
        return $this->subject('Confirmation Record: Interview Session')
                    ->view('emails.interview_record');
    }
}
