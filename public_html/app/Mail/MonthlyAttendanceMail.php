<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MonthlyAttendanceMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $user;
    public $pdfPath;
    public $month;

    public function __construct($user, $pdfPath, $month)
    {
        $this->user = $user;
        $this->pdfPath = $pdfPath;
        $this->month = $month;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        
        $title = 'Monthly Attendance Report'. '-'.$this->month;
        \Log::info("Sending email to: " . $this->user->email);
        $email = $this->markdown('emails.monthly_attendance');

        // foreach ($this->pdfPath as $pdf) {
        //     $email->attachData($pdf['pdf'], $pdf['name'].'-'.$title.'.pdf', [
        //         'mime' => 'application/pdf',
        //     ]);
        // }
  $email->attachData($this->pdfPath['pdf'], $this->pdfPath['name'] . '-' . $title . '.pdf', [
            'mime' => 'application/pdf',
  ]);
        $email->from(config('mail.from.address'), config('app.name'))
              ->subject($title);

        return $email; 
    }
}
