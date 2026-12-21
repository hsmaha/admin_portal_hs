<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MonthlyIncentiveSummary extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $pdfs;
    public $month;

    public function __construct($pdfs,  $month)
    {
        $this->pdfs = $pdfs;
        $this->month = $month;
    }
   

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $title = $this->month. '-Incentive';
        $this->markdown('emails.monthly_incentive_summary');

        foreach($this->pdfs as $pdf){
            $this->attachData($pdf['pdf'], $pdf['name'].'-'.$title.'.pdf', [
                'mime' => 'application/pdf',
            ]);
        }
        $this->from(config('mail.from.address'), config('app.name'))
        ->subject($title);
    }
}
