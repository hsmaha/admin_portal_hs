<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InterviewReview extends Mailable
{
    use Queueable, SerializesModels;

    public $session;
    public $url;
    public $data;
    public $counselor;
    public $dataEnc;

    public function __construct($session, $url, $data, $counselor, $dataEnc) {
        $this->session = $session;
        $this->url = $url;
        $this->data = $data;
        $this->counselor = $counselor;
        $this->dataEnc = $dataEnc;
    }

    public function build() {
        return $this->subject('Action Required: Confirm Your Interview Session')
                    ->view('emails.interview_request');
    }
}