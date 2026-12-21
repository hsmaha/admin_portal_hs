<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DisciplinaryLetter extends Mailable
{
    use Queueable, SerializesModels;

    public $uname;
    public $pdfs;
    public $period;
    public $type;
    public $letterType;
    public $summary;

    public function __construct($username, $pdfs, $period, $type, $letterType, $summary)
    {
        $this->uname = $username;
        $this->pdfs = $pdfs;
        $this->period = $period;
        $this->type = $type;
        $this->letterType = $letterType;
        $this->summary = $summary;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $title = $this->uname . ' - ' . $this->letterType . ' - ' . $this->period;

        $this->markdown('emails.disciplinary_letter');

        foreach ($this->pdfs as $pdf) {
            $this->attachData($pdf['pdf'], $pdf['name'] . ' - ' . $this->letterType . '.pdf', [
                'mime' => 'application/pdf',
            ]);
        }

        return $this->from(config('mail.from.address'), config('app.name'))
            ->subject($title);
    }
}
